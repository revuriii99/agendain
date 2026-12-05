@extends('layouts.app')

@section('title', 'Peserta ' . $event->title)

@section('content')
<div class="page-header">
    <div>
        <h1>Peserta & Kehadiran</h1>
        <p><a href="{{ route('events.show', $event) }}">{{ $event->title }}</a> · {{ $event->starts_at->translatedFormat('d M Y, H:i') }}</p>
    </div>
    <a href="{{ route('events.show', $event) }}" class="btn">Kembali ke Acara</a>
</div>

<div class="grid grid-4" style="margin-bottom:18px">
    <div class="stat"><div class="label">Terdaftar</div><div class="value">{{ $stats['registered'] }}</div></div>
    <div class="stat"><div class="label">Hadir</div><div class="value">{{ $stats['attended'] }}</div></div>
    <div class="stat"><div class="label">Sisa kuota</div><div class="value">{{ $stats['remaining'] ?? '∞' }}</div></div>
    <div class="stat"><div class="label">Membatalkan</div><div class="value">{{ $stats['cancelled'] }}</div></div>
</div>

<div class="card">
    @if ($registrations->isEmpty())
        <div class="empty">Belum ada peserta yang mendaftar.</div>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Peserta</th>
                        <th>Waktu daftar</th>
                        <th>Status</th>
                        <th class="text-right">Kehadiran</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($registrations as $registration)
                        <tr>
                            <td>
                                <div class="person">
                                    <span class="avatar">{{ strtoupper(substr($registration->participant_name, 0, 1)) }}</span>
                                    <div>
                                        <strong>{{ $registration->participant_name }}</strong>
                                        <div class="small muted">{{ $registration->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="small">{{ $registration->registered_at?->translatedFormat('d M Y, H:i') }}</td>
                            <td>
                                @if ($registration->status === 'cancelled')
                                    <span class="badge badge-cancelled">Dibatalkan</span>
                                @elseif ($registration->checked_in_at)
                                    <span class="badge badge-attended">Hadir · {{ $registration->checked_in_at->format('H:i') }}</span>
                                @else
                                    <span class="badge badge-pending">Belum hadir</span>
                                @endif
                            </td>
                            <td class="text-right">
                                @if ($registration->status === 'registered')
                                    <form method="POST" action="{{ route('registrations.checkin', $registration) }}" class="inline-form">
                                        @csrf
                                        @method('PATCH')
                                        @if ($registration->checked_in_at)
                                            <button type="submit" class="btn btn-sm">Batalkan Check-in</button>
                                        @else
                                            <button type="submit" class="btn btn-success btn-sm">Check-in</button>
                                        @endif
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
