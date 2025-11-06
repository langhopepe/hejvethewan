<?php

return [
    'paths' => ['api/*', 'storage/uploads/users/*','sanctum/csrf-cookie'],  // Tambahkan jalur penyimpanan
    'allowed_methods' => ['*'],  // Mengizinkan semua metode HTTP (GET, POST, PUT, DELETE)
    'allowed_origins' => array_filter(explode(',', env('CORS_ALLOWED_ORIGINS', ''))),    'allowed_origins_patterns' => [],
    'allowed_headers' => ['Content-Type','X-Requested-With','Authorization'],
    'exposed_headers' => [],
    'max_age' => 0,
    'supports_credentials' => false,
];
