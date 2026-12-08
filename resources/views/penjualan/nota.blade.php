@extends('layouts.app')

@section('title', 'Nota Penjualan')

@section('content')

<style>
.nota {
    width: 300px;
    max-width: 100%;
    margin: 25px auto;
    padding: 22px;
    box-sizing: border-box;
    background: white;
    color: black;
    border: 1px solid #ddd;
    font-family: monospace;
    font-size: 12px;
}
.nota-header {
    text-align: center;
}
.nota-line {
    border-top: 1px dashed #555;
    margin: 12px 0;
}
.nota-row {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    margin: 6px 0;
}
.nota-actions {
    display: flex;
    justify-content: center;
    gap: 10px;
    flex-wrap: wrap;
}
@media print {
    body * {
        visibility: hidden;
    }
    #nota, #nota * {
        visibility: visible;
    }
    #nota {
        position: absolute;
        top: 0;
        left: 0;
        margin: 0;
        border: none;
        width: 72mm;
        padding: 3mm;
    }
}
</style>

@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="nota" id="nota">

    <div class="nota-header">
        <h2>KUNYIT CO</h2>
        <p>Minuman Herbal</p>
        <strong>NOTA PENJUALAN</strong>
    </div>

    <div class="nota-line"></div>

    <div class="nota-row">
        <span>No. Nota</span>
        <span>PJ-{{ str_pad($penjualan->idpenjualan, 3, '0', STR_PAD_LEFT) }}</span>
    </div>

    <div class="nota-row">
        <span>Tanggal</span>
        <span>{{ date('d/m/Y H:i', strtotime($penjualan->timestamp)) }}</span>
    </div>

    <div class="nota-row">
        <span>Kasir</span>
        <span>{{ $penjualan->username }}</span>
    </div>

    <div class="nota-line"></div>

    @foreach($detail as $d)

        <strong>{{ $d->nama_barang }}</strong>

        <div class="nota-row">
            <span>
                {{ $d->jumlah }} x
                {{ number_format($d->harga_jual, 2, ',', '.') }}
            </span>

            <span>
                {{ number_format($d->sub_total, 2, ',', '.') }}
            </span>
        </div>

    @endforeach

    <div class="nota-line"></div>

    <div class="nota-row">
        <strong>Total</strong>
        <strong>
            Rp {{ number_format($penjualan->total_nilai, 2, ',', '.') }}
        </strong>
    </div>

    <div class="nota-row">
        <span>Tunai</span>
        <span>
            Rp {{ number_format($penjualan->pembayaran, 2, ',', '.') }}
        </span>
    </div>

    <div class="nota-row">
        <span>Kembalian</span>
        <span>
            Rp {{ number_format($penjualan->kembalian, 2, ',', '.') }}
        </span>
    </div>

    <div class="nota-line"></div>

    <div class="nota-header">
        <p>Terima kasih telah berbelanja!</p>
        <p>Kunyit Co</p>
    </div>

</div>

<div class="nota-actions">

    <button type="button"
            class="btn-primary"
            onclick="window.print()">
        Cetak Nota
    </button>

    <a href="{{ url('/penjualan/tambah') }}"
        class="btn-primary">
        Transaksi Baru
    </a>

    <a href="{{ url('/penjualan') }}"
        class="btn-primary">
        Riwayat Penjualan
    </a>

</div>

@endsection
