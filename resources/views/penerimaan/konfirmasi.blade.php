@extends('layouts.app')
@section('title', 'Konfirmasi Penerimaan')
@section('content')

<div class="page-heading">
    <h1>Konfirmasi Penerimaan Barang</h1>
    <p>Periksa kembali informasi sebelum menyimpan transaksi.</p>
</div>

@if($errors->any())
    <div class="alert-error">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<div class="content-panel" style="padding:24px;">

    <div style="background:#f5f7f6;
                padding:20px;
                border-radius:8px;
                margin-bottom:24px;">

        <p>
            Referensi Pengadaan:
            <strong>
                P{{ str_pad($id, 3, '0', STR_PAD_LEFT) }}
            </strong>
        </p>

        <p>
            Vendor:
            <strong>{{ $pengadaan->nama_vendor }}</strong>
        </p>

    </div>

    <h3>Ringkasan Penerimaan Barang</h3>

    <div class="table-wrapper" style="margin-top:16px;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nama Barang</th>
                    <th>Jumlah Diterima</th>
                    <th>Harga Satuan</th>
                    <th>Subtotal</th>
                </tr>
            </thead>

            <tbody>
                @foreach($detail as $d)
                    <tr>
                        <td>{{ $d->nama_barang }}</td>

                        <td>
                            {{ $d->sisa }}
                            {{ $d->nama_satuan }}
                        </td>

                        <td>
                            Rp{{ number_format($d->harga_satuan, 0, ',', '.') }}
                        </td>

                        <td>
                            Rp{{ number_format($d->sisa * $d->harga_satuan, 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div style="background:#f5f7f6;
                padding:20px;
                border-radius:8px;
                margin-top:24px;">

        <p>
            Subtotal:
            Rp{{ number_format($subtotal, 0, ',', '.') }}
        </p>

        <p>
            PPN (11%):
            Rp{{ number_format($ppn, 0, ',', '.') }}
        </p>

        <hr style="margin:15px 0;">

        <h2>
            Total Penerimaan:
            Rp{{ number_format($total, 0, ',', '.') }}
        </h2>

    </div>

    <p style="margin-top:20px; color:#666;">
        Pastikan seluruh sisa barang telah diterima
        dalam kondisi baik sebelum melakukan konfirmasi.
        Transaksi akan dicatat ke riwayat penerimaan.
    </p>

    <form action="{{ url('/penerimaan/simpan') }}"
            method="POST">

        @csrf

        <input type="hidden"
                name="idpengadaan"
                value="{{ $id }}">

        <div style="display:flex;
                    justify-content:flex-end;
                    gap:12px;
                    margin-top:24px;">

            <a href="{{ url('/penerimaan/tambah?idpengadaan='.$id) }}"
                class="btn-edit">
                Kembali
            </a>

            <button type="submit" class="btn-primary">
                Konfirmasi Penerimaan
            </button>

        </div>
    </form>

</div>

@endsection
