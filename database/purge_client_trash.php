<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit('Not found');
}

$configPath = dirname(__DIR__) . '/app/config/config.php';
if (!is_file($configPath)) {
    fwrite(STDERR, "Configuration absente : {$configPath}\n");
    exit(1);
}

$config = require $configPath;
$databasePath = $config['database']['file_path'] ?? null;
if (!is_string($databasePath) || $databasePath === '' || !is_file($databasePath)) {
    fwrite(STDERR, "Chemin de base SQLite invalide ou fichier introuvable.\n");
    exit(1);
}

try {
    $pdo = new PDO('sqlite:' . $databasePath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $pdo->prepare(
        "DELETE FROM client
         WHERE deleted_at IS NOT NULL
           AND datetime(deleted_at) <= datetime('now', '-30 days')
           AND NOT EXISTS (SELECT 1 FROM commande co WHERE co.client_id = client.id)"
    );
    $stmt->execute();
    fwrite(STDOUT, $stmt->rowCount() . " client(s) supprimé(s) définitivement.\n");
} catch (Throwable $exception) {
    fwrite(STDERR, "Échec du nettoyage de la corbeille : {$exception->getMessage()}\n");
    exit(1);
}
