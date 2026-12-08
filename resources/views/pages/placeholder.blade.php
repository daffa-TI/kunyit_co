
@extends('layouts.app')

@section('title', $judul)

@section('content')

    <div class="page-heading">
        <h1>{{ $judul }}</h1>
        <p>Halaman {{ $judul }} Kunyit Co.</p>
    </div>

    <div class="content-panel">
        <h3>{{ $judul }}</h3>
        <p>
            Halaman ini sedang dalam tahap pengembangan.
        </p>
    </div>

@endsection
