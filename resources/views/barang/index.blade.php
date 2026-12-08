@extends('layouts.app')

@section('title', 'Barang')

@section('content')

<div class="page-heading">
    <h1>Barang</h1>
</div>

@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert-error">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="toolbar">
    <form action="{{ url('/barang') }}" method="GET" class="search-form">
        <input
            type="text"
            name="cari"
            placeholder="Cari nama barang..."
            value="{{ $cari }}"
        >
        <button type="submit" class="btn-search">
            Cari
        </button>
    </form>

    <a href="{{ url('/barang/tambah') }}" class="btn-primary">
        + Tambah barang
    </a>
</div>

<div class="content-panel">
    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama barang</th>
                    <th>Jenis</th>
                    <th>Satuan</th>
                    <th>Harga beli</th>
                    <th>Harga jual</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($barang as $b)
                    <tr>
                        <td>{{ $b->id }}</td>

                        <td>
                            <strong>{{ $b->barang }}</strong>
                        </td>

                        <td>
                            {{ $b->jenis == 'M' ? 'Minuman' : 'Paket' }}
                        </td>

                        <td>{{ $b->satuan }}</td>

                        <td>
                            Rp {{ number_format($b->harga, 0, ',', '.') }}
                        </td>

                        <td>
                            Rp {{ number_format($b->harga_jual, 0, ',', '.') }}
                        </td>

                        <td>{{ $b->stok }}</td>

                        <td>
                            @if($b->status == 1)
                                <span class="status-active">Aktif</span>
                            @else
                                <span class="status-inactive">Nonaktif</span>
                            @endif
                        </td>

                        <td>
                            <div class="action-buttons">
                                <a
                                    href="{{ url('/barang/ubah/'.$b->id) }}"
                                    class="btn-edit"
                                >
                                    Ubah
                                </a>

                                @if($b->status == 1)
                                    <form
                                        action="{{ url('/barang/hapus/'.$b->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menonaktifkan barang ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-delete">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="9" class="empty-data">
                            Data barang tidak ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="table-footer">
        Jumlah data barang: {{ count($barang) }}
    </div>
</div>

@endsection
