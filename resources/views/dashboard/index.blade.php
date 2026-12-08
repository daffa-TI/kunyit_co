<!-- Buat tampilan dashboard -->
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    <div class="page-heading">
        <h1>Dashboard</h1>
        <p>Ringkasan informasi dan aktivitas Kunyit Co.</p>
    </div>

    <div class="dashboard-cards">

        <div class="dashboard-card">
            <p>Total Barang</p>
            <h2>--</h2>
        </div>

        <div class="dashboard-card">
            <p>Total Vendor</p>
            <h2>--</h2>
        </div>

        <div class="dashboard-card">
            <p>Total Pengguna</p>
            <h2>--</h2>
        </div>

        <div class="dashboard-card">
            <p>Total Pengadaan</p>
            <h2>--</h2>
        </div>

    </div>

    <div class="content-panel">
        <h3>Selamat Datang di Kunyit Co.</h3>

        <p>
            Sistem informasi pengelolaan toko minuman herbal
            untuk mengelola data master dan transaksi pengadaan barang.
        </p>
    </div>

@endsection
