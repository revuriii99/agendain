<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    public const STATUSES = [
        'pending' => 'To Do',
        'in_progress' => 'In Progress',
        'completed' => 'Selesai',
    ];

    public const PRIORITIES = [
        'low' => 'Rendah',
        'medium' => 'Sedang',
        'high' => 'Tinggi',
    ];

    protected $fillable = [
        'event_id',
        'created_by',
        'assigned_to',
        'title',
        'description',
        'due_date',
        'priority',
        'status',
    ];

    protected $casts = [
        'due_date' => 'date',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function priorityLabel(): string
    {
        return self::PRIORITIES[$this->priority] ?? $this->priority;
    }

    /** Tugas melewati tenggat dan belum selesai. */
    public function isOverdue(): bool
    {
        return $this->due_date !== null
            && $this->status !== 'completed'
            && $this->due_date->isBefore(today());
    }

    /**
     * Ringkasan progres tugas untuk daftar organisasi tertentu.
     * Dipakai oleh dashboard dan papan tugas.
     */
    public static function progressSummary(array $organizationIds): array
    {
        $counts = self::whereHas('event', function ($query) use ($organizationIds) {
            $query->whereIn('organization_id', $organizationIds);
        })
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $total = (int) $counts->sum();
        $completed = (int) ($counts['completed'] ?? 0);

        return [
            'total' => $total,
            'pending' => (int) ($counts['pending'] ?? 0),
            'in_progress' => (int) ($counts['in_progress'] ?? 0),
            'completed' => $completed,
            'percent' => $total > 0 ? (int) round($completed / $total * 100) : 0,
        ];
    }
}
