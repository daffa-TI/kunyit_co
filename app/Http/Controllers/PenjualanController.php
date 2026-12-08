<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenjualanController extends Controller
{
    // riwayat
    public function index()
    {
        $penjualan = DB::table('penjualan as p')
            ->join('user as u', 'p.user_iduser', '=', 'u.iduser')
            ->select('p.*', 'u.username')
            ->orderByDesc('p.idpenjualan')
            ->get();

        return view('penjualan.index', compact('penjualan'));
    }

    // tempat kasir
    public function create()
    {
    $barang = DB::table('barang')
        ->select(
            'idbarang',
            'nama as nama_barang',
            'stok',
            DB::raw('fn_harga_jual(idbarang) AS harga_jual')
        )
        ->where('status', 1)
        ->where('stok', '>', 0)
        ->orderBy('nama')
        ->get();

    return view('penjualan.form', compact('barang'));
}

    // simpan transaksi penjualan
    public function store(Request $request)
    {
        $request->validate([
            'idbarang' => 'required|array|min:1',
            'idbarang.*' => 'required|integer|distinct|exists:barang,idbarang',
            'jumlah' => 'required|array|min:1',
            'jumlah.*' => 'required|integer|min:1',
            'pembayaran' => 'required|numeric|min:0|max:99999999999999.99'
        ]);

        if (array_keys($request->idbarang) !== array_keys($request->jumlah)) {
            return back()
                ->withErrors([
                    'penjualan' => 'Detail barang tidak valid.'
                ])
                ->withInput();
        }

        $detail = [];

        foreach ($request->idbarang as $i => $idbarang) {
            $detail[] = [
                'idbarang' => (int) $idbarang,
                'jumlah' => (int) $request->jumlah[$i]
            ];
        }

        // admin user
        $user = DB::table('user')
            ->where('username', 'admin')
            ->value('iduser');

        if (!$user) {
            return back()
                ->withErrors([
                    'penjualan' => 'User admin tidak ditemukan.'
                ])
                ->withInput();
        }

        // panggil sp
        DB::statement(
            'CALL sp_buat_penjualan(?, ?, ?, @kode, @pesan, @id)',
            [
                $user,
                json_encode($detail),
                $request->pembayaran
            ]
        );

        // hasil transaksi
        $hasil = DB::selectOne(
            'SELECT @kode AS kode, @pesan AS pesan, @id AS id',
            [],
            false
        );

        // transaksi gagal
        if ((int) $hasil->kode !== 1) {
            return back()
                ->withErrors([
                    'penjualan' => $hasil->pesan
                ])
                ->withInput();
        }

        // kalo berhasikl akan tapil nota
        return redirect('/penjualan/nota/' . $hasil->id)
            ->with('success', $hasil->pesan);
    }

    // nota penjualan
    public function nota($id)
    {
    $penjualan = DB::table('penjualan as p')
        ->join('user as u', 'p.user_iduser', '=', 'u.iduser')
        ->select('p.*', 'u.username')
        ->where('p.idpenjualan', $id)
        ->where('p.status', 'S')
        ->first();

    abort_if(!$penjualan, 404);

    $detail = DB::table('detail_penjualan as d')
        ->join('barang as b', 'd.idbarang', '=', 'b.idbarang')
        ->select('d.*', 'b.nama as nama_barang')
        ->where('d.idpenjualan', $id)
        ->get();

    return view('penjualan.nota', compact('penjualan', 'detail'));
    }
}
