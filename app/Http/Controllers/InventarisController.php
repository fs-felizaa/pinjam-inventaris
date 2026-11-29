<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Peminjaman;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class InventarisController extends Controller
{
    public function index(): View
    {
        $alats = Alat::orderByDesc('id')->get();
        $peminjamans = Peminjaman::with('alat')->orderByDesc('id')->get();

        $totalJenisAlat = $alats->count();
        $totalStokTersedia = $alats->sum('stok_tersedia');
        $sedangDipinjam = Peminjaman::where('status', 'Dipinjam')->sum('jumlah_pinjam');

        return view('inventaris.index', compact(
            'alats',
            'peminjamans',
            'totalJenisAlat',
            'totalStokTersedia',
            'sedangDipinjam'
        ));
    }

    public function storeAlat(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_alat'  => 'required|string|max:30|unique:alats,kode_alat',
            'nama_alat'  => 'required|string|max:120',
            'konteks'    => 'required|string|max:50',
            'lokasi'     => 'required|string|max:100',
            'stok_total' => 'required|integer|min:1',
            'kondisi'    => 'required|string|max:40',
        ]);

        Alat::create([
            'kode_alat'     => $validated['kode_alat'],
            'nama_alat'     => $validated['nama_alat'],
            'konteks'       => $validated['konteks'],
            'lokasi'        => $validated['lokasi'],
            'stok_total'    => $validated['stok_total'],
            'stok_tersedia' => $validated['stok_total'],
            'kondisi'       => $validated['kondisi'],
        ]);

        return back()->with('success', 'Data alat inventaris berhasil ditambahkan.');
    }

    public function storePeminjaman(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'alat_id'                 => 'required|exists:alats,id',
            'nama_peminjam'           => 'required|string|max:120',
            'unit_atau_rt'            => 'required|string|max:100',
            'jumlah_pinjam'           => 'required|integer|min:1',
            'tanggal_pinjam'          => 'required|date',
            'tanggal_kembali_rencana' => 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        DB::transaction(function () use ($validated) {
            $alat = Alat::lockForUpdate()->findOrFail($validated['alat_id']);

            if ($alat->stok_tersedia < $validated['jumlah_pinjam']) {
                throw new \RuntimeException('Stok tersedia tidak mencukupi untuk jumlah yang dipinjam.');
            }

            $alat->decrement('stok_tersedia', $validated['jumlah_pinjam']);

            Peminjaman::create([
                'alat_id'                 => $alat->id,
                'nama_peminjam'           => $validated['nama_peminjam'],
                'unit_atau_rt'            => $validated['unit_atau_rt'],
                'jumlah_pinjam'           => $validated['jumlah_pinjam'],
                'tanggal_pinjam'          => $validated['tanggal_pinjam'],
                'tanggal_kembali_rencana' => $validated['tanggal_kembali_rencana'],
                'status'                  => 'Dipinjam',
            ]);
        });

        return back()->with('success', 'Peminjaman alat berhasil dicatat dan stok diperbarui.');
    }

    public function kembalikan(Peminjaman $peminjaman): RedirectResponse
    {
        if ($peminjaman->status === 'Dikembalikan') {
            return back()->with('error', 'Transaksi ini sudah ditandai dikembalikan.');
        }

        DB::transaction(function () use ($peminjaman) {
            $peminjaman->update([
                'status'               => 'Dikembalikan',
                'tanggal_dikembalikan' => now()->toDateString(),
            ]);

            $alat = Alat::lockForUpdate()->findOrFail($peminjaman->alat_id);
            $alat->increment('stok_tersedia', $peminjaman->jumlah_pinjam);
        });

        return back()->with('success', 'Alat berhasil dikembalikan dan stok tersedia bertambah.');
    }
}