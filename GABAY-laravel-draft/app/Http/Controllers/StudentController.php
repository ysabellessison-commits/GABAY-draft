<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\FieldOption;
use App\Models\Student;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $students = Student::visibleTo($request->user())
            ->when($request->q, fn ($q, $v) => $q->where(fn ($w) => $w->where('full_name', 'like', "%{$v}%")->orWhere('student_no', 'like', "%{$v}%")))
            ->when($request->concern, fn ($q, $v) => $q->where('concern', $v))
            ->orderBy('full_name')->paginate(15)->withQueryString();

        return view('students.index', ['students' => $students, 'concerns' => FieldOption::labels('diagnosis')]);
    }

    public function create()
    {
        return view('students.form', $this->formData(new Student()));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $data['is_confidential'] = $request->boolean('is_confidential');
        $data['created_by'] = $request->user()->id;

        $student = Student::create($data);
        AuditLog::record('student.create', "Student {$student->student_no}");

        return redirect()->route('students.show', $student)->with('status', 'Student record saved.');
    }

    public function show(Student $student)
    {
        Gate::authorize('view', $student);
        if ($student->is_confidential) {
            AuditLog::record('student.view_confidential', "Student {$student->student_no}");
        }

        return view('students.show', ['student' => $student->load('referrals', 'counselor')]);
    }

    public function edit(Student $student)
    {
        Gate::authorize('update', $student);

        return view('students.form', $this->formData($student));
    }

    public function update(Request $request, Student $student)
    {
        Gate::authorize('update', $student);
        $data = $request->validate($this->rules($student));
        $data['is_confidential'] = $request->boolean('is_confidential');

        $student->update($data);
        AuditLog::record('student.update', "Student {$student->student_no}");

        return redirect()->route('students.show', $student)->with('status', 'Student record updated.');
    }

    public function destroy(Student $student)
    {
        Gate::authorize('delete', $student);
        AuditLog::record('student.delete', "Student {$student->student_no}");
        $student->delete();

        return redirect()->route('students.index')->with('status', 'Student record deleted.');
    }

    public function pdf(Student $student)
    {
        Gate::authorize('view', $student);
        AuditLog::record('student.pdf', "Student {$student->student_no}");

        return Pdf::loadView('students.pdf', ['student' => $student->load('referrals')])
            ->download("student-{$student->student_no}.pdf");
    }

    private function formData(Student $student): array
    {
        return [
            'student' => $student,
            'courses' => FieldOption::labels('course'),
            'concerns' => FieldOption::labels('diagnosis'),
            'staff' => User::where('is_active', true)->orderBy('name')->get(),
        ];
    }

    private function rules(?Student $student = null): array
    {
        return [
            'student_no' => ['required', 'string', 'max:30', Rule::unique('students', 'student_no')->ignore($student)],
            'full_name' => ['required', 'string', 'max:150'],
            'course_year' => ['nullable', 'string', 'max:100'],
            'birthdate' => ['nullable', 'date', 'before:today'],
            'sex' => ['nullable', 'in:Male,Female'],
            'contact_no' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'guardian_name' => ['nullable', 'string', 'max:150'],
            'guardian_contact' => ['nullable', 'string', 'max:30'],
            'concern' => ['nullable', 'string', 'max:100'],
            'family_background' => ['nullable', 'string', 'max:5000'],
            'current_conditions' => ['nullable', 'string', 'max:5000'],
            'career_info' => ['nullable', 'string', 'max:5000'],
            'date_visited' => ['nullable', 'date'],
            'assigned_to' => ['nullable', 'exists:users,id'],
        ];
    }
}
