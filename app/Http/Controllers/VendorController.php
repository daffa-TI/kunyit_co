<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VendorController extends Controller
{
    // 1. MENAMPILKAN SELURUH VENDOR
    public function index(Request $request)
    {
        $cari = $request->input('cari');

        if ($cari) {
            $vendor = DB::select(
                "SELECT * FROM vw_vendor
                WHERE vendor LIKE ?
                ORDER BY id ASC",
                ["%{$cari}%"]
            );
        } else {
            $vendor = DB::select(
                "SELECT * FROM vw_vendor
                ORDER BY id ASC"
            );
        }

        return view('vendor.index', compact(
            'vendor', 'cari'
        ));
    }

    // 2. MENAMPILKAN FORM TAMBAH
    public function create()
    {
        return view('vendor.form', [
            'vendor' => null
        ]);
    }

    // 3. MENYIMPAN VENDOR
    public function store(Request $request)
    {
        $request->validate([
            'nama_vendor' => 'required|string|max:100',
            'badan_hukum' => 'required|in:Y,N',
            'status' => 'required|in:A,N'
        ]);

        DB::insert(
            "INSERT INTO vendor
            (nama_vendor, badan_hukum, status)
            VALUES (?, ?, ?)",
            [
                $request->nama_vendor,
                $request->badan_hukum,
                $request->status
            ]
        );

        return redirect('/vendor')
            ->with('success', 'Vendor berhasil ditambahkan.');
    }

    // 4. MENAMPILKAN FORM UBAH
    public function edit($id)
    {
        $vendor = DB::selectOne(
            "SELECT * FROM vendor WHERE idvendor = ?",
            [$id]
        );

        if (!$vendor) {
            abort(404);
        }

        return view('vendor.form', compact('vendor'));
    }

    // 5. MEMPERBARUI VENDOR
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_vendor' => 'required|string|max:100',
            'badan_hukum' => 'required|in:Y,N',
            'status' => 'required|in:A,N'
        ]);

        DB::update(
            "UPDATE vendor
            SET nama_vendor = ?, badan_hukum = ?,
                status = ?
            WHERE idvendor = ?",
            [
                $request->nama_vendor,
                $request->badan_hukum,
                $request->status,
                $id
            ]
        );

        return redirect('/vendor')
            ->with('success', 'Vendor berhasil diperbarui.');
    }

    // 6. MENONAKTIFKAN VENDOR
    public function destroy($id)
    {
        DB::update(
            "UPDATE vendor SET status = 'N'
            WHERE idvendor = ?",
            [$id]
        );

        return redirect('/vendor')
            ->with('success', 'Vendor berhasil dinonaktifkan.');
    }
}
