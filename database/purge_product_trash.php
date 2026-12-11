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
    $products = $pdo->query(
        "SELECT id, image_path FROM produit p
         WHERE p.deleted_at IS NOT NULL
           AND datetime(p.deleted_at) <= datetime('now', '-30 days')
           AND NOT EXISTS (SELECT 1 FROM commande_details cd WHERE cd.produit_id = p.id)"
    )->fetchAll(PDO::FETCH_ASSOC);
    $pdo->beginTransaction();
    $delete = $pdo->prepare(
        "DELETE FROM produit
         WHERE id = :id AND deleted_at IS NOT NULL
           AND datetime(deleted_at) <= datetime('now', '-30 days')
           AND NOT EXISTS (SELECT 1 FROM commande_details cd WHERE cd.produit_id = produit.id)"
    );
    foreach ($products as $product) {
        $delete->execute(['id' => (int) $product['id']]);
    }
    $pdo->commit();

    foreach ($products as $product) {
        $path = (string) ($product['image_path'] ?? '');
        if (strpos($path, '/uploads/products/') !== 0 || basename($path) !== substr($path, strlen('/uploads/products/'))) {
            continue;
        }
        $file = dirname(__DIR__) . '/public' . $path;
        if (is_file($file)) {
            unlink($file);
        }
    }
    fwrite(STDOUT, count($products) . " ancien(s) produit(s) supprimé(s) définitivement.\n");
} catch (Throwable $exception) {
    if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    fwrite(STDERR, "Échec du nettoyage de la corbeille des produits : {$exception->getMessage()}\n");
    exit(1);
}
