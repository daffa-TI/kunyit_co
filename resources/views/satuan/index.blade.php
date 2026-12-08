@extends('layouts.app')

@section('title', 'Satuan')

@section('content')

<div class="page-heading">
    <h1>Satuan</h1>
</div>

@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert-error">
        {{ session('error') }}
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

    <form action="{{ url('/satuan') }}" method="GET" class="search-form">
        <input
            type="text"
            name="cari"
            placeholder="Cari satuan..."
            value="{{ $cari }}"
        >

        <button type="submit" class="btn-search">
            Cari
        </button>
    </form>

    <a href="{{ url('/satuan/tambah') }}" class="btn-primary">
        + Tambah satuan
    </a>

</div>

<div class="content-panel">

    <div class="table-wrapper">

        <table class="data-table">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Satuan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($satuan as $s)

                    <tr>
                        <td>{{ $s->id }}</td>

                        <td>
                            <strong>{{ $s->satuan }}</strong>
                        </td>

                        <td>
                            @if($s->status == 1)
                                <span class="status-active">Aktif</span>
                            @else
                                <span class="status-inactive">Nonaktif</span>
                            @endif
                        </td>

                        <td>
                            <div class="action-buttons">

                                <a
                                    href="{{ url('/satuan/ubah/'.$s->id) }}"
                                    class="btn-edit"
                                >
                                    Ubah
                                </a>

                                @if($s->status == 1)

                                    <form
                                        action="{{ url('/satuan/hapus/'.$s->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menonaktifkan satuan ini?')"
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
                        <td colspan="4" class="empty-data">
                            Data satuan tidak ditemukan.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="table-footer">
        Jumlah data satuan: {{ count($satuan) }}
    </div>

</div>

@endsection
