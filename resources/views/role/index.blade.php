@extends('layouts.app')

@section('title', 'Role')

@section('content')

<div class="page-heading">
    <h1>Role</h1>
    <p>Data jabatan pengguna Kunyit Co.</p>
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

<div class="toolbar" style="justify-content: space-between;">

    <form action="{{ url('/role') }}"
        method="GET"
        class="search-form">

        <input type="text"
                name="cari"
                placeholder="Cari nama role..."
                value="{{ $cari }}">

        <button type="submit" class="btn-search">
            Cari
        </button>

    </form>

    <a href="{{ url('/role/tambah') }}"
    class="btn-primary">
        + Tambah Role
    </a>

</div>

<div class="table-container user-table">

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Role</th>
                <th>Jumlah User</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

            @forelse($role as $r)

            <tr>
                <td>{{ $r->id }}</td>

                <td>
                    <strong>{{ $r->jabatan }}</strong>
                </td>

                <td>{{ $r->jumlah_user }}</td>

                <td>
                    <div class="action-buttons">

                        <a href="{{ url('/role/ubah/'.$r->id) }}"
                            class="btn-edit">
                            Ubah
                        </a>

                        <form
                            action="{{ url('/role/hapus/'.$r->id) }}"
                            method="POST"
                            style="display:inline;"
                            onsubmit="return confirm('Yakin ingin menghapus role ini?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn-delete">
                                Hapus
                            </button>

                        </form>

                    </div>
                </td>
            </tr>

            @empty

            <tr>
                <td colspan="4">
                    Data role tidak ditemukan.
                </td>
            </tr>

            @endforelse

        </tbody>
    </table>

    <p>Jumlah data role: {{ count($role) }}</p>

</div>

@endsection
