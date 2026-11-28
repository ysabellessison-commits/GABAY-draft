<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\FieldOption;
use App\Models\Referral;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ReferralController extends Controller
{
    public function index(Request $request)
    {
        $referrals = Referral::with('student')
            ->whereHas('student', fn ($q) => $q->visibleTo($request->user()))
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->when($request->concern, fn ($q, $v) => $q->where('concern', $v))
            ->latest('referral_date')->paginate(15)->withQueryString();

        return view('referrals.index', ['referrals' => $referrals, 'concerns' => FieldOption::labels('diagnosis')]);
    }

    public function create(Request $request)
    {
        return view('referrals.form', $this->formData($request, new Referral(['referral_date' => now(), 'status' => 'Pending'])));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        Gate::authorize('view', Student::findOrFail($data['student_id']));

        $referral = Referral::create($data + ['handled_by' => $request->user()->id]);
        AuditLog::record('referral.create', "Referral #{$referral->id}");

        return redirect()->route('referrals.index')->with('status', 'Referral logged.');
    }

    public function edit(Request $request, Referral $referral)
    {
        Gate::authorize('view', $referral->student);

        return view('referrals.form', $this->formData($request, $referral));
    }

    public function update(Request $request, Referral $referral)
    {
        Gate::authorize('view', $referral->student);
        $referral->update($request->validate($this->rules()));
        AuditLog::record('referral.update', "Referral #{$referral->id} status {$referral->status}");

        return redirect()->route('referrals.index')->with('status', 'Referral updated.');
    }

    private function formData(Request $request, Referral $referral): array
    {
        return [
            'referral' => $referral,
            'students' => Student::visibleTo($request->user())->orderBy('full_name')->get(),
            'concerns' => FieldOption::labels('diagnosis'),
            'sources' => FieldOption::labels('referral_source'),
        ];
    }

    private function rules(): array
    {
        return [
            'student_id' => ['required', 'exists:students,id'],
            'referred_by' => ['required', 'string', 'max:100'],
            'concern' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:5000'],
            'referral_date' => ['required', 'date'],
            'status' => ['required', 'in:'.implode(',', Referral::STATUSES)],
        ];
    }
}
