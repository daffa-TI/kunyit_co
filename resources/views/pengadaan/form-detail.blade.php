@extends('layouts.app')
@section('title', $detail ? 'Ubah Detail Barang' : 'Tambah Detail Barang')
@section('content')

<div class="page-heading">
    <h1>
        {{ $detail ? 'Ubah Detail Barang' : 'Tambah Detail Barang' }}
    </h1>
    <p>
        Pengadaan
        P{{ str_pad($pengadaan->idpengadaan, 3, '0', STR_PAD_LEFT) }}
    </p>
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
    <form action="{{ $detail
        ? url('/pengadaan/'.$pengadaan->idpengadaan.'/detail/update/'.$detail->iddetail_pengadaan)
        : url('/pengadaan/'.$pengadaan->idpengadaan.'/detail/simpan') }}"
        method="POST">
        @csrf
        @if($detail)
            @method('PUT')
        @endif
        {{-- KODE PENGADAAN --}}
        <div class="form-group">
            <label>Kode Pengadaan</label>
            <input type="text"
                value="P{{ str_pad($pengadaan->idpengadaan, 3, '0', STR_PAD_LEFT) }}"
                readonly>
        </div>
        {{-- PILIH BARANG --}}
        <div class="form-group">
            <label>Nama Barang</label>
            <select name="idbarang" required>
                <option value="">
                    Pilih barang
                </option>
                @foreach($barang as $b)
                    <option value="{{ $b->idbarang }}"
                        @selected(old('idbarang', $detail->idbarang ?? '') == $b->idbarang)>
                        {{ $b->nama }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="form-row">
            {{-- HARGA SATUAN --}}
            <div class="form-group">
                <label>Harga Satuan (Rp)</label>
                <input type="number"
                    name="harga_satuan"
                    id="harga_satuan"
                    min="1"
                    max="2147483647"
                    step="1"
                    placeholder="Masukkan harga satuan"
                    value="{{ old('harga_satuan', $detail->harga_satuan ?? '') }}"
                    required>
            </div>
            {{-- JUMLAH --}}
            <div class="form-group">
                <label>Jumlah Barang</label>
                <input type="number"
                    name="jumlah"
                    id="jumlah"
                    min="1"
                    max="2147483647"
                    step="1"
                    placeholder="Masukkan jumlah barang"
                    value="{{ old('jumlah', $detail->jumlah ?? '') }}"
                    required>
            </div>
        </div>
        {{-- ESTIMASI SUBTOTAL --}}
        <div class="pengadaan-summary">
            <div class="summary-row">
                <span>Estimasi Subtotal Barang</span>
                <strong id="preview_subtotal">
                    Rp 0
                </strong>
            </div>
        </div>
        <p class="pengadaan-note">
            Subtotal, PPN, dan total pengadaan
            akan diperbarui otomatis oleh database.
        </p>
        <div class="form-actions">
            <button type="submit" class="btn-primary">
                {{ $detail ? 'Simpan Perubahan' : 'Tambah Barang' }}
            </button>
            <a href="{{ url('/pengadaan/detail/'.$pengadaan->idpengadaan) }}"
                class="btn-cancel">
                Batal
            </a>
        </div>
    </form>
</div>
<script>
    const harga = document.getElementById('harga_satuan');
    const jumlah = document.getElementById('jumlah');
    function hitungSubtotal() {
        const h = Math.max(0, Number(harga.value) || 0);
        const j = Math.max(0, Number(jumlah.value) || 0);
        const subtotal = h * j;
        document.getElementById('preview_subtotal')
            .textContent =
                'Rp ' + subtotal.toLocaleString('id-ID');
    }
    harga.addEventListener('input', hitungSubtotal);
    jumlah.addEventListener('input', hitungSubtotal);
    hitungSubtotal();
</script>
@endsection
