@extends('layouts.app')

@section('title', 'Buat Organisasi')

@section('content')
<div class="page-header">
    <div>
        <h1>Buat Organisasi</h1>
        <p>Anda akan otomatis menjadi owner organisasi ini.</p>
    </div>
</div>

<div class="card form-card">
    <form method="POST" action="{{ route('organizations.store') }}">
        @csrf
        @include('organizations.partials.form')

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('organizations.index') }}" class="btn">Batal</a>
        </div>
    </form>
</div>
@endsection
