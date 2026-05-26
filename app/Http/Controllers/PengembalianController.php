<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Buku;
use App\Models\User;
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    // Tampil daftar pengembalian
    public function index()
    {
        $peminjaman = Peminjaman::with(['user', 'buku'])
            ->whereIn('status', ['dipinjam', 'terlambat', 'dikembalikan'])
            ->latest()
            ->get();

        $stats = [
            'aktif' => Peminjaman::where('status', 'dipinjam')->count(),
            'terlambat' => Peminjaman::where('status', 'terlambat')->count(),
            'dikembalikan' => Peminjaman::where('status', 'dikembalikan')->count(),
            'diblokir' => Peminjaman::where('blocked', true)->count(),
        ];

        return view('petugas.pengembalian', compact('peminjaman', 'stats'));
    }

    // Proses pengembalian
    public function proses(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        
        $request->validate([
            'kondisi' => 'required|in:baik,rusak,hilang',
            'catatan' => 'nullable',
        ]);

        // Hitung keterlambatan
        $tglKembali = new \DateTime($peminjaman->tgl_kembali_jadwal);
        $today = new \DateTime(now()->toDateString());
        $hari = max(0, $today->diff($tglKembali)->format('%r%a'));
        $hari = abs($hari);
        if ($today <= $tglKembali) $hari = 0;

        // Cek blokir (> 3 hari atau rusak/hilang)
        $shouldBlock = false;
        $reasonParts = [];

        if ($hari > 3) {
            $shouldBlock = true;
            $reasonParts[] = "Terlambat {$hari} hari";
        }

        if ($request->kondisi === 'rusak') {
            $shouldBlock = true;
            $reasonParts[] = 'Buku rusak';
        }

        if ($request->kondisi === 'hilang') {
            $shouldBlock = true;
            $reasonParts[] = 'Buku hilang';
        }

        // Update peminjaman
        $peminjaman->update([
            'status' => 'dikembalikan',
            'kondisi' => $request->kondisi,
            'tgl_kembali_aktual' => now()->toDateString(),
            'catatan' => $request->catatan,
            'petugas_id' => auth()->id(),
            'blocked' => $shouldBlock,
            'block_reason' => $shouldBlock ? implode(' • ', $reasonParts) : null,
        ]);

        // Blokir user kalau perlu
        if ($shouldBlock) {
            $user = User::find($peminjaman->user_id);
            $user->update([
                'status' => 'diblokir',
                'block_reason' => implode(' • ', $reasonParts),
            ]);
        }

        // Kembalikan stok kalau tidak hilang
        if ($request->kondisi !== 'hilang') {
            Buku::where('id', $peminjaman->buku_id)->increment('stok_tersedia');
        }

        return back()->with('success', 'Pengembalian berhasil diproses!');
    }
}