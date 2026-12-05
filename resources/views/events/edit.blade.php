@extends('layouts.app')

@section('title', 'Edit Acara')

@section('content')
<div class="page-header">
    <div>
        <h1>Edit Acara</h1>
        <p>{{ $event->title }}</p>
    </div>
</div>

<div class="card form-card">
    <form method="POST" action="{{ route('events.update', $event) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('events.partials.form')

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('events.show', $event) }}" class="btn">Batal</a>
        </div>
    </form>
</div>
@endsection
