@php($task = $task ?? null)

<div class="form-group">
    <label for="event_id">Acara</label>
    <select id="event_id" name="event_id" required>
        @foreach ($events as $event)
            <option value="{{ $event->id }}" data-organization="{{ $event->organization_id }}"
                @selected(old('event_id', $task?->event_id ?? $selectedEvent ?? null) == $event->id)>
                {{ $event->title }} — {{ $event->organization->name }}
            </option>
        @endforeach
    </select>
</div>

<div class="form-group">
    <label for="title">Judul tugas</label>
    <input type="text" id="title" name="title" value="{{ old('title', $task?->title) }}" required placeholder="Contoh: Koordinasi pembicara">
</div>

<div class="form-group">
    <label for="description">Deskripsi</label>
    <textarea id="description" name="description">{{ old('description', $task?->description) }}</textarea>
</div>

<div class="form-row">
    <div class="form-group">
        <label for="assigned_to">Penanggung jawab</label>
        <select id="assigned_to" name="assigned_to">
            <option value="">Belum ditugaskan</option>
            @foreach ($members as $member)
                <option value="{{ $member->user_id }}" data-organization="{{ $member->organization_id }}"
                    @selected(old('assigned_to', $task?->assigned_to) == $member->user_id)>
                    {{ $member->user->name }}
                </option>
            @endforeach
        </select>
        <div class="help">Hanya anggota organisasi penyelenggara yang ditampilkan.</div>
    </div>
    <div class="form-group">
        <label for="due_date">Tenggat</label>
        <input type="date" id="due_date" name="due_date" value="{{ old('due_date', $task?->due_date?->format('Y-m-d')) }}">
    </div>
</div>

<div class="form-row">
    <div class="form-group">
        <label for="priority">Prioritas</label>
        <select id="priority" name="priority" required>
            @foreach (\App\Models\Task::PRIORITIES as $value => $label)
                <option value="{{ $value }}" @selected(old('priority', $task?->priority ?? 'medium') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group">
        <label for="status">Status</label>
        <select id="status" name="status" required>
            @foreach (\App\Models\Task::STATUSES as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $task?->status ?? 'pending') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
</div>

@push('scripts')
<script>
    // Menampilkan hanya anggota dari organisasi penyelenggara acara yang dipilih.
    (function () {
        const eventSelect = document.getElementById('event_id');
        const assigneeSelect = document.getElementById('assigned_to');

        function filterAssignees() {
            const organization = eventSelect.selectedOptions[0].dataset.organization;
            const seen = new Set();

            Array.from(assigneeSelect.options).forEach(function (option) {
                if (!option.value) return;
                const visible = option.dataset.organization === organization && !seen.has(option.value);
                if (visible) seen.add(option.value);
                option.hidden = !visible;
                option.disabled = !visible;
                if (!visible && option.selected) assigneeSelect.value = '';
            });
        }

        eventSelect.addEventListener('change', filterAssignees);
        filterAssignees();
    })();
</script>
@endpush
