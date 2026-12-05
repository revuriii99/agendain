<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $managedIds = $user->managedOrganizationIds();

        $events = Event::with('organization')
            ->withCount(['registrations as registered_count' => fn ($q) => $q->where('status', 'registered')])
            ->whereIn('organization_id', $user->approvedOrganizationIds())
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->orderBy('starts_at', 'desc')
            ->get();

        return view('events.index', compact('events', 'managedIds'));
    }

    public function create()
    {
        $organizations = $this->managedOrganizations();

        if ($organizations->isEmpty()) {
            return redirect()->route('organizations.index')
                ->with('error', 'Anda harus menjadi owner/admin organisasi untuk membuat acara.');
        }

        return view('events.create', compact('organizations'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateEvent($request);
        $validated['created_by'] = auth()->id();

        if ($request->hasFile('poster')) {
            $validated['poster_path'] = $request->file('poster')->store('posters', 'public');
        }

        $event = Event::create($validated);

        return redirect()->route('events.show', $event)
            ->with('success', 'Acara berhasil dibuat.');
    }

    public function show(Event $event)
    {
        $user = auth()->user();
        abort_unless($event->organization->hasApprovedMember($user), 403);

        $event->load(['organization', 'creator']);
        $canManage = $event->organization->isManagedBy($user);

        $registeredCount = $event->registeredCount();
        $attendedCount = $event->registrations()->whereNotNull('checked_in_at')->count();
        $taskCounts = $event->tasks()->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('events.show', compact('event', 'canManage', 'registeredCount', 'attendedCount', 'taskCounts'));
    }

    public function edit(Event $event)
    {
        $this->authorizeManage($event);
        $organizations = $this->managedOrganizations();

        return view('events.edit', compact('event', 'organizations'));
    }

    public function update(Request $request, Event $event)
    {
        $this->authorizeManage($event);
        $validated = $this->validateEvent($request, true);

        if ($request->hasFile('poster')) {
            if ($event->poster_path) {
                Storage::disk('public')->delete($event->poster_path);
            }
            $validated['poster_path'] = $request->file('poster')->store('posters', 'public');
        }

        $event->update($validated);

        return redirect()->route('events.show', $event)
            ->with('success', 'Acara berhasil diperbarui.');
    }

    /** Mengubah status acara melalui AJAX dari halaman daftar acara. */
    public function updateStatus(Request $request, Event $event)
    {
        $this->authorizeManage($event);

        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(Event::STATUSES))],
        ]);

        $event->update($validated);

        return response()->json([
            'message' => 'Status "' . $event->title . '" diubah menjadi ' . $event->statusLabel() . '.',
            'status' => $event->status,
            'label' => $event->statusLabel(),
        ]);
    }

    public function destroy(Event $event)
    {
        $this->authorizeManage($event);

        if ($event->poster_path) {
            Storage::disk('public')->delete($event->poster_path);
        }

        $event->delete();

        return redirect()->route('events.index')
            ->with('success', 'Acara berhasil dihapus.');
    }

    private function validateEvent(Request $request, bool $isUpdate = false): array
    {
        $statuses = $isUpdate ? array_keys(Event::STATUSES) : ['draft', 'published'];

        return $request->validate([
            'organization_id' => ['required', Rule::in(auth()->user()->managedOrganizationIds())],
            'title' => 'required|string|max:255',
            'category' => ['required', Rule::in(Event::CATEGORIES)],
            'description' => 'nullable|string',
            'location' => 'nullable|string|max:255',
            'starts_at' => 'required|date',
            'ends_at' => 'required|date|after:starts_at',
            'registration_deadline_at' => 'nullable|date|before_or_equal:starts_at',
            'capacity' => 'nullable|integer|min:1',
            'status' => ['required', Rule::in($statuses)],
            'poster' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'organization_id.in' => 'Anda hanya dapat membuat acara untuk organisasi yang Anda kelola.',
            'ends_at.after' => 'Waktu selesai harus setelah waktu mulai.',
            'registration_deadline_at.before_or_equal' => 'Batas pendaftaran tidak boleh setelah acara dimulai.',
            'poster.max' => 'Ukuran poster maksimal 2 MB.',
        ]);
    }

    private function managedOrganizations()
    {
        return Organization::whereIn('id', auth()->user()->managedOrganizationIds())->orderBy('name')->get();
    }

    /** Hanya owner/admin organisasi penyelenggara yang boleh mengubah acara. */
    private function authorizeManage(Event $event): void
    {
        abort_unless($event->organization->isManagedBy(auth()->user()), 403);
    }
}
