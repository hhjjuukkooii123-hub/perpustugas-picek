<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    public function index()
    {
        $notifikasis = Notifikasi::where('user_id', auth()->id())
            ->latest()
            ->get();

        // Tambahkan tanggal untuk grouping (Hari ini, Kemarin, dll)
        $notifikasis->each(function ($notif) {
            $notif->group_date = $this->getGroupDate($notif->created_at);
        });

        return view('uinoakun.profilenotif', compact('notifikasis'));
    }

    private function getGroupDate($date)
{
    $now = now();
    
    if ($date->isToday()) return 'Hari ini';
    if ($date->isYesterday()) return 'Kemarin';
    
    $diff = (int) $now->diffInDays($date);
    if ($diff <= 6) return $diff . ' Hari Lalu';
    
    return $date->format('d M Y');
}

    // Tandai satu notifikasi sudah dibaca
    public function markAsRead($id)
    {
        $notif = Notifikasi::where('user_id', auth()->id())->findOrFail($id);
        $notif->update([
            'is_read' => true,
            'read_at' => now()
        ]);

        return response()->json(['success' => true]);
    }

    public function destroy($id)
{
    $notif = Notifikasi::where('id', $id)
                       ->where('user_id', auth()->id())
                       ->firstOrFail();
    $notif->delete();
    return response()->json(['success' => true]);
}

    // Tandai semua sudah dibaca
    public function markAllRead()
    {
        Notifikasi::where('user_id', auth()->id())
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now()
            ]);

        return response()->json(['success' => true]);
    }
}