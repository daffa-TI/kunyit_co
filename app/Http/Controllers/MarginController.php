<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MarginController extends Controller
{
    // data margin di depan
    public function index()
{
    $margin = DB::select(
        "SELECT * FROM vw_margin_penjualan
        ORDER BY kode_margin ASC"
    );
    return view('margin.index', compact('margin'));
}


    // nampilin form tambah
    public function create()
    {
        $user = DB::select(
            "SELECT iduser, username
            FROM `user`
            ORDER BY iduser ASC"
        );

        return view('margin.form', [
            'margin' => null,
            'user' => $user
        ]);
    }

    // save margin
    public function store(Request $request)
    {
        $request->validate([
            'persen' => 'required|numeric|min:0',
            'status' => 'required|in:0,1',
            'iduser' => 'required|integer'
        ]);

        $cek = DB::selectOne(
            "SELECT iduser FROM `user`
            WHERE iduser = ?",
            [$request->iduser]
        );

        if (!$cek) {
            return back()->withInput()->withErrors([
                'iduser' => 'User tidak valid.'
            ]);
        }

// menyimpan persentase margin

        DB::insert(
            "INSERT INTO margin_penjualan
            (persen, status, iduser)
            VALUES (?, ?, ?)",
            [
                $request->persen,
                $request->status,
                $request->iduser
            ]
        );

        return redirect('/margin')
            ->with('success',
                'Margin penjualan berhasil ditambahkan.');
    }

    // tabel ubah di web
    public function edit($id)
    {
        $margin = DB::selectOne(
            "SELECT * FROM margin_penjualan
            WHERE idmargin_penjualan = ?",
            [$id]
        );

        if (!$margin) {
            abort(404);
        }

        $user = DB::select(
            "SELECT iduser, username
            FROM `user`
            ORDER BY iduser ASC"
        );

        return view('margin.form', compact(
            'margin', 'user'
        ));
    }

    // update/ubah margin
    public function update(Request $request, $id)
    {
        $request->validate([
            'persen' => 'required|numeric|min:0',
            'status' => 'required|in:0,1',
            'iduser' => 'required|integer'
        ]);

        $cek = DB::selectOne(
            "SELECT iduser FROM `user`
            WHERE iduser = ?",
            [$request->iduser]
        );

        if (!$cek) {
            return back()->withInput()->withErrors([
                'iduser' => 'User tidak valid.'
            ]);
        }

        DB::update(
            "UPDATE margin_penjualan
            SET persen = ?,
                status = ?,
                iduser = ?
            WHERE idmargin_penjualan = ?",
            [
                $request->persen,
                $request->status,
                $request->iduser,
                $id
            ]
        );

        return redirect('/margin')
            ->with('success',
                'Margin penjualan berhasil diperbarui.');
    }

    // matiin margin
    public function destroy($id)
    {
        DB::update(
            "UPDATE margin_penjualan
            SET status = 0
            WHERE idmargin_penjualan = ?",
            [$id]
        );

        return redirect('/margin')
            ->with('success',
                'Margin penjualan berhasil dinonaktifkan.');
    }
}
