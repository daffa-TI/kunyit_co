@extends('layouts.app')

@section('title', $data ? 'Ubah Satuan' : 'Tambah Satuan')

@section('content')

<div class="page-heading">
    <h1>Satuan</h1>
</div>

<div class="content-panel form-panel">

    <h2>{{ $data ? 'Ubah satuan' : 'Tambah satuan' }}</h2>

    @if($errors->any())
        <div class="alert-error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form
        action="{{ $data
            ? url('/satuan/update/'.$data->idsatuan)
            : url('/satuan/simpan') }}"
        method="POST"
    >

        @csrf

        @if($data)
            @method('PUT')
        @endif

        <div class="form-group">

            <label>Nama satuan</label>

            <input
                type="text"
                name="nama_satuan"
                value="{{ old('nama_satuan', $data->nama_satuan ?? '') }}"
                placeholder="Masukkan nama satuan"
                maxlength="45"
                required
            >

        </div>

        <div class="form-actions">

            <button type="submit" class="btn-primary">
                Simpan
            </button>

            <a href="{{ url('/satuan') }}" class="btn-cancel">
                Batal
            </a>

        </div>

    </form>

</div>

@endsection
