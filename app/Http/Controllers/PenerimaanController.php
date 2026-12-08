<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenerimaanController extends Controller
{
    // DAFTAR RIWAYAT PENERIMAAN
    public function index()
    {
        $penerimaan = DB::select("
            SELECT
                pr.idpenerimaan,
                pr.timestamp,
                pr.idpengadaan,
                pr.status,
                v.nama_vendor,
                b.nama AS nama_barang,
                s.nama_satuan,
                dpr.jumlah_diterima,
                (
                    dpr.jumlah_diterima * dp.harga_satuan
                    + fn_harga_ppn(
                        dpr.jumlah_diterima * dp.harga_satuan
                    )
                ) AS subtotal
            FROM penerimaan pr
            JOIN pengadaan p
                ON pr.idpengadaan = p.idpengadaan
            JOIN vendor v
                ON p.vendor_idvendor = v.idvendor
            JOIN detail_penerimaan dpr
                ON pr.idpenerimaan = dpr.idpenerimaan
            JOIN detail_pengadaan dp
                ON dpr.iddetail_pengadaan = dp.iddetail_pengadaan
            JOIN barang b
                ON dp.idbarang = b.idbarang
            JOIN satuan s
                ON b.idsatuan = s.idsatuan
            ORDER BY pr.idpenerimaan DESC
        ");

        return view('penerimaan.index', compact('penerimaan'));
    }

    // MENGAMBIL DETAIL PENGADAAN
    private function getDetail($id)
    {
        return DB::select("
            SELECT
                d.iddetail_pengadaan,
                b.nama AS nama_barang,
                s.nama_satuan,
                d.harga_satuan,
                d.jumlah AS dipesan,
                COALESCE(r.diterima, 0) AS diterima,
                d.jumlah - COALESCE(r.diterima, 0) AS sisa
            FROM detail_pengadaan d
            JOIN pengadaan p
                ON d.idpengadaan = p.idpengadaan
            JOIN barang b
                ON d.idbarang = b.idbarang
            JOIN satuan s
                ON b.idsatuan = s.idsatuan
            LEFT JOIN (
                SELECT
                    dp.iddetail_pengadaan,
                    SUM(dp.jumlah_diterima) AS diterima
                FROM detail_penerimaan dp
                JOIN penerimaan pr
                    ON dp.idpenerimaan = pr.idpenerimaan
                WHERE pr.status = 'S'
                GROUP BY dp.iddetail_pengadaan
            ) r ON d.iddetail_pengadaan = r.iddetail_pengadaan
            WHERE d.idpengadaan = ?
                AND p.status = 'P'
        ", [$id]);
    }

    // MENGHITUNG TOTAL
    private function hitungTotal($detail)
    {
        $subtotal = collect($detail)->sum(function ($d) {
            return $d->sisa * $d->harga_satuan;
        });

        $ppn = DB::selectOne(
            "SELECT fn_harga_ppn(?) AS ppn",
            [$subtotal]
        )->ppn;

        $total = $subtotal + $ppn;

        return compact('subtotal', 'ppn', 'total');
    }

    // FORM PENERIMAAN BARANG
    public function create(Request $request)
    {
        $pengadaan = DB::select("
            SELECT p.*, v.nama_vendor
            FROM pengadaan p
            JOIN vendor v
                ON p.vendor_idvendor = v.idvendor
            WHERE p.status = 'P'
            ORDER BY p.idpengadaan DESC
        ");

        $id = $request->query('idpengadaan');

        $detail = $id ? $this->getDetail($id) : [];

        $nilai = $this->hitungTotal($detail);

        return view('penerimaan.form', array_merge(
            compact('pengadaan', 'id', 'detail'),
            $nilai
        ));
    }

    // HALAMAN KONFIRMASI
    public function konfirmasi(Request $request)
    {
        $request->validate([
            'idpengadaan' => 'required|integer|min:1'
        ]);

        $id = $request->idpengadaan;

        $pengadaan = DB::selectOne("
            SELECT p.*, v.nama_vendor
            FROM pengadaan p
            JOIN vendor v
                ON p.vendor_idvendor = v.idvendor
            WHERE p.idpengadaan = ?
                AND p.status = 'P'
        ", [$id]);

        $detail = collect($this->getDetail($id))
            ->filter(fn($d) => $d->sisa > 0)
            ->values();

        if (!$pengadaan || $detail->isEmpty()) {
            return redirect('/penerimaan/tambah')
                ->withErrors([
                    'penerimaan' => 'Pengadaan tidak tersedia.'
                ]);
        }

        $nilai = $this->hitungTotal($detail);

        return view('penerimaan.konfirmasi', array_merge(
            compact('pengadaan', 'id', 'detail'),
            $nilai
        ));
    }

    // SIMPAN PENERIMAAN
    public function store(Request $request)
    {
        $request->validate([
            'idpengadaan' => 'required|integer|min:1'
        ]);

        $operator = DB::selectOne("
            SELECT u.iduser
            FROM `user` u
            JOIN role r ON u.idrole = r.idrole
            WHERE u.username = ?
                AND r.nama_role = ?
            LIMIT 1
        ", ['admin', 'Administrator']);

        if (!$operator) {
            return back()->withErrors([
                'penerimaan' => 'Akun admin tidak ditemukan.'
            ]);
        }

        $detail = DB::select("
            SELECT d.iddetail_pengadaan
            FROM detail_pengadaan d
            JOIN pengadaan p
                ON d.idpengadaan = p.idpengadaan
            WHERE d.idpengadaan = ?
                AND p.status = 'P'
                AND NOT EXISTS (
                    SELECT 1
                    FROM detail_penerimaan dp
                    WHERE dp.iddetail_pengadaan =
                        d.iddetail_pengadaan
                )
        ", [$request->idpengadaan]);

        if (empty($detail)) {
            return back()->withErrors([
                'penerimaan' => 'Tidak ada barang yang dapat diterima.'
            ]);
        }

        $detailJson = json_encode(
            array_map(
                fn($d) => (int) $d->iddetail_pengadaan,
                $detail
            ),
            JSON_THROW_ON_ERROR
        );

        DB::statement("
            CALL sp_buat_penerimaan(
                ?, ?, ?, @kode, @pesan, @id
            )
        ", [
            $operator->iduser,
            $request->idpengadaan,
            $detailJson
        ]);

        $hasil = DB::selectOne("
            SELECT
                @kode AS kode,
                @pesan AS pesan,
                @id AS id
        ", [], false);

        if (!$hasil || $hasil->kode != 1) {
            return back()->withErrors([
                'penerimaan' => $hasil->pesan
                    ?? 'Penerimaan gagal.'
            ]);
        }

        return redirect('/penerimaan')
            ->with('success', $hasil->pesan);
    }
}
