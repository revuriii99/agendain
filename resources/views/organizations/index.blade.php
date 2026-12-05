@extends('layouts.app')

@section('title', 'Organisasi')

@section('content')
<div class="page-header">
    <div>
        <h1>Organisasi</h1>
        <p>Kelola organisasi Anda atau ajukan diri untuk bergabung.</p>
    </div>
    <a href="{{ route('organizations.create') }}" class="btn btn-primary">+ Buat Organisasi</a>
</div>

<div class="card">
    <div class="card-header"><h2>Organisasi Saya</h2></div>

    @forelse ($myMemberships as $membership)
        <div class="list-item">
            <div class="person">
                <span class="avatar">{{ strtoupper(substr($membership->organization->name, 0, 2)) }}</span>
                <div>
                    <a href="{{ route('organizations.show', $membership->organization) }}"><strong>{{ $membership->organization->name }}</strong></a>
                    <div class="small muted">{{ $membership->organization->institution ?? '-' }}</div>
                </div>
            </div>
            <span class="badge badge-{{ $membership->role }}">{{ $membership->roleLabel() }}</span>
        </div>
    @empty
        <div class="empty">Anda belum tergabung di organisasi mana pun. Buat organisasi baru atau ajukan bergabung di bawah.</div>
    @endforelse
</div>

<div class="card">
    <div class="card-header"><h2>Organisasi Lainnya</h2></div>

    @forelse ($otherOrganizations as $organization)
        <div class="list-item">
            <div class="person">
                <span class="avatar">{{ strtoupper(substr($organization->name, 0, 2)) }}</span>
                <div>
                    <a href="{{ route('organizations.show', $organization) }}"><strong>{{ $organization->name }}</strong></a>
                    <div class="small muted">{{ $organization->institution ?? '-' }} · {{ $organization->approved_members_count }} anggota</div>
                </div>
            </div>

            @if (in_array($organization->id, $pendingIds))
                <span class="badge badge-pending">Menunggu persetujuan</span>
            @else
                <form method="POST" action="{{ route('organizations.join', $organization) }}" class="inline-form">
                    @csrf
                    <button type="submit" class="btn btn-sm">Ajukan Bergabung</button>
                </form>
            @endif
        </div>
    @empty
        <div class="empty">Tidak ada organisasi lain.</div>
    @endforelse
</div>
@endsection
