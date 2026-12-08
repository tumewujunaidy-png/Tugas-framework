<?php

return [
    'default' => env('FILESYSTEM_DISK', 'local'),
    'disks' => [
        // Disk privat: semua file materi & tugas disimpan di sini (tidak bisa diakses via URL publik).
        'local' => [
            'driver' => 'local',
            'root' => storage_path('app/private'),
            'serve' => true,
            'throw' => false,
            'report' => false,
        ],
        'public' => [
            'driver' => 'local',
            'root' => storage_path('app/public'),
            'url' => env('APP_URL').'/storage',
            'visibility' => 'public',
            'throw' => false,
            'report' => false,
        ],
    ],
    'links' => [public_path('storage') => storage_path('app/public')],
];
