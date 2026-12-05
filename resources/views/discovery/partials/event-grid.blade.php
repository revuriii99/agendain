@if ($events->isEmpty())
    <div class="card empty">Tidak ada acara yang cocok. Coba kata kunci atau kategori lain.</div>
@else
    <div class="event-grid">
        @foreach ($events as $event)
            <a href="{{ route('discovery.show', $event) }}" class="event-card">
                <div class="poster">
                    @if ($event->posterUrl())
                        <img src="{{ $event->posterUrl() }}" alt="Poster {{ $event->title }}">
                    @else
                        <span class="poster-initial">{{ strtoupper(substr($event->title, 0, 1)) }}</span>
                    @endif
                    <span class="badge">{{ $event->category }}</span>
                </div>
                <div class="body">
                    <span class="date-pill">{{ $event->starts_at->translatedFormat('D, d M Y · H:i') }}</span>
                    <h3>{{ $event->title }}</h3>
                    <span class="meta">🏛 {{ $event->organization->name }}</span>
                    <span class="meta">📍 {{ $event->location ?? 'Lokasi menyusul' }}</span>
                    <div class="footer-row">
                        @if ($event->capacity)
                            @php($remaining = max(0, $event->capacity - $event->registered_count))
                            <span class="{{ $remaining === 0 ? 'overdue' : 'muted' }}">
                                {{ $remaining === 0 ? 'Kuota penuh' : 'Sisa ' . $remaining . ' kursi' }}
                            </span>
                        @else
                            <span class="muted">Kuota tidak dibatasi</span>
                        @endif
                        <strong style="color:var(--blue)">Detail →</strong>
                    </div>
                </div>
            </a>
        @endforeach
    </div>
@endif
