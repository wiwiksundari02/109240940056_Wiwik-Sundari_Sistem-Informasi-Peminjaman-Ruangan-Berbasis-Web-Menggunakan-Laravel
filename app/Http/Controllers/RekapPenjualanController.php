<?php

namespace App\Http\Controllers;

use App\Models\Pengunjung;
use App\Models\Penjualan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RekapPenjualanController extends Controller
{
    // Menampilkan halaman rekap keseluruhan untuk semua admin
    public function index(Request $request)
    {
        $query = Pengunjung::query()
            ->with('pendaftar')
            ->withCount('penjualan')
            ->withSum('penjualan', 'total_harga');

        // Filter opsional berdasarkan pencarian nama pengunjung
        if ($request->filled('cari')) {
            $query->where('nama', 'like', '%' . $request->cari . '%');
        }

        // Filter opsional berdasarkan admin yang mendaftarkan
        if ($request->filled('admin_id')) {
            $query->where('created_by', $request->admin_id);
        }

        // Urutkan berdasarkan pengunjung terbaru agar yang baru didaftarkan langsung terlihat
        $rekap = $query->latest('id')->get();

        // Hitung total keseluruhan dari semua pengunjung yang tampil
        $grandTotal = $rekap->sum('penjualan_sum_total_harga');

        return view('admin.rekap.index', compact('rekap', 'grandTotal'));
    }

    // Form pendaftaran pengunjung oleh admin
    public function createPengunjung()
    {
        return view('admin.pengunjung.create');
    }

    // Simpan data pengunjung baru yang didaftarkan admin
    public function storePengunjung(Request $request)
    {
        $validated = $request->validate([
            'nama'   => ['required', 'string', 'max:150'],
            'no_hp'  => ['nullable', 'string', 'max:30'],
            'alamat' => ['nullable', 'string', 'max:255'],
        ]);

        Pengunjung::create([
            'nama'       => $validated['nama'],
            'no_hp'      => $validated['no_hp'] ?? null,
            'alamat'     => $validated['alamat'] ?? null,
            'created_by' => Auth::id(), // Dicatat untuk audit, tidak membatasi akses rekap
        ]);

        return redirect()
            ->route('admin.rekap.index')
            ->with('success', 'Pengunjung berhasil didaftarkan dan sudah masuk ke rekap.');
    }

    // Simpan transaksi penjualan untuk pengunjung tertentu
    public function storePenjualan(Request $request)
    {
        $validated = $request->validate([
            'pengunjung_id'     => ['required', 'exists:pengunjung,id'],
            'total_harga'       => ['required', 'numeric', 'min:0'],
            'tanggal_transaksi' => ['required', 'date'],
        ]);

        Penjualan::create([
            'pengunjung_id'     => $validated['pengunjung_id'],
            'input_by'          => Auth::id(),
            'total_harga'       => $validated['total_harga'],
            'tanggal_transaksi' => $validated['tanggal_transaksi'],
        ]);

        return redirect()
            ->route('admin.rekap.index')
            ->with('success', 'Transaksi penjualan berhasil dicatat.');
    }
}