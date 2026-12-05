<div class="form-group">
    <label for="name">Nama organisasi</label>
    <input type="text" id="name" name="name" value="{{ old('name', $organization->name ?? '') }}" required>
</div>

<div class="form-group">
    <label for="institution">Institusi</label>
    <input type="text" id="institution" name="institution" value="{{ old('institution', $organization->institution ?? '') }}" placeholder="Contoh: Universitas Brawijaya">
</div>

<div class="form-group">
    <label for="description">Deskripsi</label>
    <textarea id="description" name="description">{{ old('description', $organization->description ?? '') }}</textarea>
</div>
