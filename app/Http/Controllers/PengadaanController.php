<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PengadaanController extends Controller
{
    // 1. MENAMPILKAN DAFTAR PENGADAAN
    public function index()
    {
        $pengadaan = DB::select(
            "SELECT
                p.*,
                u.username,
                v.nama_vendor
            FROM pengadaan p
            JOIN `user` u
                ON p.user_iduser = u.iduser
            JOIN vendor v
                ON p.vendor_idvendor = v.idvendor
            ORDER BY
                CASE WHEN p.status = 'P' THEN 0 ELSE 1 END,
                p.idpengadaan DESC"
        );

        $detail = DB::select(
            "SELECT
                d.idpengadaan,
                b.nama AS nama_barang,
                d.jumlah,
                s.nama_satuan
            FROM detail_pengadaan d
            JOIN barang b
                ON d.idbarang = b.idbarang
            JOIN satuan s
                ON b.idsatuan = s.idsatuan
            ORDER BY d.iddetail_pengadaan ASC"
        );

        $detailPerPengadaan = [];

        foreach ($detail as $d) {
            $detailPerPengadaan[$d->idpengadaan][] = $d;
        }

        return view('pengadaan.index', compact(
            'pengadaan',
            'detailPerPengadaan'
        ));
    }

    // 2. FORM TAMBAH PENGADAAN
    public function create()
    {
        $vendor = DB::select(
            "SELECT idvendor, nama_vendor
            FROM vendor
            WHERE status = 'A'
            ORDER BY idvendor ASC"
        );

        $barang = DB::select(
            "SELECT idbarang, nama, harga
            FROM barang
            WHERE status = 1
            ORDER BY idbarang ASC"
        );

        return view('pengadaan.form', compact(
            'vendor',
            'barang'
        ));
    }

// 3. SIMPAN MELALUI STORED PROCEDURE
public function store(Request $request)
{
    $request->validate([
        'idvendor' => 'required|integer|min:1',
        'idbarang' => 'required|integer|min:1',
        'harga_satuan' => 'required|integer|min:1|max:2147483647',
        'jumlah' => 'required|integer|min:1|max:2147483647'
    ]);

    // Validasi nilai transaksi
    $this->cekNilai(
        $request->harga_satuan,
        $request->jumlah
    );

    // Admin otomatis sementara karena belum ada login
    $operator = DB::selectOne(
        "SELECT u.iduser
        FROM `user` u
        JOIN role r ON u.idrole = r.idrole
        WHERE u.username = ?
        AND r.nama_role = ?
        LIMIT 1",
        ['admin', 'Administrator']
    );

    if (!$operator) {
        return back()
            ->withInput()
            ->withErrors([
                'pengadaan' => 'Akun admin tidak ditemukan.'
            ]);
    }

    // Mengubah detail barang menjadi JSON
    $detailJson = json_encode([[
        'idbarang' => (int) $request->idbarang,
        'harga_satuan' => (int) $request->harga_satuan,
        'jumlah' => (int) $request->jumlah
    ]], JSON_THROW_ON_ERROR);

    // Memanggil SP Pengadaan terbaru
    DB::statement(
        "CALL sp_buat_pengadaan(
            ?, ?, ?,
            @kode, @pesan, @id
        )",
        [
            $operator->iduser,
            $request->idvendor,
            $detailJson
        ]
    );

    // Mengambil hasil SP
    $hasil = DB::selectOne(
        "SELECT
            @kode AS kode,
            @pesan AS pesan,
            @id AS id",
        [],
        false
    );

    // Jika gagal
    if (!$hasil || $hasil->kode != 1) {
        return back()
            ->withInput()
            ->withErrors([
                'pengadaan' => $hasil->pesan ?? 'Pengadaan gagal dibuat.'
            ]);
    }

    // Jika berhasil
    return redirect('/pengadaan/detail/'.$hasil->id)
        ->with('success', $hasil->pesan);
}

    // 4. MENAMPILKAN DETAIL PENGADAAN
    public function show($id)
    {
        $pengadaan = DB::selectOne(
            "SELECT
                p.*,
                u.username,
                v.nama_vendor
            FROM pengadaan p
            JOIN `user` u
                ON p.user_iduser = u.iduser
            JOIN vendor v
                ON p.vendor_idvendor = v.idvendor
            WHERE p.idpengadaan = ?",
            [$id]
        );

        if (!$pengadaan) {
            abort(404);
        }

        $detail = DB::select(
            "SELECT
                d.*,
                b.nama AS nama_barang,
                s.nama_satuan
            FROM detail_pengadaan d
            JOIN barang b
                ON d.idbarang = b.idbarang
            JOIN satuan s
                ON b.idsatuan = s.idsatuan
            WHERE d.idpengadaan = ?
            ORDER BY d.iddetail_pengadaan ASC",
            [$id]
        );

        return view('pengadaan.detail', compact(
            'pengadaan',
            'detail'
        ));
    }

    // 5. PERSETUJUAN PENGADAAN
