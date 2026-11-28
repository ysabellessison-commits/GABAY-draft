<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    /** Public request form (students, teachers/professors, parents). */
    public function create()
    {
        return view('appointments.request');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'requester_type' => ['required', 'in:Student,Teacher,Parent'],
            'requester_name' => ['required', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:150'],
            'student_no' => ['nullable', 'string', 'max:30'],
            'preferred_date' => ['required', 'date', 'after_or_equal:today'],
            'reason' => ['required', 'string', 'max:2000'],
        ]);
        Appointment::create($data);

        return back()->with('status', 'Your request was sent. The guidance office will contact you.');
    }

    public function index(Request $request)
    {
        $items = Appointment::when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->orderBy('preferred_date')->paginate(20)->withQueryString();

        return view('appointments.index', ['items' => $items]);
    }

    public function update(Request $request, Appointment $appointment)
    {
        $data = $request->validate(['status' => ['required', 'in:'.implode(',', Appointment::STATUSES)]]);
        $appointment->update($data);
        AuditLog::record('appointment.update', "Appointment #{$appointment->id} {$data['status']}");

        return back()->with('status', 'Appointment updated.');
    }
}
