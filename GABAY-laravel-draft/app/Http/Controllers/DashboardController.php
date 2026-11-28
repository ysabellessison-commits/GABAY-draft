<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\CalendarEvent;
use App\Models\Referral;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        try {
            $start = Carbon::createFromFormat('Y-m-d', $request->query('month', now()->format('Y-m')).'-01')->startOfDay();
        } catch (\Throwable $e) {
            $start = now()->startOfMonth();
        }

        $byDay = CalendarEvent::whereBetween('event_date', [$start->copy()->startOfMonth(), $start->copy()->endOfMonth()])
            ->orderBy('event_date')->get()->groupBy(fn ($e) => $e->event_date->day);

        return view('dashboard', [
            'start' => $start,
            'byDay' => $byDay,
            'activeReferrals' => Referral::where('status', '!=', 'Closed')->count(),
            'pendingReferrals' => Referral::where('status', 'Pending')->count(),
            'todayAppointments' => Appointment::whereDate('preferred_date', today())->count(),
            'newRecords' => Student::visibleTo($user)->where('created_at', '>=', now()->subWeek())->count(),
            'announcements' => CalendarEvent::where('type', 'Announcement')->latest()->take(5)->get(),
        ]);
    }
}