public function persetujuan(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:R'
    ]);

    DB::transaction(function () use ($id) {

        // Memastikan pengadaan masih menunggu
        $this->cekMenunggu($id, true);

        // Memastikan belum ada penerimaan barang
        $cek = DB::selectOne(
            "SELECT COUNT(*) AS jumlah
            FROM penerimaan
            WHERE idpengadaan = ?",
            [$id]
        );

        if ($cek->jumlah > 0) {
            throw ValidationException::withMessages([
                'pengadaan' => 'Pengadaan tidak dapat ditolak karena sudah memiliki transaksi penerimaan.'
            ]);
        }

        // Mengubah status menjadi ditolak
        DB::update(
            "UPDATE pengadaan
            SET status = 'R'
            WHERE idpengadaan = ?
            AND status = 'P'",
            [$id]
        );
    });

    $kode = 'P'.str_pad($id, 3, '0', STR_PAD_LEFT);

    return redirect('/pengadaan')
        ->with('success',
            'Pengadaan '.$kode.' berhasil ditolak.'
        );
}

    // 6. FORM TAMBAH DETAIL BARANG
    public function createDetail($id)
    {
        $pengadaan = $this->cekMenunggu($id);

        $barang = DB::select(
            "SELECT idbarang, nama, harga
            FROM barang
            WHERE status = 1
            ORDER BY idbarang ASC"
        );

        $detail = null;

        return view('pengadaan.form-detail', compact(
            'pengadaan',
            'barang',
            'detail'
        ));
    }


    // 7. SIMPAN DETAIL BARANG
    public function storeDetail(Request $request, $id)
    {
        $this->validasiDetail($request);

        DB::transaction(function () use ($request, $id) {

            $pengadaan = $this->cekMenunggu($id, true);

            $this->cekBarang($request->idbarang);

            $this->cekNilai(
                $request->harga_satuan,
                $request->jumlah,
                $pengadaan->subtotal_nilai
            );

// triger insert detail pengadaan

            DB::insert(
                "INSERT INTO detail_pengadaan
                (
                    harga_satuan,
                    jumlah,
                    sub_total,
                    idbarang,
                    idpengadaan
                )
                VALUES (?, ?, 0, ?, ?)",
                [
                    $request->harga_satuan,
                    $request->jumlah,
                    $request->idbarang,
                    $id
                ]
            );
        });

        return redirect('/pengadaan/detail/'.$id)
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    // 8. FORM UBAH DETAIL BARANG
    public function editDetail($id, $iddetail)
    {
        $pengadaan = $this->cekMenunggu($id);

        $detail = $this->ambilDetail($id, $iddetail);

        $barang = DB::select(
            "SELECT idbarang, nama, harga
            FROM barang
            WHERE status = 1 OR idbarang = ?
            ORDER BY idbarang ASC",
            [$detail->idbarang]
        );

        return view('pengadaan.form-detail', compact(
            'pengadaan',
            'barang',
            'detail'
        ));
    }

    // 9. UPDATE DETAIL BARANG
    public function updateDetail(Request $request, $id, $iddetail)
    {
        $this->validasiDetail($request);

        DB::transaction(function () use ($request, $id, $iddetail) {

            $pengadaan = $this->cekMenunggu($id, true);

            $detail = $this->ambilDetail($id, $iddetail);

            $this->cekBarang(
                $request->idbarang,
                $detail->idbarang
            );

            $subtotalLain =
                $pengadaan->subtotal_nilai - $detail->sub_total;

            $this->cekNilai(
                $request->harga_satuan,
                $request->jumlah,
                $subtotalLain
            );

// triger buat update//

            DB::update(
                "UPDATE detail_pengadaan
                SET
                    idbarang = ?,
                    harga_satuan = ?,
                    jumlah = ?
                WHERE iddetail_pengadaan = ?
                AND idpengadaan = ?",
                [
                    $request->idbarang,
                    $request->harga_satuan,
                    $request->jumlah,
                    $iddetail,
                    $id
                ]
            );
        });

        return redirect('/pengadaan/detail/'.$id)
            ->with('success', 'Detail barang berhasil diperbarui.');
    }


    // 10. HAPUS DETAIL BARANG
    public function destroyDetail($id, $iddetail)
    {
        DB::transaction(function () use ($id, $iddetail) {

            $this->cekMenunggu($id, true);

            $this->ambilDetail($id, $iddetail);

            $cek = DB::selectOne(
                "SELECT COUNT(*) AS jumlah
                FROM detail_pengadaan
                WHERE idpengadaan = ?",
                [$id]
            );

            if ($cek->jumlah <= 1) {
                throw ValidationException::withMessages([
                    'pengadaan' => 'Pengadaan harus memiliki minimal satu barang.'
                ]);
            }

// triger buat delete//

            DB::delete(
                "DELETE FROM detail_pengadaan
                WHERE iddetail_pengadaan = ?
                AND idpengadaan = ?",
                [
                    $iddetail,
                    $id
                ]
            );
        });

        return redirect('/pengadaan/detail/'.$id)
            ->with('success', 'Detail barang berhasil dihapus.');
    }


    //  VALIDASI INPUT DETAIL
    private function validasiDetail(Request $request)
    {
        $request->validate([
            'idbarang' => 'required|integer|min:1',
            'harga_satuan' => 'required|integer|min:1|max:2147483647',
            'jumlah' => 'required|integer|min:1|max:2147483647'
        ]);
    }


    //  CEK STATUS PENGADAAN
    private function cekMenunggu($id, $lock = false)
    {
        $sql = "SELECT *
                FROM pengadaan
                WHERE idpengadaan = ?";

        if ($lock) {
            $sql .= " FOR UPDATE";
        }

        $pengadaan = DB::selectOne($sql, [$id]);

        if (!$pengadaan) {
            abort(404);
        }

        if ($pengadaan->status != 'P') {
            throw ValidationException::withMessages([
                'pengadaan' => 'Pengadaan sudah dikonfirmasi dan tidak dapat diubah.'
            ]);
        }

        return $pengadaan;
    }

    //  CEK BARANG
    private function cekBarang($idbarang, $barangLama = null)
    {
        $barang = DB::selectOne(
            "SELECT *
            FROM barang
            WHERE idbarang = ?
            AND (status = 1 OR idbarang = ?)",
            [$idbarang, $barangLama]
        );

        if (!$barang) {
            throw ValidationException::withMessages([
                'idbarang' => 'Barang tidak ditemukan atau sudah nonaktif.'
            ]);
        }

        return $barang;
    }


    //  AMBIL DETAIL BARANG
    private function ambilDetail($id, $iddetail)
    {
        $detail = DB::selectOne(
            "SELECT *
            FROM detail_pengadaan
            WHERE iddetail_pengadaan = ?
            AND idpengadaan = ?",
            [$iddetail, $id]
        );

        if (!$detail) {
            abort(404);
        }

        return $detail;
    }


    //  CEK BATAS NILAI INT MYSQL
    private function cekNilai($harga, $jumlah, $subtotalLain = 0)
    {
        $subtotal = ($harga * $jumlah) + $subtotalLain;

        if ($subtotal > 2147483647) {
            throw ValidationException::withMessages([
                'harga_satuan' => 'Subtotal melebihi batas nilai database.'
            ]);
        }

// mengghitung ppn di detail pengadaan //
        $hasil = DB::selectOne(
            "SELECT fn_harga_ppn(?) AS ppn",
            [$subtotal]
        );

        if (($subtotal + $hasil->ppn) > 2147483647) {
            throw ValidationException::withMessages([
                'harga_satuan' => 'Total pengadaan melebihi batas nilai database.'
            ]);
        }
    }
}
