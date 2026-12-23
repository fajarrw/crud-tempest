<?php

require_once __DIR__ . '/vendor/autoload.php';

// Muat variabel dari file .env
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

foreach ($_ENV as $name => $value) {
    if (is_string($value)) {
        putenv("{$name}={$value}");
    }
}

$port = $_ENV['APP_PORT'] ?? 8000;

passthru("php tempest serve --port={$port}");
