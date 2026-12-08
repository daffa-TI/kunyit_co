@extends('layouts.app')

@section('title', 'Penjualan')

@section('content')

<div class="page-heading">

    <h2>Penjualan</h2>
    <p>Riwayat transaksi penjualan Kunyit Co.</p>

    <a href="{{ url('/penjualan/tambah') }}"
       class="btn-primary">
        + Transaksi Baru
    </a>

</div>

@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="content-panel">

    <div class="table-wrapper">

        <table class="data-table">

            <thead>
                <tr>
                    <th>No.</th>
                    <th>No. Penjualan</th>
                    <th>Tanggal</th>
                    <th>Kasir</th>
                    <th>Total</th>
                    <th>Pembayaran</th>
                    <th>Kembalian</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($penjualan as $p)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>
                        PJ-{{ str_pad($p->idpenjualan, 3, '0', STR_PAD_LEFT) }}
                    </td>

                    <td>
                        {{ date('d/m/Y H:i', strtotime($p->timestamp)) }}
                    </td>

                    <td>{{ $p->username }}</td>

                    <td>
                        Rp {{ number_format($p->total_nilai, 2, ',', '.') }}
                    </td>

                    <td>
                        Rp {{ number_format($p->pembayaran, 2, ',', '.') }}
                    </td>

                    <td>
                        Rp {{ number_format($p->kembalian, 2, ',', '.') }}
                    </td>

                    <td>
                        @if($p->status === 'S')
                            <span class="status-approved">
                                Selesai
                            </span>
                        @elseif($p->status === 'P')
                            <span class="status-pending">
                                Menunggu
                            </span>
                        @else
                            {{ $p->status }}
                        @endif
                    </td>

                    <td>
                        @if($p->status === 'S')
                            <a href="{{ url('/penjualan/nota/' . $p->idpenjualan) }}">
                                Lihat Nota
                            </a>
                        @else
                            -
                        @endif
                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="9" style="text-align:center">
                        Belum ada transaksi penjualan.
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="table-footer">
        Total {{ count($penjualan) }} transaksi
    </div>

</div>

@endsection
