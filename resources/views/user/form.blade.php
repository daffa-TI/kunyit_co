@extends('layouts.app')

@section('title', $user ? 'Ubah User' : 'Tambah User')

@section('content')

<div class="page-heading">
    <h1>User</h1>
    <p>Pengelolaan data pengguna Kunyit Co.</p>
</div>

<div class="table-container">

    <h2>{{ $user ? 'Ubah User' : 'Tambah User' }}</h2>

    @if($errors->any())
        <div class="alert-error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ $user
            ? url('/user/update/'.$user->iduser)
            : url('/user/simpan') }}"
        method="POST">

        @csrf

        @if($user)
            @method('PUT')
        @endif

        <div class="form-group">
            <label>Username</label>
            <input type="text"
                    name="username"
                    value="{{ old('username', $user->username ?? '') }}"
                    placeholder="Masukkan username"
                    required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password"
                    name="password"
                    placeholder="{{ $user ? 'Kosongkan jika tidak diubah' : 'Masukkan password' }}"
                    {{ $user ? '' : 'required' }}>
        </div>

        <div class="form-group">
            <label>Jabatan</label>
            <select name="idrole" required>
                <option value="">- Pilih Jabatan -</option>

                @foreach($role as $r)
                    <option value="{{ $r->idrole }}"
                        {{ old('idrole', $user->idrole ?? '') == $r->idrole ? 'selected' : '' }}>
                        {{ $r->nama_role }}
                    </option>
                @endforeach

            </select>
        </div>

        <button type="submit" class="btn-primary">
            Simpan
        </button>

        <a href="{{ url('/user') }}" class="btn-edit">
            Batal
        </a>

    </form>

</div>

@endsection
