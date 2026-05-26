<?php

namespace App\Helpers;

use App\Models\Notifikasi;

class NotifHelper
{
    public static function kirim(int $userId, string $type, string $title, string $message, array $data = []): void
    {
        Notifikasi::create([
            'user_id' => $userId,
            'type'    => $type,
            'title'   => $title,
            'message' => $message,
            'data'    => $data,
            'is_read' => false,
            'read_at' => null,
        ]);
    }
}