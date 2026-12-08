@extends('layouts.app')

@section('title', 'Pengadaan')

@section('content')

<div class="page-heading">
    <h1>Pengadaan Barang</h1>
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

{{-- BAGIAN TAMBAH PENGADAAN --}}
<div class="content-panel pengadaan-intro">
    <h3>Daftar Transaksi Pengadaan Barang</h3>

    <p>
        Buat pengadaan barang dari vendor.
        Pengadaan yang dibuat akan menunggu penerimaan
        barang dan otomatis berstatus selesai setelah
        seluruh barang diterima.
    </p>

    <a href="{{ url('/pengadaan/tambah') }}"
        class="btn-primary">
        + Tambah Pengadaan Baru
    </a>
</div>

{{-- RIWAYAT PENGADAAN --}}
<div class="content-panel pengadaan-history">

    <h3>Riwayat Pengadaan Barang</h3>

    <div class="table-wrapper">
        <table class="data-table pengadaan-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tanggal</th>
                    <th>Vendor</th>
                    <th>Nama Barang</th>
                    <th>Jumlah</th>
                    <th>Operator</th>
                    <th>Status</th>
                    <th>Total Nilai</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pengadaan as $p)

                    @php
                        $items = $detailPerPengadaan[$p->idpengadaan] ?? [];
                    @endphp

                    <tr>

                        {{-- ID --}}
                        <td>
                            <a class="kode-pengadaan"
                                href="{{ url('/pengadaan/detail/'.$p->idpengadaan) }}"
                                title="Lihat detail pengadaan">

                                P{{ str_pad($p->idpengadaan, 3, '0', STR_PAD_LEFT) }}

                            </a>
                        </td>

                        {{-- TANGGAL --}}
                        <td>
                            {{ date('d/m/Y', strtotime($p->timestamp)) }}

                            <div class="pengadaan-time">
                                {{ date('H:i:s', strtotime($p->timestamp)) }}
                            </div>
                        </td>

                        {{-- VENDOR --}}
                        <td>{{ $p->nama_vendor }}</td>

                        {{-- NAMA BARANG --}}
                        <td>
                            @forelse($items as $d)
                                <div class="pengadaan-item">
                                    {{ $d->nama_barang }}
                                </div>
                            @empty
                                -
                            @endforelse
                        </td>

                        {{-- JUMLAH DAN SATUAN --}}
                        <td>
                            @forelse($items as $d)
                                <div class="pengadaan-item">
                                    {{ $d->jumlah }}
                                    {{ $d->nama_satuan }}
                                </div>
                            @empty
                                -
                            @endforelse
                        </td>

                        {{-- OPERATOR --}}
                        <td>{{ $p->username }}</td>

                        {{-- STATUS --}}
                        <td>
                            @if($p->status == 'P')
                                <span class="status-pending">
                                    Menunggu Penerimaan
                                </span>

                            @elseif($p->status == 'S')
                                <span class="status-approved">
                                    Selesai
                                </span>

                            @elseif($p->status == 'A')
                                <span class="status-approved">
                                    Disetujui
                                </span>

                            @elseif($p->status == 'R')
                                <span class="status-rejected">
                                    Ditolak
                                </span>

                            @else
                                {{ $p->status }}
                            @endif
                        </td>

                        {{-- TOTAL NILAI --}}
                        <td>
                            <strong>
                                Rp {{ number_format($p->total_nilai, 0, ',', '.') }}
                            </strong>
                        </td>

                        {{-- AKSI --}}
                        <td>
                            @if($p->status == 'P')

                                <div class="approval-buttons">

                                    {{-- TOLAK PENGADAAN --}}
                                    <form
                                        action="{{ url('/pengadaan/persetujuan/'.$p->idpengadaan) }}"
                                        method="POST"
                                        onsubmit="return confirm('Apakah pengadaan ini ingin ditolak?')">

                                        @csrf
                                        @method('PUT')

                                        <input type="hidden"
                                            name="status"
                                            value="R">

                                        <button type="submit"
                                            class="btn-reject"
                                            title="Tolak pengadaan"
                                            aria-label="Tolak pengadaan">

                                            &#10005;

                                        </button>

                                    </form>

                                </div>

                            @else

                                <span class="approval-finished">
                                    &mdash;
                                </span>

                            @endif
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="9" class="empty-data">
                            Belum ada riwayat pengadaan barang.
                        </td>
                    </tr>

                @endforelse
            </tbody>
        </table>
    </div>

    <div class="table-footer">
        Jumlah pengadaan: {{ count($pengadaan) }}
    </div>

</div>

@endsection
