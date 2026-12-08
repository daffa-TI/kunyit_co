<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\QueryException;

class UserController extends Controller
{
    // 1. MENAMPILKAN SELURUH USER
    public function index()
    {
        $user = DB::select(
            "SELECT * FROM vw_user ORDER BY id ASC"
        );

        return view('user.index', compact('user'));
    }

    // 2. MENAMPILKAN FORM TAMBAH
    public function create()
    {
        $role = DB::select(
            "SELECT * FROM role ORDER BY idrole ASC"
        );

        return view('user.form', [
            'user' => null,
            'role' => $role
        ]);
    }

    // 3. MENYIMPAN USER
    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:45',
            'password' => 'required|string|min:6|max:72',
            'idrole' => 'required|integer'
        ]);

        $cek = DB::selectOne(
            "SELECT * FROM `user` WHERE username = ?",
            [$request->username]
        );

        if ($cek) {
            return back()->withInput()
                ->withErrors([
                    'username' => 'Username sudah digunakan.'
                ]);
        }

        $role = DB::selectOne(
            "SELECT * FROM role WHERE idrole = ?",
            [$request->idrole]
        );

        if (!$role) {
            return back()->withInput()
                ->withErrors(['idrole' => 'Role tidak valid.']);
        }

        DB::insert(
            "INSERT INTO `user`
            (username, password, idrole)
            VALUES (?, ?, ?)",
            [
                $request->username,
                Hash::make($request->password),
                $request->idrole
            ]
        );

        return redirect('/user')
            ->with('success', 'User berhasil ditambahkan.');
    }

    // 4. MENAMPILKAN FORM UBAH
    public function edit($id)
    {
        $user = DB::selectOne(
            "SELECT iduser, username, idrole
            FROM `user` WHERE iduser = ?",
            [$id]
        );

        if (!$user) {
            abort(404);
        }

        $role = DB::select(
            "SELECT * FROM role ORDER BY idrole ASC"
        );

        return view('user.form', compact(
            'user', 'role'
        ));
    }

    // 5. MEMPERBARUI USER
    public function update(Request $request, $id)
    {
        $request->validate([
            'username' => 'required|string|max:45',
            'password' => 'nullable|string|min:6|max:72',
            'idrole' => 'required|integer'
        ]);

        $cek = DB::selectOne(
            "SELECT * FROM `user`
            WHERE username = ? AND iduser != ?",
            [$request->username, $id]
        );

        if ($cek) {
            return back()->withInput()
                ->withErrors([
                    'username' => 'Username sudah digunakan.'
                ]);
        }

        $role = DB::selectOne(
            "SELECT * FROM role WHERE idrole = ?",
            [$request->idrole]
        );

        if (!$role) {
            return back()->withInput()
                ->withErrors(['idrole' => 'Role tidak valid.']);
        }

        if ($request->filled('password')) {
            DB::update(
                "UPDATE `user`
                SET username = ?, password = ?, idrole = ?
                WHERE iduser = ?",
                [
                    $request->username,
                    Hash::make($request->password),
                    $request->idrole,
                    $id
                ]
            );
        } else {
            DB::update(
                "UPDATE `user`
                SET username = ?, idrole = ?
                WHERE iduser = ?",
                [
                    $request->username,
                    $request->idrole,
                    $id
                ]
            );
        }

        return redirect('/user')
            ->with('success', 'User berhasil diperbarui.');
    }

    // 6. MENGHAPUS USER
    public function destroy($id)
    {
        try {
            DB::delete(
                "DELETE FROM `user` WHERE iduser = ?",
                [$id]
            );

            return redirect('/user')
                ->with('success', 'User berhasil dihapus.');

        } catch (QueryException $e) {
            if (($e->errorInfo[1] ?? null) == 1451) {
                return redirect('/user')
                    ->with('error',
                        'User tidak dapat dihapus karena masih digunakan.'
                    );
            }

            throw $e;
        }
    }
}
