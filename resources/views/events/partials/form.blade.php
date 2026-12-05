@php($event = $event ?? null)

<div class="form-row">
    <div class="form-group">
        <label for="organization_id">Organisasi penyelenggara</label>
        <select id="organization_id" name="organization_id" required>
            @foreach ($organizations as $organization)
                <option value="{{ $organization->id }}" @selected(old('organization_id', $event?->organization_id) == $organization->id)>
                    {{ $organization->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="form-group">
        <label for="category">Kategori</label>
        <select id="category" name="category" required>
            @foreach (\App\Models\Event::CATEGORIES as $category)
                <option value="{{ $category }}" @selected(old('category', $event?->category) === $category)>{{ $category }}</option>
            @endforeach
        </select>
    </div>
</div>

<div class="form-group">
    <label for="title">Judul acara</label>
    <input type="text" id="title" name="title" value="{{ old('title', $event?->title) }}" required>
</div>

<div class="form-group">
    <label for="description">Deskripsi</label>
    <textarea id="description" name="description">{{ old('description', $event?->description) }}</textarea>
</div>

<div class="form-group">
    <label for="location">Lokasi</label>
    <input type="text" id="location" name="location" value="{{ old('location', $event?->location) }}" placeholder="Contoh: Gedung F FILKOM">
</div>

<div class="form-row">
    <div class="form-group">
        <label for="starts_at">Waktu mulai</label>
        <input type="datetime-local" id="starts_at" name="starts_at" value="{{ old('starts_at', $event?->starts_at?->format('Y-m-d\TH:i')) }}" required>
    </div>
    <div class="form-group">
        <label for="ends_at">Waktu selesai</label>
        <input type="datetime-local" id="ends_at" name="ends_at" value="{{ old('ends_at', $event?->ends_at?->format('Y-m-d\TH:i')) }}" required>
    </div>
</div>

<div class="form-row">
    <div class="form-group">
        <label for="registration_deadline_at">Batas pendaftaran</label>
        <input type="datetime-local" id="registration_deadline_at" name="registration_deadline_at" value="{{ old('registration_deadline_at', $event?->registration_deadline_at?->format('Y-m-d\TH:i')) }}">
        <div class="help">Kosongkan jika pendaftaran dibuka sampai acara dimulai.</div>
    </div>
    <div class="form-group">
        <label for="capacity">Kapasitas peserta</label>
        <input type="number" id="capacity" name="capacity" min="1" value="{{ old('capacity', $event?->capacity) }}">
        <div class="help">Kosongkan jika tidak dibatasi.</div>
    </div>
</div>

<div class="form-row">
    <div class="form-group">
        <label for="poster">Poster</label>
        <input type="file" id="poster" name="poster" accept="image/png,image/jpeg,image/webp" class="form-control">
        <div class="help">JPG, PNG, atau WEBP. Maksimal 2 MB.@if ($event?->poster_path) Unggah file baru untuk mengganti poster.@endif</div>
    </div>
    <div class="form-group">
        <label for="status">Status</label>
        <select id="status" name="status" required>
            @foreach (\App\Models\Event::STATUSES as $value => $label)
                @if ($event || in_array($value, ['draft', 'published']))
                    <option value="{{ $value }}" @selected(old('status', $event?->status ?? 'draft') === $value)>{{ $label }}</option>
                @endif
            @endforeach
        </select>
        <div class="help">Draft tidak tampil di halaman publik.</div>
    </div>
</div>
