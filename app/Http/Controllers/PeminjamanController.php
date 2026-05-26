<?php

namespace App\Http\Controllers;

use App\Helpers\NotifHelper;
use App\Models\Buku;
use App\Models\Peminjaman;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    public function create($buku_id)
    {
        $buku = Buku::findOrFail($buku_id);

        if (!$buku->tersedia()) {
            return back()->with('error', 'Buku sedang tidak tersedia untuk dipinjam.');
        }

        $peminjamanAktif = Peminjaman::where('user_id', Auth::id())
            ->whereIn('status', ['dipinjam', 'aktif', 'terlambat'])
            ->first();

        if ($peminjamanAktif) {
            return back()->with('error', 'Anda sudah meminjam satu buku, kembalikan dulu baru bisa meminjam lagi.');
        }

        $sudahPending = Peminjaman::where('user_id', Auth::id())
            ->where('status_approval', 'pending')
            ->where('status', '!=', 'dikembalikan') // pending pengembalian tidak dihitung
            ->exists();

        if ($sudahPending) {
            return back()->with('error', 'Buku yang anda pinjam sedang pending, belum approve.');
        }

        return view('peminjaman.form', compact('buku'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'buku_id' => 'required|exists:bukus,id',
            'durasi'  => 'required|in:7,14',
            'setuju1' => 'accepted',
            'setuju2' => 'accepted',
            'setuju3' => 'accepted',
        ], [
            'buku_id.required' => 'Buku tidak ditemukan.',
            'buku_id.exists'   => 'Buku tidak ditemukan di database.',
            'durasi.required'  => 'Silakan pilih durasi peminjaman.',
            'durasi.in'        => 'Durasi tidak valid.',
            'setuju1.accepted' => 'Harap centang semua pernyataan persetujuan.',
            'setuju2.accepted' => 'Harap centang semua pernyataan persetujuan.',
            'setuju3.accepted' => 'Harap centang semua pernyataan persetujuan.',
        ]);

        $buku = Buku::findOrFail($request->buku_id);

        if (!$buku->tersedia()) {
            return back()->with('error', 'Buku sudah tidak tersedia.');
        }

        $peminjamanAktif = Peminjaman::where('user_id', Auth::id())
            ->whereIn('status', ['dipinjam', 'aktif', 'terlambat'])
            ->first();

        if ($peminjamanAktif) {
            return back()->with('error', 'Anda sudah meminjam satu buku, kembalikan dulu baru bisa meminjam lagi.');
        }

        $sudahPending = Peminjaman::where('user_id', Auth::id())
            ->where('status_approval', 'pending')
            ->where('status', '!=', 'dikembalikan')
            ->exists();

        if ($sudahPending) {
            return back()->with('error', 'Buku yang anda pinjam sedang pending, belum approve.');
        }

        $tglPinjam   = Carbon::today();
        $tglKembali  = $tglPinjam->copy()->addDays((int) $request->durasi);
        $noReferensi = Peminjaman::generateNoReferensi();

        $peminjaman = Peminjaman::create([
            'no_referensi'       => $noReferensi,
            'user_id'            => Auth::id(),
            'buku_id'            => $buku->id,
            'tgl_pinjam'         => $tglPinjam,
            'tgl_kembali_jadwal' => $tglKembali,
            'durasi'             => (int) $request->durasi,
            'status'             => 'dipinjam',
            'status_approval'    => 'pending',
            'catatan'            => $request->catatan ?? null,
        ]);

        // Notifikasi ke peminjam
NotifHelper::kirim(
    userId: Auth::id(),
    type: 'peminjaman',
    title: 'Permintaan Peminjaman Dikirim',
    message: "Anda mengajukan peminjaman buku <strong>\"{$buku->judul}\"</strong> (Ref: {$noReferensi}). Petugas sedang memeriksa.",
    data: ['peminjaman_id' => $peminjaman->id, 'buku_id' => $buku->id, 'no_referensi' => $noReferensi]
);

        // HAPUS decrement stok di sini — stok dikurangi saat petugas approve
        return redirect()->route('peminjaman.bukti', $peminjaman->id)
            ->with('success', 'Permintaan peminjaman berhasil dikirim!');
    }

    public function bukti($id)
    {
        $peminjaman = Peminjaman::with(['user', 'buku'])
            ->where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('peminjaman.bukti', compact('peminjaman'));
    }

    public function riwayat()
    {
        $peminjaman = Peminjaman::with('buku')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('uinoakun.profile', compact('peminjaman'));
    }
public function bukuDipinjam()
{
    $riwayat = Peminjaman::with('buku')
        ->where('user_id', Auth::id())
        ->whereIn('status', ['dipinjam', 'aktif', 'terlambat'])
        ->latest()
        ->get();

    return view('uinoakun.bukupinjam', compact('riwayat'));
}
    public function kembalikan($id)
    {
        $peminjaman = Peminjaman::where('id', $id)
            ->where('user_id', Auth::id())
            ->first();

        if (!$peminjaman) {
            return response()->json([
                'success' => false,
                'message' => 'Data peminjaman tidak ditemukan.'
            ], 404);
        }

        $statusValid = ['dipinjam', 'aktif', 'terlambat'];
        if (!in_array($peminjaman->status, $statusValid)) {
            return response()->json([
                'success' => false,
                'message' => 'Peminjaman sudah selesai atau tidak dapat dikembalikan.'
            ], 422);
        }

        $peminjaman->status             = 'dikembalikan';
        $peminjaman->status_approval    = 'pending';
        $peminjaman->tgl_kembali_aktual = null;
        $peminjaman->save();

        // Notifikasi pengembalian ke user
NotifHelper::kirim(
    userId: Auth::id(),
    type: 'pengembalian',
    title: 'Pengembalian Buku Dikirim',
    message: "Anda telah mengembalikan buku <strong>\"{$peminjaman->buku->judul}\"</strong> (Ref: {$peminjaman->no_referensi}). Petugas akan segera mengonfirmasi.",
    data: ['peminjaman_id' => $peminjaman->id, 'no_referensi' => $peminjaman->no_referensi]
);

        return response()->json([
            'success' => true,
            'message' => 'Buku berhasil dikembalikan. Menunggu konfirmasi petugas.'
        ]);
    }
}