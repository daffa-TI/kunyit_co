@extends('layouts.app')
@section('title', 'Detail Pengadaan')
@section('content')

<div class="page-heading">
    <h1>
        Detail Pengadaan
        P{{ str_pad($pengadaan->idpengadaan, 3, '0', STR_PAD_LEFT) }}
    </h1>
    <p>Informasi dan rincian barang pengadaan.</p>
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

{{-- INFORMASI PENGADAAN --}}

<div class="content-panel">

    <h3>Informasi Pengadaan</h3>

    <div class="pengadaan-info">

        <div>
            <span>Kode Pengadaan</span>
            <strong>
                P{{ str_pad($pengadaan->idpengadaan, 3, '0', STR_PAD_LEFT) }}
            </strong>
        </div>

        <div>
            <span>Tanggal Pengadaan</span>
            <strong>
                {{ date('d/m/Y H:i:s', strtotime($pengadaan->timestamp)) }}
            </strong>
        </div>

        <div>
            <span>Vendor</span>
            <strong>{{ $pengadaan->nama_vendor }}</strong>
        </div>

        <div>
            <span>Operator</span>
            <strong>{{ $pengadaan->username }}</strong>
        </div>

        <div>
            <span>Status Pengadaan</span>

            <strong>
                @if($pengadaan->status == 'P')

                    <span class="status-pending">
                        Menunggu
                    </span>

                @elseif($pengadaan->status == 'A')

                    <span class="status-approved">
                        Disetujui
                    </span>

                @elseif($pengadaan->status == 'R')

                    <span class="status-rejected">
                        Ditolak
                    </span>

                @else

                    {{ $pengadaan->status }}

                @endif
            </strong>
        </div>

    </div>

</div>

{{-- DAFTAR BARANG --}}

<div class="content-panel">

    <div class="toolbar">

        <h3>Daftar Barang Pengadaan</h3>

        @if($pengadaan->status == 'P')

            <a href="{{ url('/pengadaan/'.$pengadaan->idpengadaan.'/detail/tambah') }}"
                class="btn-primary">
                + Tambah Barang
            </a>

        @endif

    </div>

    <div class="table-wrapper">

        <table class="data-table">

            <thead>
                <tr>
                    <th>ID Detail</th>
                    <th>Nama Barang</th>
                    <th>Satuan</th>
                    <th>Harga Satuan</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>

                    @if($pengadaan->status == 'P')
                        <th>Aksi</th>
                    @endif
                </tr>
            </thead>

            <tbody>

                @forelse($detail as $d)

                    <tr>

                        <td>
                            {{ $d->iddetail_pengadaan }}
                        </td>

                        <td>
                            <strong>{{ $d->nama_barang }}</strong>
                        </td>

                        <td>
                            {{ $d->nama_satuan }}
                        </td>

                        <td>
                            Rp {{ number_format($d->harga_satuan, 0, ',', '.') }}
                        </td>

                        <td>
                            {{ $d->jumlah }}
                        </td>

                        <td>
                            Rp {{ number_format($d->sub_total, 0, ',', '.') }}
                        </td>

                        @if($pengadaan->status == 'P')

                            <td>

                                <div class="action-buttons">

                                    <a href="{{ url('/pengadaan/'.$pengadaan->idpengadaan.'/detail/ubah/'.$d->iddetail_pengadaan) }}"
                                        class="btn-edit">
                                        Ubah
                                    </a>

                                    @if(count($detail) > 1)

                                        <form
                                            action="{{ url('/pengadaan/'.$pengadaan->idpengadaan.'/detail/hapus/'.$d->iddetail_pengadaan) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus barang ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn-delete">
                                                Hapus
                                            </button>

                                        </form>

                                    @endif

                                </div>

                            </td>

                        @endif

                    </tr>

                @empty

                    <tr>
                        <td colspan="{{ $pengadaan->status == 'P' ? 7 : 6 }}"
                            class="empty-data">
                            Belum ada detail barang.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="table-footer">
        Jumlah baris detail barang: {{ count($detail) }}
    </div>

    {{-- RINGKASAN TOTAL --}}

    <div class="pengadaan-summary">

        <div class="summary-row">

            <span>Subtotal</span>

            <strong>
                Rp {{ number_format($pengadaan->subtotal_nilai, 0, ',', '.') }}
            </strong>

        </div>

        <div class="summary-row">

            <span>PPN (11%)</span>

            <strong>
                Rp {{ number_format($pengadaan->ppn, 0, ',', '.') }}
            </strong>

        </div>

        <div class="summary-row summary-total">

            <span>Total Pengadaan</span>

            <strong>
                Rp {{ number_format($pengadaan->total_nilai, 0, ',', '.') }}
            </strong>

        </div>

    </div>

    @if($pengadaan->status != 'P')

        <p class="pengadaan-note">
            Pengadaan sudah dikonfirmasi.
            Detail barang tidak dapat diubah lagi.
        </p>

    @endif

    <div class="form-actions">

        <a href="{{ url('/pengadaan') }}"
            class="btn-cancel">
            Kembali
        </a>

    </div>

</div>

@endsection
