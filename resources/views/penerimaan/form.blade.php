@extends('layouts.app')

@section('title', 'Catat Penerimaan Barang')

@section('content')

<div class="page-heading">
    <h1>Catat Penerimaan Barang</h1>
    <p>Pilih transaksi pengadaan yang akan diterima.</p>
</div>

@if($errors->any())
    <div class="alert-error">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<div class="content-panel" style="padding: 24px;">

    <form action="{{ url('/penerimaan/tambah') }}"
          method="GET">

        <div class="form-group">
            <label>Referensi Pengadaan</label>

            <select name="idpengadaan"
                    onchange="this.form.submit()"
                    style="width:100%; padding:12px;">

                <option value="">
                    -- Pilih Transaksi Pengadaan --
                </option>

                @foreach($pengadaan as $p)
                    <option value="{{ $p->idpengadaan }}"
                        {{ $id == $p->idpengadaan ? 'selected' : '' }}>

                        P{{ str_pad($p->idpengadaan, 3, '0', STR_PAD_LEFT) }}
                        - {{ $p->nama_vendor }}

                    </option>
                @endforeach
            </select>
        </div>
    </form>

    <h3 style="margin:24px 0 16px;">
        Daftar Barang dari Pengadaan
    </h3>

    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nama Barang</th>
                    <th>Satuan</th>
                    <th>Dipesan</th>
                    <th>Sudah Diterima</th>
                    <th>Sisa</th>
                    <th>Harga Satuan</th>
                    <th>Subtotal</th>
                </tr>
            </thead>

            <tbody>
                @forelse($detail as $d)
                    <tr>
                        <td>{{ $d->nama_barang }}</td>
                        <td>{{ $d->nama_satuan }}</td>
                        <td>{{ $d->dipesan }}</td>
                        <td>{{ $d->diterima }}</td>
                        <td>{{ $d->sisa }}</td>

                        <td>
                            Rp{{ number_format($d->harga_satuan, 0, ',', '.') }}
                        </td>

                        <td>
                            Rp{{ number_format($d->sisa * $d->harga_satuan, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-data">
                            Pilih transaksi pengadaan terlebih dahulu.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="background:#f5f7f6;
                padding:20px;
                border-radius:8px;
                margin-top:24px;">

        <p>
            Subtotal:
            <strong>
                Rp{{ number_format($subtotal, 0, ',', '.') }}
            </strong>
        </p>

        <p>
            PPN (11%):
            <strong>
                Rp{{ number_format($ppn, 0, ',', '.') }}
            </strong>
        </p>

        <hr style="margin:15px 0;">

        <h3>
            Total Nilai Penerimaan:
            Rp{{ number_format($total, 0, ',', '.') }}
        </h3>

    </div>

    <form action="{{ url('/penerimaan/konfirmasi') }}"
          method="GET">

        <input type="hidden"
               name="idpengadaan"
               value="{{ $id }}">

        <div style="display:flex;
                    justify-content:flex-end;
                    gap:12px;
                    margin-top:24px;">

            <a href="{{ url('/penerimaan') }}"
               class="btn-edit">
                Batal
            </a>

            @if(collect($detail)->sum('sisa') > 0)
                <button type="submit" class="btn-primary">
                    Lanjut
                </button>
            @endif

        </div>
    </form>

</div>

@endsection
