@extends('layouts.app')
@section('title', 'Tambah Pengadaan')
@section('content')

<div class="page-heading">
    <h1>Tambah Pengadaan</h1>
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

    <form action="{{ url('/pengadaan/simpan') }}"
            method="POST">

        @csrf

        {{-- INFORMASI PENGADAAN --}}

        <h3>Informasi Pengadaan</h3>

        <div class="form-group">

            <label>Vendor</label>

            <select name="idvendor" required>

                <option value="">Pilih vendor</option>

                @foreach($vendor as $v)

                    <option value="{{ $v->idvendor }}"
                        {{ old('idvendor') == $v->idvendor ? 'selected' : '' }}>

                        {{ $v->nama_vendor }}

                    </option>

                @endforeach

            </select>

        </div>

        {{-- DETAIL BARANG --}}

        <h3>Detail Barang Pertama</h3>

        <div class="form-group">

            <label>Barang</label>

            <select name="idbarang" id="idbarang" required>

                <option value="">Pilih barang</option>

                @foreach($barang as $b)

                    <option value="{{ $b->idbarang }}"
                    data-harga="{{ $b->harga }}"
                    {{ old('idbarang') == $b->idbarang ? 'selected' : '' }}>

                        {{ $b->nama }}

                    </option>

                @endforeach

            </select>

        </div>

        <div class="form-group">

            <label>Harga satuan (Rp)</label>

            <input type="number"
                name="harga_satuan"
                id="harga_satuan"
                min="1"
                max="2147483647"
                step="1"
                value="{{ old('harga_satuan') }}"
                placeholder="Harga terisi otomatis"
                readonly
                required>

        </div>

        <div class="form-group">

            <label>Jumlah barang</label>

            <input type="number"
                    name="jumlah"
                    id="jumlah"
                    min="1"
                    max="2147483647"
                    step="1"
                    value="{{ old('jumlah') }}"
                    placeholder="Contoh: 50"
                    required>

        </div>

        {{-- ESTIMASI PERHITUNGAN --}}

        <div class="pengadaan-summary">

            <div class="summary-row">
                <span>Estimasi subtotal</span>
                <strong id="preview_subtotal">Rp 0</strong>
            </div>

            <div class="summary-row">
                <span>Estimasi PPN (11%)</span>
                <strong id="preview_ppn">Rp 0</strong>
            </div>

            <div class="summary-row summary-total">
                <span>Estimasi total</span>
                <strong id="preview_total">Rp 0</strong>
            </div>

        </div>

        {{-- TOMBOL SIMPAN DAN BATAL --}}

        <div class="form-actions">

            <button type="submit" class="btn-primary">
                Simpan pengadaan
            </button>

            <a href="{{ url('/pengadaan') }}"
                class="btn-cancel">
                Batal
            </a>

        </div>

    </form>

</div>

<script>
    const barang = document.getElementById('idbarang');
    const harga = document.getElementById('harga_satuan');
    const jumlah = document.getElementById('jumlah');

    function rupiah(nilai) {
        return 'Rp ' + nilai.toLocaleString('id-ID');
    }

    function isiHarga() {
        const pilihan = barang.options[barang.selectedIndex];

        harga.value = pilihan?.dataset.harga || '';

        hitungEstimasi();
    }

    function hitungEstimasi() {
        const h = Math.max(0, Number(harga.value) || 0);
        const j = Math.max(0, Number(jumlah.value) || 0);

        const subtotal = h * j;
        const ppn = Math.round(subtotal * 0.11);
        const total = subtotal + ppn;

        document.getElementById('preview_subtotal')
            .textContent = rupiah(subtotal);

        document.getElementById('preview_ppn')
            .textContent = rupiah(ppn);

        document.getElementById('preview_total')
            .textContent = rupiah(total);
    }

    barang.addEventListener('change', isiHarga);
    jumlah.addEventListener('input', hitungEstimasi);

    isiHarga();
</script>

@endsection
