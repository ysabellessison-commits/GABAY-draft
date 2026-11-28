<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\CalendarEvent;
use Illuminate\Http\Request;

class CalendarEventController extends Controller
{
    public function index()
    {
        return view('events.index', ['events' => CalendarEvent::orderByDesc('event_date')->orderByDesc('id')->paginate(20)]);
    }

    public function create()
    {
        return view('events.form');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'type' => ['required', 'in:Event,Announcement'],
            'event_date' => ['nullable', 'date'],
            'body' => ['nullable', 'string', 'max:3000'],
        ]);
        $event = CalendarEvent::create($data + ['created_by' => $request->user()->id]);
        AuditLog::record('event.create', $event->title);

        return redirect()->route('events.index')->with('status', 'Saved.');
    }

    public function destroy(CalendarEvent $event)
    {
        AuditLog::record('event.delete', $event->title);
        $event->delete();

        return back()->with('status', 'Deleted.');
    }
}
