@extends('layouts.app')

@section('title', 'Transaksi Penjualan')

@section('content')

<style>
.pos-layout {
    display: grid;
    grid-template-columns: 1.6fr 1fr;
    gap: 20px;
    align-items: start;
}
.pos-panel {
    background: white;
    padding: 20px;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
}
.pos-search, .pos-payment {
    width: 100%;
    padding: 12px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    box-sizing: border-box;
}
.product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
    gap: 14px;
    margin-top: 18px;
}
.product-card {
    border: 1px solid #e2e8f0;
    padding: 15px;
    border-radius: 8px;
}
.product-icon {
    background: #f1f5f9;
    color: #334155;
    text-align: center;
    padding: 20px;
    font-size: 30px;
    border-radius: 6px;
}
.pos-button {
    background: #1e3a5f;
    color: white;
    padding: 10px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    width: 100%;
}
.pos-button:disabled {
    opacity: .5;
    cursor: not-allowed;
}
.cart-item {
    padding: 14px 0;
    border-bottom: 1px solid #e2e8f0;
}
.cart-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-top: 8px;
}
.qty-button {
    padding: 5px 10px;
    border: 1px solid #cbd5e1;
    background: #f8fafc;
    border-radius: 4px;
    cursor: pointer;
}
.pos-total {
    display: flex;
    justify-content: space-between;
    margin: 16px 0;
}
@media(max-width: 800px) {
    .pos-layout {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="page-heading">
    <h2>Transaksi Penjualan</h2>
    <p>Pilih produk dan proses pembayaran pelanggan.</p>
    <a href="{{ url('/penjualan') }}">
        Riwayat Penjualan
    </a>
</div>

@if($errors->any())
    <div class="alert-error">
        {{ $errors->first() }}
    </div>
@endif

<div class="pos-layout">

    <div class="pos-panel">
        <h3>Daftar Produk</h3>

        <input type="text"
                id="search"
                class="pos-search"
                placeholder="Cari nama produk...">

        <div class="product-grid">

            @forelse($barang as $b)

            <div class="product-card"
                data-name="{{ strtolower($b->nama_barang) }}">

                <h4>{{ $b->nama_barang }}</h4>

                <strong>
                    Rp {{ number_format($b->harga_jual, 0, ',', '.') }}
                </strong>

                <p>Stok: {{ $b->stok }}</p>

                <button type="button"
                        class="pos-button"
                        onclick="tambahBarang({{ $b->idbarang }})">
                    + Tambah
                </button>

            </div>

            @empty
                <p>Tidak ada produk yang tersedia.</p>
            @endforelse

        </div>
    </div>

    <div class="pos-panel">

        <h3>Keranjang Penjualan</h3>

        <form action="{{ url('/penjualan/simpan') }}"
              method="POST"
              id="formPenjualan">

            @csrf

            <div id="keranjang"></div>
            <div id="inputDetail"></div>

            <div class="pos-total">
                <strong>Total Belanja</strong>
                <strong id="total">Rp 0</strong>
            </div>

            <label>Uang Diterima</label>

            <input type="number"
                    name="pembayaran"
                    id="pembayaran"
                    class="pos-payment"
                    min="0"
                    step="0.01"
                    placeholder="Masukkan nominal"
                    value="{{ old('pembayaran') }}"
                    required>

            <div class="pos-total">
                <span>Kembalian</span>
                <strong id="kembalian">Rp 0</strong>
            </div>

            <button type="submit"
                    class="pos-button"
                    id="btnBayar"
                    disabled>
                Bayar & Cetak Nota
            </button>

        </form>

    </div>

</div>

<script>
const produk = @json($barang);
const keranjang = {};

const rupiah = angka => new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 2
}).format(angka);

function tambahBarang(id) {
    const barang = produk.find(b => Number(b.idbarang) === Number(id));

    if (!barang) return;

    if (!keranjang[id]) {
        keranjang[id] = {
            ...barang,
            jumlah: 0
        };
    }

    if (keranjang[id].jumlah >= Number(barang.stok)) {
        alert('Stok barang tidak mencukupi.');
        return;
    }

    keranjang[id].jumlah++;
    renderKeranjang();
}

function kurangBarang(id) {
    if (!keranjang[id]) return;

    keranjang[id].jumlah--;

    if (keranjang[id].jumlah <= 0) {
        delete keranjang[id];
    }

    renderKeranjang();
}

function hapusBarang(id) {
    delete keranjang[id];
    renderKeranjang();
}

function buatTombol(teks, aksi) {
    const tombol = document.createElement('button');

    tombol.type = 'button';
    tombol.className = 'qty-button';
    tombol.textContent = teks;
    tombol.onclick = aksi;

    return tombol;
}

function renderKeranjang() {
    const area = document.getElementById('keranjang');
    const input = document.getElementById('inputDetail');

    area.replaceChildren();
    input.replaceChildren();

    let total = 0;

    Object.values(keranjang).forEach(b => {
        const subtotal = Number(b.harga_jual) * b.jumlah;
        total += subtotal;

        const item = document.createElement('div');
        item.className = 'cart-item';

        const nama = document.createElement('strong');
        nama.textContent = b.nama_barang;

        const row = document.createElement('div');
        row.className = 'cart-row';

        const jumlah = document.createElement('span');
        jumlah.textContent = b.jumlah;

        const harga = document.createElement('strong');
        harga.textContent = rupiah(subtotal);

        row.append(
            buatTombol('-', () => kurangBarang(b.idbarang)),
            jumlah,
            buatTombol('+', () => tambahBarang(b.idbarang)),
            harga,
            buatTombol('Hapus', () => hapusBarang(b.idbarang))
        );

        item.append(nama, row);
        area.append(item);

        const data = {
            'idbarang[]': b.idbarang,
            'jumlah[]': b.jumlah
        };

        Object.entries(data).forEach(([name, value]) => {
            const field = document.createElement('input');

            field.type = 'hidden';
            field.name = name;
            field.value = value;

            input.append(field);
        });
    });

    if (!Object.keys(keranjang).length) {
        area.textContent = 'Keranjang masih kosong.';
    }

    document.getElementById('total').textContent = rupiah(total);

    const bayar = Number(
        document.getElementById('pembayaran').value || 0
    );

    document.getElementById('kembalian').textContent =
        rupiah(Math.max(0, bayar - total));

    document.getElementById('btnBayar').disabled =
        !Object.keys(keranjang).length || bayar < total;
}

document.getElementById('pembayaran')
    .addEventListener('input', renderKeranjang);

document.getElementById('search')
    .addEventListener('input', function() {
        const keyword = this.value.toLowerCase();

        document.querySelectorAll('.product-card').forEach(card => {
            card.style.display =
                card.dataset.name.includes(keyword) ? '' : 'none';
        });
    });

document.getElementById('formPenjualan')
    .addEventListener('submit', function() {
        document.getElementById('btnBayar').disabled = true;
    });

const barangLama = @json(old('idbarang', []));
const jumlahLama = @json(old('jumlah', []));

Object.entries(barangLama || {}).forEach(([i, id]) => {
    const b = produk.find(p => Number(p.idbarang) === Number(id));
    const qty = Number(jumlahLama[i]);

    if (b && Number.isInteger(qty) && qty > 0) {
        keranjang[id] = {
            ...b,
            jumlah: Math.min(qty, Number(b.stok))
        };
    }
});

renderKeranjang();
</script>

@endsection
