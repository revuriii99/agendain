<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organization extends Model
{
    protected $fillable = [
        'created_by',
        'name',
        'institution',
        'description',
        'logo_path',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /** Semua baris keanggotaan organisasi ini. */
    public function members(): HasMany
    {
        return $this->hasMany(OrganizationMember::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    /** Data keanggotaan milik pengguna tertentu, atau null jika belum pernah bergabung. */
    public function membershipOf(?User $user): ?OrganizationMember
    {
        if (! $user) {
            return null;
        }

        return $this->members()->where('user_id', $user->id)->first();
    }

    /** Pengguna merupakan anggota yang sudah disetujui. */
    public function hasApprovedMember(?User $user): bool
    {
        $membership = $this->membershipOf($user);

        return $membership !== null && $membership->status === 'approved';
    }

    /** Pengguna boleh mengelola organisasi (owner atau admin yang disetujui). */
    public function isManagedBy(?User $user): bool
    {
        $membership = $this->membershipOf($user);

        return $membership !== null
            && $membership->status === 'approved'
            && in_array($membership->role, ['owner', 'admin']);
    }
}
