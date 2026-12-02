<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;

abstract class Controller
{
    // Catat aktivitas petugas ke tabel activity_log agar tampil di dashboard
    protected function catat(string $type, string $deskripsi, ?string $meta = null): void
    {
        ActivityLog::create([
            'type' => $type,
            'deskripsi' => $deskripsi,
            'meta' => $meta,
            'waktu' => now()->format('H.i'),
        ]);
    }
}
