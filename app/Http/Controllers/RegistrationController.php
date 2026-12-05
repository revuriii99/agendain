<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventRegistration;

class RegistrationController extends Controller
{
    /** Mendaftarkan pengguna yang sedang login ke sebuah acara. */
    public function store(Event $event)
    {
        $user = auth()->user();

        if ($event->status !== 'published' || $event->starts_at->isPast()) {
            return back()->with('error', 'Pendaftaran untuk acara ini sudah ditutup.');
        }

        if ($event->registration_deadline_at && now()->greaterThan($event->registration_deadline_at)) {
            return back()->with('error', 'Batas waktu pendaftaran sudah lewat.');
        }

        $registration = $event->registrations()->where('user_id', $user->id)->first();

        if ($registration && $registration->status === 'registered') {
            return back()->with('error', 'Anda sudah terdaftar pada acara ini.');
        }

        if ($event->capacity !== null && $event->registeredCount() >= $event->capacity) {
            return back()->with('error', 'Kuota peserta sudah penuh.');
        }

        if ($registration) {
            // Pendaftaran yang pernah dibatalkan diaktifkan kembali.
            $registration->update(['status' => 'registered', 'registered_at' => now(), 'checked_in_at' => null]);
        } else {
            $event->registrations()->create([
                'user_id' => $user->id,
                'participant_name' => $user->name,
                'email' => $user->email,
                'status' => 'registered',
                'registered_at' => now(),
            ]);
        }

        return back()->with('success', 'Pendaftaran berhasil! Acara ini tercatat di "Pendaftaran Saya".');
    }

    /** Membatalkan pendaftaran; data tetap disimpan sebagai riwayat. */
    public function cancel(Event $event)
    {
        $registration = $event->registrations()
            ->where('user_id', auth()->id())
            ->where('status', 'registered')
            ->first();

        if (! $registration) {
            return back()->with('error', 'Anda belum terdaftar pada acara ini.');
        }

        if ($event->starts_at->isPast()) {
            return back()->with('error', 'Pendaftaran tidak dapat dibatalkan setelah acara dimulai.');
        }

        $registration->update(['status' => 'cancelled']);

        return back()->with('success', 'Pendaftaran berhasil dibatalkan.');
    }

    /** Riwayat pendaftaran milik pengguna. */
    public function mine()
    {
        $registrations = auth()->user()->registrations()
            ->with('event.organization')
            ->latest('registered_at')
            ->get();

        return view('registrations.mine', compact('registrations'));
    }

    /** Daftar peserta acara untuk pengelola organisasi. */
    public function participants(Event $event)
    {
        abort_unless($event->organization->isManagedBy(auth()->user()), 403);

        $registrations = $event->registrations()
            ->with('user')
            ->orderByRaw("CASE status WHEN 'registered' THEN 0 ELSE 1 END")
            ->orderBy('participant_name')
            ->get();

        $stats = [
            'registered' => $registrations->where('status', 'registered')->count(),
            'attended' => $registrations->whereNotNull('checked_in_at')->count(),
            'cancelled' => $registrations->where('status', 'cancelled')->count(),
            'remaining' => $event->remainingCapacity(),
        ];

        return view('registrations.participants', compact('event', 'registrations', 'stats'));
    }

    /** Mencatat atau membatalkan kehadiran peserta (check-in manual). */
    public function checkIn(EventRegistration $registration)
    {
        abort_unless($registration->event->organization->isManagedBy(auth()->user()), 403);

        if ($registration->status !== 'registered') {
            return back()->with('error', 'Peserta yang membatalkan pendaftaran tidak dapat di-check-in.');
        }

        $registration->update([
            'checked_in_at' => $registration->checked_in_at ? null : now(),
        ]);

        $message = $registration->checked_in_at
            ? $registration->participant_name . ' tercatat hadir.'
            : 'Kehadiran ' . $registration->participant_name . ' dibatalkan.';

        return back()->with('success', $message);
    }
}
