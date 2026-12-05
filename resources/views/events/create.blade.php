@extends('layouts.app')

@section('title', 'Buat Acara')

@section('content')
<div class="page-header">
    <div>
        <h1>Buat Acara</h1>
        <p>Simpan sebagai draft terlebih dahulu atau langsung publikasikan.</p>
    </div>
</div>

<div class="card form-card">
    <form method="POST" action="{{ route('events.store') }}" enctype="multipart/form-data">
        @csrf
        @include('events.partials.form')

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan Acara</button>
            <a href="{{ route('events.index') }}" class="btn">Batal</a>
        </div>
    </form>
</div>
@endsection
