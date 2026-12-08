<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit('Not found');
}

$projectRoot = dirname(__DIR__);
$options = getopt('', ['database:', 'force']);
$databasePath = $options['database'] ?? $projectRoot . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'shopify.db';

if ($databasePath === '') {
    fwrite(STDERR, "Erreur : le chemin de la base ne peut pas être vide.\n");
    exit(1);
}

if ($databasePath[0] !== DIRECTORY_SEPARATOR && !preg_match('/^[A-Za-z]:[\\\\\/]/', $databasePath)) {
    $databasePath = $projectRoot . DIRECTORY_SEPARATOR . $databasePath;
}

$databaseDirectory = dirname($databasePath);
if (!is_dir($databaseDirectory) && !mkdir($databaseDirectory, 0775, true) && !is_dir($databaseDirectory)) {
    fwrite(STDERR, "Erreur : impossible de créer le dossier {$databaseDirectory}.\n");
    exit(1);
}

$force = array_key_exists('force', $options);
if (file_exists($databasePath)) {
    if (!is_file($databasePath)) {
        fwrite(STDERR, "Erreur : le chemin de destination existe et n'est pas un fichier.\n");
        exit(1);
    }

    if (!$force) {
        fwrite(STDERR, "Erreur : {$databasePath} existe déjà. Sauvegardez-la puis relancez avec --force pour la remplacer.\n");
        exit(1);
    }

    if (!unlink($databasePath)) {
        fwrite(STDERR, "Erreur : impossible de remplacer {$databasePath}.\n");
        exit(1);
    }
}

$pdo = null;
$databaseCreated = false;
try {
    $pdo = new PDO('sqlite:' . $databasePath);
    $databaseCreated = true;
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec('PRAGMA foreign_keys = ON');
    $pdo->beginTransaction();

    foreach (['schema.sql', 'seed.sql'] as $sqlFile) {
        $sqlPath = __DIR__ . DIRECTORY_SEPARATOR . $sqlFile;
        $sql = file_get_contents($sqlPath);
        if ($sql === false) {
            throw new RuntimeException("Impossible de lire {$sqlPath}.");
        }

        $pdo->exec($sql);
    }

    $pdo->commit();
    echo "Base installée avec succès : {$databasePath}\n";
} catch (Throwable $exception) {
    if ($pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }

    $pdo = null;
    $message = "Erreur lors de l'installation : {$exception->getMessage()}";
    if ($databaseCreated && is_file($databasePath) && !unlink($databasePath)) {
        $message .= " Le fichier incomplet {$databasePath} n'a pas pu être supprimé.";
    }

    fwrite(STDERR, $message . "\n");
    exit(1);
}
