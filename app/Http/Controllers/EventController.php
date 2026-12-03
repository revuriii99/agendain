<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Organization;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::with('organization')->latest()->get();

        return view('events.index', compact('events'));
    }

    public function create()
    {
        $organizations = Organization::all();

        return view('events.create', compact('organizations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'organization_id' => 'required|exists:organizations,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'location' => 'nullable|string|max:255',
            'starts_at' => 'required|date',
            'ends_at' => 'required|date|after:starts_at',
            'registration_deadline_at' => 'nullable|date|before:starts_at',
            'capacity' => 'nullable|integer|min:1',
            'status' => 'required|in:draft,published',
        ]);

        $validated['created_by'] = 1;

        Event::create($validated);

        return redirect()->route('events.index')
            ->with('success', 'Event created successfully.');
    }

    public function show(Event $event)
    {
        $event->load('organization');

        return view('events.show', compact('event'));
    }

    public function edit(Event $event)
    {
        $organizations = Organization::all();

        return view('events.edit', compact('event', 'organizations'));
    }

    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'organization_id' => 'required|exists:organizations,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'location' => 'nullable|string|max:255',
            'starts_at' => 'required|date',
            'ends_at' => 'required|date|after:starts_at',
            'registration_deadline_at' => 'nullable|date|before:starts_at',
            'capacity' => 'nullable|integer|min:1',
            'status' => 'required|in:draft,published',
        ]);

        $event->update($validated);

        return redirect()->route('events.index')
            ->with('success', 'Event updated successfully.');
    }

    public function destroy(Event $event)
    {
        $event->delete();

        return redirect()->route('events.index')
            ->with('success', 'Event deleted successfully.');
    }
}