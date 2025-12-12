<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Complaint Configuration
    |--------------------------------------------------------------------------
    */

    'complaint' => [
        'max_media_files' => 5,
        'max_file_size' => 5120, // kilobytes
        'allowed_mimetypes' => [
            'image/jpeg',
            'image/png',
            'image/gif',
            'video/mp4',
            'video/webm',
        ],
        'allowed_extensions' => ['jpg', 'jpeg', 'png', 'gif', 'mp4', 'webm'],
    ],

    'status' => [
        'pending' => 'Menunggu',
        'processing' => 'Diproses',
        'resolved' => 'Selesai',
        'rejected' => 'Ditolak',
    ],

    'user_status' => [
        'active' => 'Aktif',
        'inactive' => 'Tidak Aktif',
        'suspended' => 'Dibekukan',
    ],

    'pagination' => [
        'per_page' => 15,
        'per_page_admin' => 20,
    ],
];
