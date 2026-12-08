@extends('layouts.app')

@section('title', 'Penerimaan Barang')

@section('content')

<div class="page-heading">
    <h1>Daftar Penerimaan Barang</h1>
    <p>Riwayat transaksi penerimaan barang dari vendor.</p>
</div>

@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="toolbar">
    <a href="{{ url('/penerimaan/tambah') }}"
       class="btn-primary">
        + Terima Barang Baru
    </a>
</div>

<div class="content-panel">
    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID Penerimaan</th>
                    <th>Tanggal</th>
                    <th>Referensi</th>
                    <th>Vendor</th>
                    <th>Barang</th>
                    <th>Jumlah Diterima</th>
                    <th>Subtotal + PPN</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($penerimaan as $p)
                    <tr>
                        <td>
                            TR{{ str_pad($p->idpenerimaan, 3, '0', STR_PAD_LEFT) }}
                        </td>

                        <td>
                            {{ date('d/m/Y', strtotime($p->timestamp)) }}
                        </td>

                        <td>
                            P{{ str_pad($p->idpengadaan, 3, '0', STR_PAD_LEFT) }}
                        </td>

                        <td>{{ $p->nama_vendor }}</td>

                        <td>{{ $p->nama_barang }}</td>

                        <td>
                            {{ $p->jumlah_diterima }}
                            {{ $p->nama_satuan }}
                        </td>

                        <td>
                            Rp{{ number_format($p->subtotal, 0, ',', '.') }}
                        </td>

                        <td>
                            @if($p->status == 'S')
                                <span class="status-active">
                                    Selesai
                                </span>
                            @else
                                Menunggu
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="empty-data">
                            Belum ada riwayat penerimaan barang.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="table-footer">
        Jumlah transaksi:
        {{ collect($penerimaan)->unique('idpenerimaan')->count() }}
    </div>
</div>

@endsection
