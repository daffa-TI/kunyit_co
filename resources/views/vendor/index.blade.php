@extends('layouts.app')

@section('title', 'Vendor')

@section('content')

<div class="page-heading">
    <h1>Vendor</h1>
</div>

@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert-error">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<div class="toolbar">

    <form action="{{ url('/vendor') }}" method="GET" class="search-form">

        <input
            type="text"
            name="cari"
            placeholder="Cari nama vendor..."
            value="{{ $cari }}"
        >

        <button type="submit" class="btn-search">
            Cari
        </button>

    </form>

    <a href="{{ url('/vendor/tambah') }}" class="btn-primary">
        + Tambah vendor
    </a>

</div>

<div class="content-panel">

    <div class="table-wrapper">

        <table class="data-table">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Vendor</th>
                    <th>Badan Hukum</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($vendor as $v)

                    <tr>
                        <td>{{ $v->id }}</td>

                        <td>
                            <strong>{{ $v->vendor }}</strong>
                        </td>

                        <td>
                            @if($v->badan_hukum == 'Y')
                                Ya
                            @else
                                Tidak
                            @endif
                        </td>

                        <td>
                            @if($v->status_vendor == 'A')
                                <span class="status-active">Aktif</span>
                            @else
                                <span class="status-inactive">Nonaktif</span>
                            @endif
                        </td>

                        <td>
                            <div class="action-buttons">

                                <a
                                    href="{{ url('/vendor/ubah/'.$v->id) }}"
                                    class="btn-edit"
                                >
                                    Ubah
                                </a>

                                @if($v->status_vendor == 'A')

                                    <form
                                        action="{{ url('/vendor/hapus/'.$v->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menonaktifkan vendor ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-delete">
                                            Nonaktifkan
                                        </button>
                                    </form>

                                @endif

                            </div>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="empty-data">
                            Data vendor tidak ditemukan.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="table-footer">
        Jumlah data vendor: {{ count($vendor) }}
    </div>

</div>

@endsection
