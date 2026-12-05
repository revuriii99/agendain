<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\OrganizationMember;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $organizationIds = $user->approvedOrganizationIds();

        $events = Event::whereIn('organization_id', $organizationIds)->orderBy('starts_at', 'desc')->get();

        $tasks = Task::with(['event.organization', 'assignee'])
            ->whereHas('event', fn ($q) => $q->whereIn('organization_id', $organizationIds))
            ->when($request->filled('event_id'), fn ($q) => $q->where('event_id', $request->event_id))
            ->when($request->boolean('mine'), fn ($q) => $q->where('assigned_to', $user->id))
            ->orderByRaw('due_date IS NULL, due_date')
            ->get();

        // Dikelompokkan per status untuk papan kanban.
        $columns = collect(Task::STATUSES)->map(fn ($label, $status) => $tasks->where('status', $status));

        $summary = Task::progressSummary($organizationIds);
        $managedIds = $user->managedOrganizationIds();

        return view('tasks.index', compact('columns', 'events', 'summary', 'managedIds'));
    }

    public function create(Request $request)
    {
        $events = $this->manageableEvents();

        if ($events->isEmpty()) {
            return redirect()->route('tasks.index')
                ->with('error', 'Belum ada acara yang dapat Anda kelola. Buat acara terlebih dahulu.');
        }

        $members = $this->approvedMembers($events->pluck('organization_id')->unique()->all());
        $selectedEvent = $request->query('event_id');

        return view('tasks.create', compact('events', 'members', 'selectedEvent'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateTask($request);
        $validated['created_by'] = auth()->id();

        Task::create($validated);

        return redirect()->route('tasks.index', ['event_id' => $validated['event_id']])
            ->with('success', 'Tugas berhasil dibuat.');
    }

    public function show(Task $task)
    {
        $task->load(['event.organization', 'assignee', 'creator']);
        abort_unless($task->event->organization->hasApprovedMember(auth()->user()), 403);

        $canManage = $task->event->organization->isManagedBy(auth()->user());
        $canUpdateStatus = $canManage || $task->assigned_to === auth()->id();

        return view('tasks.show', compact('task', 'canManage', 'canUpdateStatus'));
    }

    public function edit(Task $task)
    {
        $this->authorizeManage($task);

        $events = $this->manageableEvents();
        $members = $this->approvedMembers($events->pluck('organization_id')->unique()->all());

        return view('tasks.edit', compact('task', 'events', 'members'));
    }

    public function update(Request $request, Task $task)
    {
        $this->authorizeManage($task);

        $task->update($this->validateTask($request));

        return redirect()->route('tasks.show', $task)
            ->with('success', 'Tugas berhasil diperbarui.');
    }

    /** Memperbarui status tugas melalui AJAX dari papan kanban. */
    public function updateStatus(Request $request, Task $task)
    {
        $organization = $task->event->organization;
        $allowed = $organization->isManagedBy(auth()->user()) || $task->assigned_to === auth()->id();
        abort_unless($allowed, 403, 'Hanya pengelola atau penanggung jawab tugas yang dapat mengubah status.');

        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(Task::STATUSES))],
        ]);

        $task->update($validated);

        return response()->json([
            'message' => 'Status "' . $task->title . '" menjadi ' . $task->statusLabel() . '.',
            'status' => $task->status,
            'summary' => Task::progressSummary(auth()->user()->approvedOrganizationIds()),
        ]);
    }

    public function destroy(Task $task)
    {
        $this->authorizeManage($task);
        $task->delete();

        return redirect()->route('tasks.index')
            ->with('success', 'Tugas berhasil dihapus.');
    }

    private function validateTask(Request $request): array
    {
        $validated = $request->validate([
            'event_id' => ['required', Rule::in($this->manageableEvents()->pluck('id')->all())],
            'assigned_to' => 'nullable|exists:users,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'priority' => ['required', Rule::in(array_keys(Task::PRIORITIES))],
            'status' => ['required', Rule::in(array_keys(Task::STATUSES))],
        ], [
            'event_id.in' => 'Anda hanya dapat menambahkan tugas pada acara yang Anda kelola.',
        ]);

        // Penanggung jawab wajib anggota yang disetujui dari organisasi penyelenggara.
        if (! empty($validated['assigned_to'])) {
            $event = Event::find($validated['event_id']);
            $isMember = OrganizationMember::where('organization_id', $event->organization_id)
                ->where('user_id', $validated['assigned_to'])
                ->where('status', 'approved')
                ->exists();

            if (! $isMember) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'assigned_to' => 'Penanggung jawab harus anggota organisasi penyelenggara acara.',
                ]);
            }
        }

        return $validated;
    }

    private function manageableEvents()
    {
        return Event::with('organization')
            ->whereIn('organization_id', auth()->user()->managedOrganizationIds())
            ->where('status', '!=', 'cancelled')
            ->orderBy('starts_at', 'desc')
            ->get();
    }

    private function approvedMembers(array $organizationIds)
    {
        return OrganizationMember::with('user')
            ->whereIn('organization_id', $organizationIds)
            ->where('status', 'approved')
            ->get();
    }

    private function authorizeManage(Task $task): void
    {
        abort_unless($task->event->organization->isManagedBy(auth()->user()), 403);
    }
}
