@extends('layouts.app')

@section('title', 'Tambah Tugas')

@section('content')
<div class="page-header">
    <div>
        <h1>Tambah Tugas</h1>
        <p>Bagikan tanggung jawab kepada anggota panitia.</p>
    </div>
</div>

<div class="card form-card">
    <form method="POST" action="{{ route('tasks.store') }}">
        @csrf
        @include('tasks.partials.form')

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan Tugas</button>
            <a href="{{ route('tasks.index') }}" class="btn">Batal</a>
        </div>
    </form>
</div>
@endsection
