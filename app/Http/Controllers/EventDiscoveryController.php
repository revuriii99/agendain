<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventDiscoveryController extends Controller
{
    /** Halaman beranda publik. */
    public function home()
    {
        $events = $this->publicEvents()->take(6)->get();

        return view('home', compact('events'));
    }

    /** Daftar acara publik dengan pencarian dan filter kategori. */
    public function index(Request $request)
    {
        $events = $this->publicEvents()
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('title', 'like', '%' . $request->q . '%')
                        ->orWhere('location', 'like', '%' . $request->q . '%')
                        ->orWhereHas('organization', fn ($o) => $o->where('name', 'like', '%' . $request->q . '%'));
                });
            })
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->category))
            ->get();

        // Permintaan AJAX hanya menerima potongan HTML daftar acara.
        if ($request->ajax()) {
            return view('discovery.partials.event-grid', compact('events'));
        }

        $categories = Event::CATEGORIES;

        return view('discovery.index', compact('events', 'categories'));
    }

    public function show(Event $event)
    {
        if (! in_array($event->status, ['published', 'completed', 'cancelled'])) {
            abort(404);
        }

        $event->load('organization');
        $registeredCount = $event->registeredCount();

        $registration = auth()->check()
            ? $event->registrations()->where('user_id', auth()->id())->first()
            : null;

        return view('discovery.show', compact('event', 'registeredCount', 'registration'));
    }

    private function publicEvents()
    {
        return Event::with('organization')
            ->withCount(['registrations as registered_count' => fn ($q) => $q->where('status', 'registered')])
            ->where('status', 'published')
            ->where('starts_at', '>=', now())
            ->orderBy('starts_at');
    }
}
