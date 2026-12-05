@extends('layouts.public')

@section('title', 'Jelajahi Acara')

@section('content')
<div class="container">
    <div class="page-header">
        <div>
            <h1>Jelajahi Acara</h1>
            <p>Temukan seminar, workshop, dan kegiatan organisasi kampus.</p>
        </div>
    </div>

    <form class="search-bar" id="search-form" method="GET" action="{{ route('discovery.index') }}">
        <input type="search" name="q" id="search-input" value="{{ request('q') }}"
               placeholder="Cari judul acara, lokasi, atau organisasi..." autocomplete="off">
        <input type="hidden" name="category" id="category-input" value="{{ request('category') }}">
        <button type="submit" class="btn btn-primary">Cari</button>
    </form>

    <div class="chips">
        <button type="button" class="chip {{ request('category') ? '' : 'active' }}" data-category="">Semua</button>
        @foreach ($categories as $category)
            <button type="button" class="chip {{ request('category') === $category ? 'active' : '' }}" data-category="{{ $category }}">{{ $category }}</button>
        @endforeach
    </div>

    <div id="event-results">
        @include('discovery.partials.event-grid')
    </div>
</div>
@endsection

@push('scripts')
<script>
    // AJAX: pencarian dan filter kategori tanpa memuat ulang halaman.
    (function () {
        const form = document.getElementById('search-form');
        const input = document.getElementById('search-input');
        const categoryInput = document.getElementById('category-input');
        const results = document.getElementById('event-results');
        let timer;

        async function loadEvents() {
            const params = new URLSearchParams(new FormData(form));
            const url = form.action + '?' + params.toString();

            try {
                const response = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                if (!response.ok) throw new Error('Gagal memuat acara.');
                results.innerHTML = await response.text();
                history.replaceState(null, '', url);
            } catch (error) {
                showToast(error.message, true);
            }
        }

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            loadEvents();
        });

        input.addEventListener('input', function () {
            clearTimeout(timer);
            timer = setTimeout(loadEvents, 300);
        });

        document.querySelectorAll('.chip').forEach(function (chip) {
            chip.addEventListener('click', function () {
                document.querySelectorAll('.chip').forEach(c => c.classList.remove('active'));
                chip.classList.add('active');
                categoryInput.value = chip.dataset.category;
                loadEvents();
            });
        });
    })();
</script>
@endpush
