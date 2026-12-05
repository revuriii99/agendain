@extends('layouts.app')

@section('title', 'Acara')

@section('content')
<div class="page-header">
    <div>
        <h1>Acara</h1>
        <p>Acara dari organisasi yang Anda ikuti.</p>
    </div>
    <div class="actions">
        <form method="GET" class="inline-form">
            <select name="status" onchange="this.form.submit()" style="width:auto">
                <option value="">Semua status</option>
                @foreach (\App\Models\Event::STATUSES as $value => $label)
                    <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </form>
        @if (count($managedIds))
            <a href="{{ route('events.create') }}" class="btn btn-primary">+ Buat Acara</a>
        @endif
    </div>
</div>

<div class="card">
    @if ($events->isEmpty())
        <div class="empty">Belum ada acara. @if (count($managedIds))<a href="{{ route('events.create') }}">Buat acara pertama</a>.@endif</div>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Acara</th>
                        <th>Tanggal</th>
                        <th>Peserta</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($events as $event)
                        @php($canManage = in_array($event->organization_id, $managedIds))
                        <tr>
                            <td>
                                <a href="{{ route('events.show', $event) }}"><strong>{{ $event->title }}</strong></a>
                                <div class="small muted">{{ $event->organization->name }} · {{ $event->category }}</div>
                            </td>
                            <td class="small">{{ $event->starts_at->translatedFormat('d M Y, H:i') }}</td>
                            <td class="small">{{ $event->registered_count }}{{ $event->capacity ? ' / ' . $event->capacity : '' }}</td>
                            <td>
                                @if ($canManage)
                                    {{-- AJAX: status diubah tanpa memuat ulang halaman --}}
                                    <select class="js-event-status" data-url="{{ route('events.status', $event) }}"
                                            data-current="{{ $event->status }}" style="width:auto;padding:5px 8px;font-size:.85rem">
                                        @foreach (\App\Models\Event::STATUSES as $value => $label)
                                            <option value="{{ $value }}" @selected($event->status === $value)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                @else
                                    <span class="badge badge-{{ $event->status }}">{{ $event->statusLabel() }}</span>
                                @endif
                            </td>
                            <td class="text-right">
                                <div class="actions" style="justify-content:flex-end">
                                    <a href="{{ route('events.show', $event) }}" class="btn btn-sm">Detail</a>
                                    @if ($canManage)
                                        <a href="{{ route('events.edit', $event) }}" class="btn btn-sm">Edit</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.js-event-status').forEach(function (select) {
        select.addEventListener('change', async function () {
            select.disabled = true;

            try {
                const result = await sendJson(select.dataset.url, 'PATCH', { status: select.value });
                select.dataset.current = result.status;
                showToast(result.message);
            } catch (error) {
                select.value = select.dataset.current;
                showToast(error.message, true);
            } finally {
                select.disabled = false;
            }
        });
    });
</script>
@endpush
