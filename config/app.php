<?php

return [
    'name' => 'Planet Book',
    'base_url' => 'http://localhost/planet_book',
    'db' => [
        'host' => '127.0.0.1',
        'name' => 'planet_book',
        'user' => 'root',
        'pass' => '',
        'charset' => 'utf8mb4',
    ],
    'uploads' => [
        'covers' => __DIR__ . '/../public/storage/uploads/covers',
        'pdfs' => __DIR__ . '/../public/storage/uploads/pdfs',
        'profiles' => __DIR__ . '/../public/storage/uploads/profiles',
    ],
    'google_oauth' => [
        'client_id' => getenv('GOOGLE_CLIENT_ID') ?: '',
        'client_secret' => getenv('GOOGLE_CLIENT_SECRET') ?: '',
        'redirect_uri' => getenv('GOOGLE_REDIRECT_URI') ?: 'http://localhost/planet_book/public/auth/google/callback',
    ],
    'allowed_images' => ['image/jpeg', 'image/png', 'image/webp'],
    'allowed_books' => ['application/pdf'],
];
