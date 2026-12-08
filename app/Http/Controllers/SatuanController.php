<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SatuanController extends Controller
{
    // 1. MENAMPILKAN SELURUH SATUAN
    public function index(Request $request)
    {
        $cari = $request->input('cari');

        if ($cari) {
            $satuan = DB::select(
                "SELECT * FROM vw_satuan
                WHERE satuan LIKE ?
                ORDER BY id ASC",
                ["%{$cari}%"]
            );
        } else {
            $satuan = DB::select(
                "SELECT * FROM vw_satuan
                ORDER BY id ASC"
            );
        }

        return view('satuan.index', compact(
            'satuan', 'cari'
        ));
    }

    // 2. MENAMPILKAN FORM TAMBAH
    public function create()
    {
        return view('satuan.form', [
            'satuan' => null
        ]);
    }

    // 3. MENYIMPAN SATUAN
    public function store(Request $request)
    {
        $request->validate([
            'nama_satuan' => 'required|string|max:45',
            'status' => 'required|in:0,1'
        ]);

        DB::insert(
            "INSERT INTO satuan (nama_satuan, status)
            VALUES (?, ?)",
            [
                $request->nama_satuan,
                $request->status
            ]
        );

        return redirect('/satuan')
            ->with('success', 'Satuan berhasil ditambahkan.');
    }

    // 4. MENAMPILKAN FORM UBAH
    public function edit($id)
    {
        $satuan = DB::selectOne(
            "SELECT * FROM satuan WHERE idsatuan = ?",
            [$id]
        );

        if (!$satuan) {
            abort(404);
        }

        return view('satuan.form', compact('satuan'));
    }

    // 5. MEMPERBARUI SATUAN
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_satuan' => 'required|string|max:45',
            'status' => 'required|in:0,1'
        ]);

        DB::update(
            "UPDATE satuan
            SET nama_satuan = ?, status = ?
            WHERE idsatuan = ?",
            [
                $request->nama_satuan,
                $request->status,
                $id
            ]
        );

        return redirect('/satuan')
            ->with('success', 'Satuan berhasil diperbarui.');
    }

    // 6. MENONAKTIFKAN SATUAN
    public function destroy($id)
    {
        DB::update(
            "UPDATE satuan SET status = 0
            WHERE idsatuan = ?",
            [$id]
        );

        return redirect('/satuan')
            ->with('success', 'Satuan berhasil dinonaktifkan.');
    }
}
