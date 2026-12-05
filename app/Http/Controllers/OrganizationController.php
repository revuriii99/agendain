<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use App\Models\OrganizationMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrganizationController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Organisasi yang sudah diikuti (disetujui), beserta peran pengguna.
        $myMemberships = $user->memberships()
            ->with('organization')
            ->where('status', 'approved')
            ->get();

        $pendingIds = $user->memberships()->where('status', 'pending')->pluck('organization_id')->all();
        $joinedIds = $myMemberships->pluck('organization_id')->all();

        // Organisasi lain yang dapat diajukan keanggotaannya.
        $otherOrganizations = Organization::whereNotIn('id', $joinedIds)
            ->withCount(['members as approved_members_count' => fn ($q) => $q->where('status', 'approved')])
            ->latest()
            ->get();

        return view('organizations.index', compact('myMemberships', 'otherOrganizations', 'pendingIds'));
    }

    public function create()
    {
        return view('organizations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'institution' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $validated['created_by'] = auth()->id();

        // Organisasi dan keanggotaan owner disimpan dalam satu transaksi.
        $organization = DB::transaction(function () use ($validated) {
            $organization = Organization::create($validated);

            $organization->members()->create([
                'user_id' => auth()->id(),
                'role' => 'owner',
                'status' => 'approved',
                'approved_at' => now(),
            ]);

            return $organization;
        });

        return redirect()->route('organizations.show', $organization)
            ->with('success', 'Organisasi berhasil dibuat. Anda tercatat sebagai owner.');
    }

    public function show(Organization $organization)
    {
        $user = auth()->user();
        $organization->load('creator');

        $membership = $organization->membershipOf($user);
        $canManage = $organization->isManagedBy($user);

        $members = $organization->members()
            ->with('user')
            ->where('status', 'approved')
            ->orderByRaw("CASE role WHEN 'owner' THEN 0 WHEN 'admin' THEN 1 ELSE 2 END")
            ->get();

        $pendingRequests = $canManage
            ? $organization->members()->with('user')->where('status', 'pending')->latest()->get()
            : collect();

        // Anggota melihat semua acara; non-anggota hanya acara yang dipublikasikan.
        $events = $organization->events()
            ->when(! ($membership && $membership->status === 'approved'), fn ($q) => $q->where('status', 'published'))
            ->orderBy('starts_at', 'desc')
            ->get();

        return view('organizations.show', compact(
            'organization', 'membership', 'canManage', 'members', 'pendingRequests', 'events'
        ));
    }

    public function edit(Organization $organization)
    {
        abort_unless($organization->isManagedBy(auth()->user()), 403);

        return view('organizations.edit', compact('organization'));
    }

    public function update(Request $request, Organization $organization)
    {
        abort_unless($organization->isManagedBy(auth()->user()), 403);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'institution' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $organization->update($validated);

        return redirect()->route('organizations.show', $organization)
            ->with('success', 'Profil organisasi berhasil diperbarui.');
    }

    public function destroy(Organization $organization)
    {
        // Hanya owner yang boleh menghapus organisasi.
        $membership = $organization->membershipOf(auth()->user());
        abort_unless($membership && $membership->role === 'owner' && $membership->status === 'approved', 403);

        $organization->delete();

        return redirect()->route('organizations.index')
            ->with('success', 'Organisasi berhasil dihapus.');
    }
}
