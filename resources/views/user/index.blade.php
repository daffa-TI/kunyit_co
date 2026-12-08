@extends('layouts.app')

@section('title', 'User')

@section('content')

<div class="page-heading">
    <h1>User</h1>
    <p>Data pengguna Kunyit Co.</p>
</div>

@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="toolbar">
    <a href="{{ url('/user/tambah') }}" class="btn-primary">
        + Tambah User
    </a>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Jabatan</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($user as $u)
            <tr>
                <td>{{ $u->id }}</td>
                <td><strong>{{ $u->pengguna }}</strong></td>
                <td>{{ $u->jabatan }}</td>
                <td>
                    <a href="{{ url('/user/ubah/'.$u->id) }}"
                        class="btn-edit">
                        Ubah
                    </a>

                    <form action="{{ url('/user/hapus/'.$u->id) }}"
                        method="POST"
                        style="display:inline;"
                        onsubmit="return confirm('Yakin ingin menghapus user ini?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn-delete">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4">Belum ada data pengguna.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <p>Jumlah data user: {{ count($user) }}</p>
</div>

@endsection
