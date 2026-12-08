@extends('layouts.app')
@section('title', 'Margin Penjualan')
@section('content')

<div class="page-heading">
    <h1>Margin Penjualan</h1>
</div>

@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert-error">
        {{ session('error') }}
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

<div class="toolbar" style="justify-content: flex-end;">
    <a href="{{ url('/margin/tambah') }}"
        class="btn-primary">
        + Tambah margin
    </a>
</div>

<div class="content-panel">

    <div class="table-wrapper">

        <table class="data-table">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Persentase</th>
                    <th>Dibuat oleh</th>
                    <th>Tanggal dibuat</th>
                    <th>Terakhir diperbarui</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($margin as $m)

                    <tr>
                        <td>{{ $m->kode_margin }}</td>

                        <td>
                            <strong>{{ $m->persentase }}%</strong>
                        </td>

                        <td>{{ $m->dibuat }}</td>

                        <td>
                            {{ date('d/m/Y H:i', strtotime($m->tanggal_dibuat)) }}
                        </td>

                        <td>
                            {{ date('d/m/Y H:i', strtotime($m->terakhir_diperbarui)) }}
                        </td>

                        <td>
                            @if($m->status_margin == 1)
                                <span class="status-active">
                                    Aktif
                                </span>
                            @else
                                <span class="status-inactive">
                                    Nonaktif
                                </span>
                            @endif
                        </td>

                        <td>
                            <div class="action-buttons">

                                <a href="{{ url('/margin/ubah/'.$m->kode_margin) }}"
                                    class="btn-edit">
                                    Ubah
                                </a>

                                @if($m->status_margin == 1)

                                    <form
                                        action="{{ url('/margin/hapus/'.$m->kode_margin) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menonaktifkan margin ini?')">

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
                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="empty-data">
                            Data margin tidak ditemukan.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="table-footer">
        Jumlah data margin: {{ count($margin) }}
    </div>

</div>

@endsection
