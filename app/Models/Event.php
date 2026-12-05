<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    public const CATEGORIES = ['Seminar', 'Workshop', 'Webinar', 'Lomba', 'Sosial', 'Lainnya'];

    public const STATUSES = [
        'draft' => 'Draft',
        'published' => 'Published',
        'cancelled' => 'Dibatalkan',
        'completed' => 'Selesai',
    ];

    protected $fillable = [
        'organization_id',
        'created_by',
        'title',
        'category',
        'description',
        'location',
        'starts_at',
        'ends_at',
        'registration_deadline_at',
        'capacity',
        'poster_path',
        'status',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'registration_deadline_at' => 'datetime',
    ];

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(EventRegistration::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    /** Jumlah pendaftar aktif (tidak termasuk yang membatalkan). */
    public function registeredCount(): int
    {
        return $this->registrations()->where('status', 'registered')->count();
    }

    /** Sisa kuota, atau null jika kapasitas tidak dibatasi. */
    public function remainingCapacity(): ?int
    {
        if ($this->capacity === null) {
            return null;
        }

        return max(0, $this->capacity - $this->registeredCount());
    }

    public function posterUrl(): ?string
    {
        return $this->poster_path ? asset('storage/' . $this->poster_path) : null;
    }
}
