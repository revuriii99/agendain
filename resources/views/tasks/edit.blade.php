@extends('layouts.app')

@section('title', 'Edit Tugas')

@section('content')
<div class="page-header">
    <div>
        <h1>Edit Tugas</h1>
        <p>{{ $task->title }}</p>
    </div>
</div>

<div class="card form-card">
    <form method="POST" action="{{ route('tasks.update', $task) }}">
        @csrf
        @method('PUT')
        @include('tasks.partials.form')

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('tasks.show', $task) }}" class="btn">Batal</a>
        </div>
    </form>
</div>
@endsection
