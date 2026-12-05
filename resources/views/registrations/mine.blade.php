@extends('layouts.app')

@section('title', 'Pendaftaran Saya')

@section('content')
<div class="page-header">
    <div>
        <h1>Pendaftaran Saya</h1>
        <p>Riwayat acara yang pernah Anda daftari.</p>
    </div>
    <a href="{{ route('discovery.index') }}" class="btn btn-primary">Cari Acara</a>
</div>

<div class="card">
    @if ($registrations->isEmpty())
        <div class="empty">Anda belum mendaftar acara apa pun. <a href="{{ route('discovery.index') }}">Jelajahi acara</a>.</div>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Acara</th>
                        <th>Tanggal acara</th>
                        <th>Didaftarkan</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($registrations as $registration)
                        <tr>
                            <td>
                                <a href="{{ route('discovery.show', $registration->event) }}"><strong>{{ $registration->event->title }}</strong></a>
                                <div class="small muted">{{ $registration->event->organization->name }} · {{ $registration->event->location ?? '-' }}</div>
                            </td>
                            <td class="small">{{ $registration->event->starts_at->translatedFormat('d M Y, H:i') }}</td>
                            <td class="small">{{ $registration->registered_at?->translatedFormat('d M Y') }}</td>
                            <td>
                                @if ($registration->checked_in_at)
                                    <span class="badge badge-attended">Hadir</span>
                                @elseif ($registration->status === 'registered')
                                    <span class="badge badge-registered">Terdaftar</span>
                                @else
                                    <span class="badge badge-cancelled">Dibatalkan</span>
                                @endif
                            </td>
                            <td class="text-right">
                                @if ($registration->status === 'registered' && ! $registration->checked_in_at && $registration->event->starts_at->isFuture())
                                    <form method="POST" action="{{ route('registrations.cancel', $registration->event) }}" class="inline-form"
                                          onsubmit="return confirm('Batalkan pendaftaran ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-danger btn-sm">Batalkan</button>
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
