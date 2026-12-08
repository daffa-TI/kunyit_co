<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;

class RoleController extends Controller
{
    // 1. MENAMPILKAN SELURUH ROLE
    public function index(Request $request)
    {
        $cari = $request->input('cari');

        if ($cari !== null && $cari !== '') {
            $role = DB::select(
                "SELECT *,
                fn_jumlah_user_role(jabatan) AS jumlah_user
                FROM vw_role
                WHERE jabatan LIKE ?
                ORDER BY id ASC",
                ["%{$cari}%"]
            );
        } else {
            $role = DB::select(
                "SELECT *,
                fn_jumlah_user_role(jabatan) AS jumlah_user
                FROM vw_role
                ORDER BY id ASC"
            );
        }

        return view('role.index', compact('role', 'cari'));
    }

    // 2. MENAMPILKAN FORM TAMBAH ROLE
    public function create()
    {
        return view('role.form', [
            'role' => null
        ]);
    }

    // 3. MENYIMPAN ROLE BARU
    public function store(Request $request)
    {
        $request->validate([
            'nama_role' => 'required|string|max:100'
        ]);

        $cek = DB::selectOne(
            "SELECT * FROM role WHERE nama_role = ?",
            [$request->nama_role]
        );

        if ($cek) {
            return back()->withInput()->withErrors([
                'nama_role' => 'Nama role sudah tersedia.'
            ]);
        }

        DB::insert(
            "INSERT INTO role (nama_role) VALUES (?)",
            [$request->nama_role]
        );

        return redirect('/role')
            ->with('success', 'Role berhasil ditambahkan.');
    }

    // 4. MENAMPILKAN FORM UBAH ROLE
    public function edit($id)
    {
        $role = DB::selectOne(
            "SELECT * FROM role WHERE idrole = ?",
            [$id]
        );

        if (!$role) {
            abort(404);
        }

        return view('role.form', compact('role'));
    }

    // 5. MEMPERBARUI ROLE
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_role' => 'required|string|max:100'
        ]);

        $role = DB::selectOne(
            "SELECT * FROM role WHERE idrole = ?",
            [$id]
        );

        if (!$role) {
            abort(404);
        }

        // Melindungi nama role yang digunakan oleh SP
        if (
            in_array($role->nama_role, [
                'Administrator', 'Petugas Gudang'
            ]) &&
            $request->nama_role !== $role->nama_role
        ) {
            return back()->withInput()->withErrors([
                'nama_role' => 'Role ini digunakan dalam validasi pengadaan dan tidak boleh diubah.'
            ]);
        }

        $cek = DB::selectOne(
            "SELECT * FROM role
            WHERE nama_role = ?
            AND idrole != ?",
            [$request->nama_role, $id]
        );

        if ($cek) {
            return back()->withInput()->withErrors([
                'nama_role' => 'Nama role sudah tersedia.'
            ]);
        }

        DB::update(
            "UPDATE role
            SET nama_role = ?
            WHERE idrole = ?",
            [$request->nama_role, $id]
        );

        return redirect('/role')
            ->with('success', 'Role berhasil diperbarui.');
    }

    // 6. MENGHAPUS ROLE
    public function destroy($id)
    {
        $role = DB::selectOne(
            "SELECT * FROM role WHERE idrole = ?",
            [$id]
        );

        if (!$role) {
            abort(404);
        }

        if (in_array($role->nama_role, [
            'Administrator', 'Petugas Gudang'
        ])) {
            return redirect('/role')->with(
                'error',
                'Role ini diperlukan untuk pengadaan.'
            );
        }

        $cek = DB::selectOne(
            "SELECT iduser FROM `user`
            WHERE idrole = ? LIMIT 1",
            [$id]
        );

        if ($cek) {
            return redirect('/role')->with(
                'error',
                'Role tidak dapat dihapus karena masih digunakan oleh user.'
            );
        }

        try {
            DB::delete(
                "DELETE FROM role WHERE idrole = ?",
                [$id]
            );
        } catch (QueryException $e) {
            if (($e->errorInfo[1] ?? null) == 1451) {
                return redirect('/role')->with(
                    'error',
                    'Role masih digunakan oleh data lain.'
                );
            }

            throw $e;
        }

        return redirect('/role')
            ->with('success', 'Role berhasil dihapus.');
    }
}
