@extends('layouts.app')

@section('title', $role ? 'Ubah Role' : 'Tambah Role')

@section('content')

<div class="page-heading">
    <h1>Role</h1>
    <p>Pengelolaan jabatan pengguna Kunyit Co.</p>
</div>

<div class="content-panel form-panel">

    <h2>{{ $role ? 'Ubah Role' : 'Tambah Role' }}</h2>

    @if($errors->any())
        <div class="alert-error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form
        action="{{ $role
            ? url('/role/update/'.$role->idrole)
            : url('/role/simpan') }}"
        method="POST">

        @csrf

        @if($role)
            @method('PUT')
        @endif

        <div class="form-group">

            <label>Nama Role</label>

            <input type="text"
                    name="nama_role"
                    value="{{ old('nama_role', $role->nama_role ?? '') }}"
                    placeholder="Masukkan nama role"
                    maxlength="100"
                    required>

        </div>

        <div class="form-actions">

            <button type="submit" class="btn-primary">
                Simpan
            </button>

            <a href="{{ url('/role') }}"
            class="btn-cancel">
                Batal
            </a>

        </div>

    </form>

</div>

@endsection
