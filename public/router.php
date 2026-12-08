<?php

declare(strict_types=1);

$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$publicDirectory = realpath(__DIR__);
$requestedFile = realpath(__DIR__ . DIRECTORY_SEPARATOR . ltrim((string) $requestPath, '/'));

if (
    $publicDirectory !== false
    && $requestedFile !== false
    && strpos($requestedFile, $publicDirectory . DIRECTORY_SEPARATOR) === 0
    && is_file($requestedFile)
) {
    return false;
}

require __DIR__ . DIRECTORY_SEPARATOR . 'index.php';
