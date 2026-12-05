@extends('layouts.app')

@section('title', 'Edit Organisasi')

@section('content')
<div class="page-header">
    <div>
        <h1>Edit Organisasi</h1>
        <p>{{ $organization->name }}</p>
    </div>
</div>

<div class="card form-card">
    <form method="POST" action="{{ route('organizations.update', $organization) }}">
        @csrf
        @method('PUT')
        @include('organizations.partials.form')

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('organizations.show', $organization) }}" class="btn">Batal</a>
        </div>
    </form>
</div>
@endsection
