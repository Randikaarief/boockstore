<?php

// Siapkan direktori writable di /tmp untuk Vercel (read-only filesystem)
$tmpDirs = [
    '/tmp/views',
    '/tmp/storage/app/public',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/framework/views',
    '/tmp/storage/logs',
];

foreach ($tmpDirs as $dir) {
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
}

// Salin database SQLite demo ke /tmp agar bisa dibaca & ditulis saat demo
$sourceDb = __DIR__ . '/../database/database.sqlite';
$tmpDb = '/tmp/database.sqlite';
if (!file_exists($tmpDb) && file_exists($sourceDb)) {
    @copy($sourceDb, $tmpDb);
}

// Pastikan env database & APP_KEY tersedia untuk serverless function
$_ENV['DB_DATABASE'] = $tmpDb;
$_SERVER['DB_DATABASE'] = $tmpDb;
putenv('DB_DATABASE=' . $tmpDb);

if (empty($_ENV['APP_KEY']) && empty($_SERVER['APP_KEY']) && empty(getenv('APP_KEY'))) {
    $fallbackKey = 'base64:' . base64_encode(hash('sha256', __DIR__ . 'bookstorekita-vercel-demo', true));
    $_ENV['APP_KEY'] = $fallbackKey;
    $_SERVER['APP_KEY'] = $fallbackKey;
    putenv('APP_KEY=' . $fallbackKey);
}

// Teruskan request ke entry point Laravel
require __DIR__ . '/../public/index.php';
