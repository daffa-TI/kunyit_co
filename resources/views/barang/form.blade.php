
@extends('layouts.app')

@section('title', $barang ? 'Ubah Barang' : 'Tambah Barang')

@section('content')

<div class="page-heading">
    <h1>Barang</h1>
</div>

<div class="content-panel form-panel">

    <h2>{{ $barang ? 'Ubah barang' : 'Tambah barang' }}</h2>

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
        action="{{ $barang
            ? url('/barang/update/'.$barang->idbarang)
            : url('/barang/simpan') }}"
        method="POST"
    >

        @csrf

        @if($barang)
            @method('PUT')
        @endif

        <div class="form-group">
            <label>Nama barang</label>

            <input
                type="text"
                name="nama"
                value="{{ old('nama', $barang->nama ?? '') }}"
                placeholder="Masukkan nama barang"
                maxlength="45"
                required
            >
        </div>

        <div class="form-row">

            <div class="form-group">
                <label>Jenis</label>

                <select name="jenis" required>
                    <option value="">- Pilih jenis -</option>

                    <option value="M"
                        {{ old('jenis', $barang->jenis ?? '') == 'M' ? 'selected' : '' }}>
                        Minuman
                    </option>

                    <option value="P"
                        {{ old('jenis', $barang->jenis ?? '') == 'P' ? 'selected' : '' }}>
                        Paket
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label>Satuan</label>

                <select name="idsatuan" required>
                    <option value="">- Pilih satuan -</option>

                    @foreach($satuan as $s)
                        <option
                            value="{{ $s->idsatuan }}"
                            {{ old('idsatuan', $barang->idsatuan ?? '') == $s->idsatuan ? 'selected' : '' }}
                        >
                            {{ $s->nama_satuan }}
                        </option>
                    @endforeach

                </select>
            </div>

        </div>

        <div class="form-row">

            <div class="form-group">
                <label>Harga beli (Rp)</label>

                <input
                    type="number"
                    name="harga"
                    value="{{ old('harga', $barang->harga ?? '') }}"
                    placeholder="Masukkan harga"
                    min="1"
                    required
                >
            </div>

            <div class="form-group">
                <label>Status</label>

                <select name="status" required>
                    <option value="1"
                        {{ old('status', $barang->status ?? 1) == 1 ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="0"
                        {{ old('status', $barang->status ?? 1) == 0 ? 'selected' : '' }}>
                        Nonaktif
                    </option>
                </select>
            </div>

        </div>

        <div class="form-actions">

            <button type="submit" class="btn-primary">
                Simpan
            </button>

            <a href="{{ url('/barang') }}" class="btn-cancel">
                Batal
            </a>

        </div>

    </form>

</div>

@endsection
