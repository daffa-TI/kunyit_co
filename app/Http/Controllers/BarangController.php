<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangController extends Controller
{
    // nampilin semua barang
    public function index(Request $request)
    {
        $cari = $request->input('cari');

// Proses menghitung harga jual secara otomatis

        if ($cari) {
            $barang = DB::select(
                "SELECT *, fn_harga_jual(id) AS harga_jual
                FROM vw_barang
                WHERE barang LIKE ?
                ORDER BY id ASC",
                ["%{$cari}%"]
            );
        } else {
            $barang = DB::select(
                "SELECT *, fn_harga_jual(id) AS harga_jual
                FROM vw_barang
                ORDER BY id ASC"
            );
        }

        $satuan = DB::select(
            "SELECT * FROM satuan
            WHERE status = 1
            ORDER BY idsatuan ASC"
        );

        return view('barang.index', compact(
            'barang', 'satuan', 'cari'
        ));
    }

    // 2. MENAMPILKAN FORM TAMBAH
    public function create()
    {
        $satuan = DB::select(
            "SELECT * FROM satuan
            WHERE status = 1
            ORDER BY idsatuan ASC"
        );

        return view('barang.form', [
            'satuan' => $satuan,
            'barang' => null
        ]);
    }

    // 3. MENYIMPAN BARANG
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:45',
            'jenis' => 'required|in:M,P',
            'idsatuan' => 'required|integer',
            'harga' => 'required|integer|min:1',
            'status' => 'required|in:0,1'
        ]);

        $satuan = DB::selectOne(
            "SELECT * FROM satuan
            WHERE idsatuan = ? AND status = 1",
            [$request->idsatuan]
        );

        if (!$satuan) {
            return back()->withInput()
                ->withErrors(['idsatuan' => 'Satuan tidak valid.']);
        }

        DB::insert(
            "INSERT INTO barang
            (nama, jenis, idsatuan, harga, status)
            VALUES (?, ?, ?, ?, ?)",
            [
                $request->nama,
                $request->jenis,
                $request->idsatuan,
                $request->harga,
                $request->status
            ]
        );

        return redirect('/barang')
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    // 4. MENAMPILKAN FORM UBAH
    public function edit($id)
    {
        $barang = DB::selectOne(
            "SELECT * FROM barang WHERE idbarang = ?",
            [$id]
        );

        if (!$barang) {
            abort(404);
        }

        $satuan = DB::select(
            "SELECT * FROM satuan
            WHERE status = 1 OR idsatuan = ?
            ORDER BY idsatuan ASC",
            [$barang->idsatuan]
        );

        return view('barang.form', compact(
            'barang', 'satuan'
        ));
    }

    // 5. MEMPERBARUI BARANG
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:45',
            'jenis' => 'required|in:M,P',
            'idsatuan' => 'required|integer',
            'harga' => 'required|integer|min:1',
            'status' => 'required|in:0,1'
        ]);

        $satuan = DB::selectOne(
            "SELECT * FROM satuan WHERE idsatuan = ?",
            [$request->idsatuan]
        );

        if (!$satuan) {
            return back()->withInput()
                ->withErrors(['idsatuan' => 'Satuan tidak valid.']);
        }

        DB::update(
            "UPDATE barang
            SET nama = ?, jenis = ?, idsatuan = ?,
                harga = ?, status = ?
            WHERE idbarang = ?",
            [
                $request->nama,
                $request->jenis,
                $request->idsatuan,
                $request->harga,
                $request->status,
                $id
            ]
        );

        return redirect('/barang')
            ->with('success', 'Data barang berhasil diperbarui.');
    }

    // 6. MENONAKTIFKAN BARANG
    public function destroy($id)
    {
        DB::update(
            "UPDATE barang SET status = 0
            WHERE idbarang = ?",
            [$id]
        );

        return redirect('/barang')
            ->with('success', 'Barang berhasil dinonaktifkan.');
    }
}
