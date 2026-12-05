<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\Task;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $organizationIds = $user->approvedOrganizationIds();
        $eventQuery = fn () => Event::whereIn('organization_id', $organizationIds);

        // Ringkasan acara [GN]
        $eventStats = [
            'organizations' => count($organizationIds),
            'total' => $eventQuery()->count(),
            'upcoming' => $eventQuery()->where('status', 'published')->where('starts_at', '>=', now())->count(),
            'completed' => $eventQuery()->where('status', 'completed')->count(),
            'registrations' => EventRegistration::where('status', 'registered')
                ->whereHas('event', fn ($q) => $q->whereIn('organization_id', $organizationIds))
                ->count(),
        ];

        $upcomingEvents = $eventQuery()
            ->with('organization')
            ->withCount(['registrations as registered_count' => fn ($q) => $q->where('status', 'registered')])
            ->whereIn('status', ['draft', 'published'])
            ->where('starts_at', '>=', now())
            ->orderBy('starts_at')
            ->take(5)
            ->get();

        // Ringkasan tugas [QA]
        $taskStats = Task::progressSummary($organizationIds);

        $myTasks = $user->assignedTasks()
            ->with('event')
            ->where('status', '!=', 'completed')
            ->orderByRaw('due_date IS NULL, due_date')
            ->take(5)
            ->get();

        $myRegistrationsCount = $user->registrations()->where('status', 'registered')->count();

        return view('dashboard.index', compact(
            'eventStats', 'upcomingEvents', 'taskStats', 'myTasks', 'myRegistrationsCount'
        ));
    }
}
