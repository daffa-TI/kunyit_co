@extends('layouts.app')
@section('title', $margin ? 'Ubah Margin' : 'Tambah Margin')
@section('content')

<div class="page-heading">
    <h1>{{ $margin ? 'Ubah Margin Penjualan' : 'Tambah Margin Penjualan' }}</h1>
</div>

@if($errors->any())
    <div class="alert-error">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="content-panel form-panel">

    <form
        action="{{ $margin
            ? url('/margin/update/'.$margin->idmargin_penjualan)
            : url('/margin/simpan') }}"
        method="POST">

        @csrf

        @if($margin)
            @method('PUT')
        @endif

        {{-- PERSENTASE MARGIN --}}

        <div class="form-group">

            <label>Persentase margin (%)</label>

            <input
                type="number"
                name="persen"
                min="0"
                step="0.01"
                placeholder="Contoh: 25"
                value="{{ old('persen', $margin->persen ?? '') }}"
                required
            >

        </div>

        {{-- USER --}}

        <div class="form-group">

            <label>Dibuat oleh</label>

            <select name="iduser" required>

                <option value="">Pilih user</option>

                @foreach($user as $u)

                    <option
                        value="{{ $u->iduser }}"
                        {{ old('iduser', $margin->iduser ?? '') == $u->iduser ? 'selected' : '' }}
                    >
                        {{ $u->username }}
                    </option>

                @endforeach

            </select>

        </div>

        {{-- STATUS --}}

        <div class="form-group">

            <label>Status</label>

            <select name="status" required>

                <option
                    value="1"
                    {{ old('status', $margin->status ?? 1) == 1 ? 'selected' : '' }}
                >
                    Aktif
                </option>

                <option
                    value="0"
                    {{ old('status', $margin->status ?? 1) == 0 ? 'selected' : '' }}
                >
                    Nonaktif
                </option>

            </select>

        </div>

        {{-- TOMBOL AKSI --}}

        <div class="form-actions">

            <button type="submit" class="btn-primary">
                Simpan
            </button>

            <a href="{{ url('/margin') }}" class="btn-cancel">
                Batal
            </a>

        </div>

    </form>

</div>

@endsection
