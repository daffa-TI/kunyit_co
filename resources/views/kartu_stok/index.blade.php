@extends('layouts.app')

@section('title', 'Kartu Stok')

@section('content')

<style>
.stok-filter {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 20px;
}

.stok-filter select {
    padding: 10px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    min-width: 220px;
}

.stok-masuk {
    color: #15803d;
    font-weight: 600;
}

.stok-keluar {
    color: #dc2626;
    font-weight: 600;
}
</style>

<div class="page-heading">
    <h2>Kartu Stok</h2>
    <p>Riwayat pergerakan stok barang Kunyit Co.</p>
</div>

<div class="content-panel">

    <form method="GET"
          action="{{ url('/kartu-stok') }}"
          class="stok-filter">

        <label>Nama Barang</label>

        <select name="idbarang">
            <option value="">Semua Barang</option>

            @foreach($barang as $b)

                <option value="{{ $b->idbarang }}"
                    {{ request('idbarang') == $b->idbarang ? 'selected' : '' }}>
                    {{ $b->nama }}
                </option>

            @endforeach
        </select>

        <button type="submit" class="btn-primary">
            Filter
        </button>

        <a href="{{ url('/kartu-stok') }}">
            Reset
        </a>

    </form>

    <div class="table-wrapper">

        <table class="data-table">

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Tanggal</th>
                    <th>Nama Barang</th>
                    <th>Referensi</th>
                    <th>Keterangan</th>
                    <th>Masuk</th>
                    <th>Keluar</th>
                    <th>Saldo Stok</th>
                </tr>
            </thead>

            <tbody>

                @forelse($kartuStok as $k)

                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>
                        {{ date('d/m/Y H:i', strtotime($k->timestamp)) }}
                    </td>

                    <td>{{ $k->nama_barang }}</td>

                    <td>
                        @if($k->iddetail_penerimaan)
                            DP-{{ $k->iddetail_penerimaan }}
                        @elseif($k->iddetail_penjualan)
                            DJ-{{ $k->iddetail_penjualan }}
                        @else
                            -
                        @endif
                    </td>

                    <td>
                        @if($k->iddetail_penerimaan)
                            <span class="stok-masuk">
                                Penerimaan
                            </span>
                        @elseif($k->iddetail_penjualan)
                            <span class="stok-keluar">
                                Penjualan
                            </span>
                        @else
                            Penyesuaian Stok
                        @endif
                    </td>

                    <td class="stok-masuk">
                        {{ $k->jumlah_masuk }}
                    </td>

                    <td class="stok-keluar">
                        {{ $k->jumlah_keluar }}
                    </td>

                    <td>
                        <strong>{{ $k->saldo_stok }}</strong>
                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="8" style="text-align:center">
                        Belum ada riwayat kartu stok.
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="table-footer">
        Total {{ count($kartuStok) }} data
    </div>

</div>

@endsection
