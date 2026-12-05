@extends('layouts.app')

@section('title', $organization->name)

@section('content')
<div class="page-header">
    <div class="person">
        <span class="avatar" style="width:52px;height:52px;font-size:1.1rem">{{ strtoupper(substr($organization->name, 0, 2)) }}</span>
        <div>
            <h1 style="margin:0">{{ $organization->name }}</h1>
            <p>{{ $organization->institution ?? 'Institusi belum diisi' }}</p>
        </div>
    </div>

    <div class="actions">
        @if ($canManage)
            <a href="{{ route('events.create') }}" class="btn btn-primary">+ Buat Acara</a>
            <a href="{{ route('organizations.edit', $organization) }}" class="btn">Edit</a>
        @endif

        @if ($membership && $membership->role === 'owner')
            <form method="POST" action="{{ route('organizations.destroy', $organization) }}" class="inline-form"
                  onsubmit="return confirm('Hapus organisasi beserta seluruh acaranya?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Hapus</button>
            </form>
        @endif

        @if (! $membership || $membership->status === 'rejected')
            <form method="POST" action="{{ route('organizations.join', $organization) }}" class="inline-form">
                @csrf
                <button type="submit" class="btn btn-primary">Ajukan Bergabung</button>
            </form>
        @elseif ($membership->status === 'pending')
            <span class="badge badge-pending">Permintaan Anda menunggu persetujuan</span>
        @endif
    </div>
</div>

<div class="layout-2-1">
    <div class="stack">
        <div class="card">
            <h2>Tentang</h2>
            <p>{{ $organization->description ?: 'Belum ada deskripsi.' }}</p>
            <p class="small muted" style="margin:0">Dibuat oleh {{ $organization->creator->name ?? '-' }}</p>
        </div>

        @if ($canManage)
            <div class="card">
                <div class="card-header">
                    <h2>Permintaan Bergabung</h2>
                    <span class="badge badge-pending" id="pending-count">{{ $pendingRequests->count() }}</span>
                </div>

                <div id="pending-list">
                    @forelse ($pendingRequests as $request)
                        <div class="list-item" id="request-{{ $request->id }}">
                            <div class="person">
                                <span class="avatar">{{ strtoupper(substr($request->user->name, 0, 1)) }}</span>
                                <div>
                                    <strong>{{ $request->user->name }}</strong>
                                    <div class="small muted">{{ $request->user->email }} · {{ $request->created_at->diffForHumans() }}</div>
                                </div>
                            </div>
                            <div class="actions">
                                <button class="btn btn-success btn-sm js-decide" data-id="{{ $request->id }}"
                                        data-url="{{ route('memberships.approve', $request) }}">Setujui</button>
                                <button class="btn btn-danger btn-sm js-decide" data-id="{{ $request->id }}"
                                        data-url="{{ route('memberships.reject', $request) }}">Tolak</button>
                            </div>
                        </div>
                    @empty
                        <div class="empty" id="no-pending">Tidak ada permintaan yang menunggu.</div>
                    @endforelse
                </div>
            </div>
        @endif

        <div class="card">
            <div class="card-header"><h2>Acara</h2></div>
            @forelse ($events as $event)
                <div class="list-item">
                    <div>
                        <a href="{{ $membership && $membership->status === 'approved' ? route('events.show', $event) : route('discovery.show', $event) }}"><strong>{{ $event->title }}</strong></a>
                        <div class="small muted">{{ $event->starts_at->translatedFormat('d M Y, H:i') }} · {{ $event->location ?? '-' }}</div>
                    </div>
                    <span class="badge badge-{{ $event->status }}">{{ $event->statusLabel() }}</span>
                </div>
            @empty
                <div class="empty">Belum ada acara.</div>
            @endforelse
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2>Anggota</h2>
            <span class="badge" id="member-count">{{ $members->count() }}</span>
        </div>

        <div id="member-list">
            @foreach ($members as $member)
                <div class="list-item">
                    <div class="person">
                        <span class="avatar">{{ strtoupper(substr($member->user->name, 0, 1)) }}</span>
                        <div>
                            <strong>{{ $member->user->name }}</strong>
                            <div class="small muted">{{ $member->user->email }}</div>
                        </div>
                    </div>

                    @if ($membership && $membership->role === 'owner' && $member->role !== 'owner')
                        <form method="POST" action="{{ route('memberships.role', $member) }}" class="inline-form">
                            @csrf
                            @method('PATCH')
                            <select name="role" onchange="this.form.submit()" style="width:auto;padding:4px 8px;font-size:.8rem">
                                <option value="member" @selected($member->role === 'member')>Anggota</option>
                                <option value="admin" @selected($member->role === 'admin')>Admin</option>
                            </select>
                        </form>
                    @else
                        <span class="badge badge-{{ $member->role }}">{{ $member->roleLabel() }}</span>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // AJAX: menyetujui atau menolak permintaan bergabung tanpa memuat ulang halaman.
    document.querySelectorAll('.js-decide').forEach(function (button) {
        button.addEventListener('click', async function () {
            const row = document.getElementById('request-' + button.dataset.id);
            row.querySelectorAll('button').forEach(b => b.disabled = true);

            try {
                const result = await sendJson(button.dataset.url, 'PATCH');
                row.remove();

                const pendingCount = document.getElementById('pending-count');
                pendingCount.textContent = parseInt(pendingCount.textContent) - 1;

                if (result.status === 'approved') {
                    const item = document.createElement('div');
                    item.className = 'list-item';
                    item.innerHTML = '<div class="person"><span class="avatar"></span><div><strong></strong>' +
                        '<div class="small muted"></div></div></div><span class="badge badge-member"></span>';
                    item.querySelector('.avatar').textContent = result.member.name.charAt(0).toUpperCase();
                    item.querySelector('strong').textContent = result.member.name;
                    item.querySelector('.small').textContent = result.member.email;
                    item.querySelector('.badge').textContent = result.member.role;
                    document.getElementById('member-list').appendChild(item);

                    const memberCount = document.getElementById('member-count');
                    memberCount.textContent = parseInt(memberCount.textContent) + 1;
                }

                showToast(result.message);
            } catch (error) {
                row.querySelectorAll('button').forEach(b => b.disabled = false);
                showToast(error.message, true);
            }
        });
    });
</script>
@endpush
