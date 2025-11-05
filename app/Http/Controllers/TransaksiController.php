<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Barang;
use App\Models\Karyawan;

class TransaksiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $transaksis = Transaksi::with(['barang', 'karyawan'])->get();
        return view('transaksi.index', compact('transaksis'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $barangs = Barang::all();
        $karyawans = Karyawan::all();
        return view('transaksi.create', compact('barangs', 'karyawans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required',
            'karyawan_id' => 'required',
            'jenis_transaksi' => 'required|in:Peminjaman,Pengembalian',
            'jumlah' => 'required|integer|min:1',
            'tanggal' => 'required|date',
        ], [
            'barang_id.required' => 'Silakan pilih barang.',
            'karyawan_id.required' => 'Silakan pilih karyawan.',
            'jenis_transaksi.required' => 'Jenis transaksi harus diisi.',
            'jumlah.required' => 'Jumlah tidak boleh kosong.',
            'jumlah.integer' => 'Jumlah harus berupa angka.',
            'jumlah.min' => 'Jumlah minimal 1.',
            'tanggal.required' => 'Tanggal wajib diisi.',
            'tanggal.date' => 'Format tanggal tidak valid.',
        ]);

        $barang = Barang::find($request->barang_id);

        if (!$barang) {
            return back()->with('error', 'Barang tidak ditemukan.')->withInput();
        }

        if ($request->jenis_transaksi == 'Peminjaman' && $request->jumlah > $barang->jumlah) {
            return back()->with('error', 'Jumlah barang tidak mencukupi stok yang tersedia (stok: ' . $barang->jumlah . ').')->withInput();
        }

        $transaksi = Transaksi::create($request->all());

        if ($request->jenis_transaksi == 'Peminjaman') {
            $barang->jumlah -= $request->jumlah;
        } elseif ($request->jenis_transaksi == 'Pengembalian') {
            $barang->jumlah += $request->jumlah;
        }

        $barang->save();

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaksi $transaksi)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Transaksi $transaksi)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaksi $transaksi)
    {
        $transaksi->delete();
        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil dihapus.');
    }
}
