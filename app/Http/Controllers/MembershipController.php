<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use App\Models\OrganizationMember;
use Illuminate\Http\Request;

class MembershipController extends Controller
{
    /** Pengguna mengajukan diri untuk bergabung ke organisasi. */
    public function join(Organization $organization)
    {
        $membership = $organization->membershipOf(auth()->user());

        if ($membership && $membership->status === 'approved') {
            return back()->with('error', 'Anda sudah menjadi anggota organisasi ini.');
        }

        if ($membership && $membership->status === 'pending') {
            return back()->with('error', 'Permintaan Anda masih menunggu persetujuan.');
        }

        if ($membership) {
            // Permintaan yang pernah ditolak dapat diajukan kembali.
            $membership->update(['status' => 'pending', 'role' => 'member', 'approved_at' => null]);
        } else {
            $organization->members()->create([
                'user_id' => auth()->id(),
                'role' => 'member',
                'status' => 'pending',
            ]);
        }

        return back()->with('success', 'Permintaan bergabung berhasil dikirim.');
    }

    /** Owner/admin menyetujui permintaan (dipanggil melalui AJAX). */
    public function approve(Request $request, OrganizationMember $member)
    {
        return $this->decide($request, $member, 'approved');
    }

    /** Owner/admin menolak permintaan (dipanggil melalui AJAX). */
    public function reject(Request $request, OrganizationMember $member)
    {
        return $this->decide($request, $member, 'rejected');
    }

    /** Owner dapat mengubah peran anggota menjadi admin atau anggota biasa. */
    public function updateRole(Request $request, OrganizationMember $member)
    {
        $ownerMembership = $member->organization->membershipOf(auth()->user());
        abort_unless($ownerMembership && $ownerMembership->role === 'owner', 403);

        $validated = $request->validate(['role' => 'required|in:admin,member']);

        if ($member->role === 'owner') {
            return back()->with('error', 'Peran owner tidak dapat diubah.');
        }

        $member->update($validated);

        return back()->with('success', 'Peran ' . $member->user->name . ' diubah menjadi ' . $member->roleLabel() . '.');
    }

    private function decide(Request $request, OrganizationMember $member, string $status)
    {
        abort_unless($member->organization->isManagedBy(auth()->user()), 403);

        if ($member->status !== 'pending') {
            $message = 'Permintaan ini sudah diproses sebelumnya.';

            return $request->expectsJson()
                ? response()->json(['message' => $message], 422)
                : back()->with('error', $message);
        }

        $member->update([
            'status' => $status,
            'approved_at' => $status === 'approved' ? now() : null,
        ]);

        $message = $status === 'approved'
            ? $member->user->name . ' sekarang menjadi anggota.'
            : 'Permintaan ' . $member->user->name . ' ditolak.';

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'status' => $status,
                'member' => [
                    'name' => $member->user->name,
                    'email' => $member->user->email,
                    'role' => $member->roleLabel(),
                ],
            ]);
        }

        return back()->with('success', $message);
    }
}
