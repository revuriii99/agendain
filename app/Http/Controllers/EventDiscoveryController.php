<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Http\Request;

class EventDiscoveryController extends Controller
{
    public function index()
    {
        $events = Event::with('organization')
            ->where('status', 'published')
            ->where('starts_at', '>=', now())
            ->latest()
            ->get();

        return view('discovery.index', compact('events'));
    }

    public function show(Event $event)
    {
        if ($event->status !== 'published') {
            abort(404);
        }

        $event->load('organization');

        $registeredCount = $event->registrations()
            ->where('status', 'registered')
            ->count();

        return view('discovery.show', compact(
            'event',
            'registeredCount'
        ));
    }

    public function register(Request $request, Event $event)
    {
        if ($event->status !== 'published') {
            abort(404);
        }

        if ($event->registration_deadline_at &&
            now()->greaterThan($event->registration_deadline_at)) {
            return back()->with('error', 'Registration deadline has passed.');
        }

        $validated = $request->validate([
            'participant_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ]);

        $registeredCount = $event->registrations()
            ->where('status', 'registered')
            ->count();

        if ($event->capacity !== null &&
            $registeredCount >= $event->capacity) {
            return back()->with('error', 'Event capacity is full.');
        }

        $alreadyRegistered = EventRegistration::where('event_id', $event->id)
            ->where('email', $validated['email'])
            ->exists();

        if ($alreadyRegistered) {
            return back()->with('error', 'This email is already registered.');
        }

        EventRegistration::create([
            'event_id' => $event->id,
            'participant_name' => $validated['participant_name'],
            'email' => $validated['email'],
            'status' => 'registered',
        ]);

        return redirect()->route('discovery.show', $event)
            ->with('success', 'Registration successful!');
    }
}