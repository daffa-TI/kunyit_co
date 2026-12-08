@extends('layouts.app')

@section('title', $data ? 'Ubah Vendor' : 'Tambah Vendor')

@section('content')

<div class="page-heading">
    <h1>Vendor</h1>
</div>

<div class="content-panel form-panel">

    <h2>{{ $data ? 'Ubah vendor' : 'Tambah vendor' }}</h2>

    @if($errors->any())
        <div class="alert-error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form
        action="{{ $data
            ? url('/vendor/update/'.$data->idvendor)
            : url('/vendor/simpan') }}"
        method="POST"
    >

        @csrf

        @if($data)
            @method('PUT')
        @endif

        <div class="form-group">

            <label>Nama vendor</label>

            <input
                type="text"
                name="nama_vendor"
                value="{{ old('nama_vendor', $data->nama_vendor ?? '') }}"
                placeholder="Masukkan nama vendor"
                maxlength="100"
                required
            >

        </div>

        <div class="form-group">

            <label>Badan hukum</label>

            <select name="badan_hukum" required>

                <option value="">- Pilih badan hukum -</option>

                <option value="Y"
                    {{ old('badan_hukum', $data->badan_hukum ?? '') == 'Y' ? 'selected' : '' }}>
                    Ya
                </option>

                <option value="N"
                    {{ old('badan_hukum', $data->badan_hukum ?? '') == 'N' ? 'selected' : '' }}>
                    Tidak
                </option>

            </select>

        </div>

        <div class="form-actions">

            <button type="submit" class="btn-primary">
                Simpan
            </button>

            <a href="{{ url('/vendor') }}" class="btn-cancel">
                Batal
            </a>

        </div>

    </form>

</div>

@endsection
