<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /** Semua data keanggotaan milik pengguna (pending, approved, rejected). */
    public function memberships(): HasMany
    {
        return $this->hasMany(OrganizationMember::class);
    }

    /** Organisasi yang diikuti pengguna melalui tabel pivot organization_members. */
    public function organizations(): BelongsToMany
    {
        return $this->belongsToMany(Organization::class, 'organization_members')
            ->withPivot(['role', 'status'])
            ->withTimestamps();
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(EventRegistration::class);
    }

    public function assignedTasks(): HasMany
    {
        return $this->hasMany(Task::class, 'assigned_to');
    }

    /** ID organisasi tempat pengguna sudah menjadi anggota yang disetujui. */
    public function approvedOrganizationIds(): array
    {
        return $this->memberships()
            ->where('status', 'approved')
            ->pluck('organization_id')
            ->all();
    }

    /** ID organisasi yang dapat dikelola pengguna (role owner atau admin). */
    public function managedOrganizationIds(): array
    {
        return $this->memberships()
            ->where('status', 'approved')
            ->whereIn('role', ['owner', 'admin'])
            ->pluck('organization_id')
            ->all();
    }
}
