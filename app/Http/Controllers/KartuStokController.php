<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KartuStokController extends Controller
{
    public function index(Request $request)
    {
        $barang = DB::table('barang')
            ->select('idbarang', 'nama')
            ->orderBy('nama')
            ->get();

        $query = DB::table('kartu_stok as k')
            ->join('barang as b', 'k.idbarang', '=', 'b.idbarang')
            ->select('k.*', 'b.nama as nama_barang');

        if ($request->filled('idbarang')) {
            $query->where('k.idbarang', $request->idbarang);
        }

        $kartuStok = $query
            ->orderByDesc('k.idkartu_stok')
            ->get();

        return view('kartu_stok.index', compact(
            'kartuStok',
            'barang'
        ));
    }
}
