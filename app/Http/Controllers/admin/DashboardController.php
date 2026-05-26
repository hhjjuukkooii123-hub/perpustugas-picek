<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Buku;
use App\Models\User;
use App\Models\Ulasan;
use App\Models\Kategori;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function admin()
    {
        $totalBuku         = Buku::count();
        $totalUser         = User::where('role', 'user')->count();
        $totalPeminjaman   = Peminjaman::whereIn('status', ['dipinjam', 'terlambat'])->count();
        $totalPengembalian = Peminjaman::where('status', 'dikembalikan')->count();
        $totalPetugas      = User::where('role', 'petugas')->count();
        $totalDipinjam     = $totalPeminjaman;
        $stokTersedia      = Buku::sum('stok');
        $ulasanList        = Ulasan::with(['user', 'buku'])->latest()->take(5)->get();
        $kategoriList      = Kategori::orderBy('nama')->get();

        return view('admin.dashboard', compact(
            'totalBuku',
            'totalUser',
            'totalPeminjaman',
            'totalPengembalian',
            'totalPetugas',
            'totalDipinjam',
            'stokTersedia',
            'ulasanList',
            'kategoriList'
        ));
    }

    public function pepegesatu()
    {
        $peminjaman = Peminjaman::with(['user', 'buku'])
            ->whereIn('status', ['dipinjam', 'terlambat'])
            ->orderBy('tgl_pinjam', 'desc')
            ->get();

        $totalDipinjam = $peminjaman->count();
        $totalTelat    = Peminjaman::where('status', '!=', 'dikembalikan')
                            ->where('tgl_kembali_jadwal', '<', now())
                            ->count();
        $totalBlokir   = User::where('status', 'diblokir')->count();
        // ✅ Tambahkan total semua peminjaman (riwayat)
        $totalRiwayat  = Peminjaman::count();

        $userList = User::where('role', 'user')->orderBy('name')->get(['id', 'name']);
        $bukuList = Buku::where('stok', '>', 0)->orderBy('judul')->get(['id', 'judul', 'stok']);

        return view('admin.pepegesatu', compact(
            'peminjaman', 'totalDipinjam', 'totalTelat', 'totalBlokir', 'totalRiwayat', 'userList', 'bukuList'
        ));
    }

    public function pepegedua()
    {
        $peminjaman = Peminjaman::with(['user', 'buku'])
            ->orderBy('tgl_pinjam', 'desc')
            ->get();

        $totalDipinjam = Peminjaman::whereIn('status', ['dipinjam', 'terlambat'])->count();
        $totalTelat    = Peminjaman::where('status', '!=', 'dikembalikan')
                            ->where('tgl_kembali_jadwal', '<', now())
                            ->count();
        $totalBlokir   = User::where('status', 'diblokir')->count();
        // ✅ Tambahkan total semua peminjaman (riwayat)
        $totalRiwayat  = Peminjaman::count();

        $userList = User::where('role', 'user')->orderBy('name')->get(['id', 'name']);
        $bukuList = Buku::where('stok', '>', 0)->orderBy('judul')->get(['id', 'judul', 'stok']);

        return view('admin.pepegedua', compact(
            'peminjaman', 'totalDipinjam', 'totalTelat', 'totalBlokir', 'totalRiwayat', 'userList', 'bukuList'
        ));
    }

    public function tambahPeminjaman(Request $request)
    {
        $request->validate([
            'user_id'         => 'required|exists:users,id',
            'buku_id'         => 'required|exists:bukus,id',
            'tanggal_pinjam'  => 'required|date',
            'tanggal_kembali' => 'required|date|after:tanggal_pinjam',
        ]);

        $buku = Buku::findOrFail($request->buku_id);

        if ($buku->stok <= 0) {
            return response()->json(['success' => false, 'message' => 'Stok buku habis, tidak bisa menambah peminjaman.'], 422);
        }

        $user = User::findOrFail($request->user_id);
        if ($user->status === 'diblokir') {
            return response()->json(['success' => false, 'message' => 'User sedang diblokir, tidak bisa meminjam.'], 422);
        }

        $tglPinjam   = Carbon::parse($request->tanggal_pinjam);
        $tglKembali  = Carbon::parse($request->tanggal_kembali);
        $durasi      = $tglPinjam->diffInDays($tglKembali);
        $noReferensi = Peminjaman::generateNoReferensi();

        DB::beginTransaction();
        try {
            $peminjaman = Peminjaman::create([
                'no_referensi'       => $noReferensi,
                'user_id'            => $request->user_id,
                'buku_id'            => $request->buku_id,
                'petugas_id'         => auth()->id(),
                'tgl_pinjam'         => $tglPinjam,
                'tgl_kembali_jadwal' => $tglKembali,
                'durasi'             => $durasi,
                'status'             => 'dipinjam',
                'status_approval'    => 'approved',
                'tgl_kembali_aktual' => null,
                'kondisi'            => null,
                'blocked'            => false,
                'block_reason'       => null,
                'catatan'            => null,
            ]);

            $buku->decrement('stok');
            DB::commit();

            return response()->json(['success' => true, 'message' => 'Peminjaman berhasil ditambahkan.', 'data' => $peminjaman]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Gagal menyimpan: ' . $e->getMessage()], 500);
        }
    }

    public function petugas()
    {
        return view('admin.petugas');
    }
}