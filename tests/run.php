<?php

declare(strict_types=1);

use app\models\Client;
use app\models\Commande;
use app\models\CommandeStatut;
use app\models\FormSubmission;
use app\models\Produit;

require_once __DIR__ . '/../app/models/BaseModel.php';
require_once __DIR__ . '/../app/models/Statut.php';
require_once __DIR__ . '/../app/models/FormSubmission.php';
require_once __DIR__ . '/../app/models/CommandeStatut.php';
require_once __DIR__ . '/../app/models/CommandeDetails.php';
require_once __DIR__ . '/../app/models/Commande.php';
require_once __DIR__ . '/../app/models/Client.php';
require_once __DIR__ . '/../app/models/Produit.php';

function expect(bool $condition, string $message): void {
    if (!$condition) {
        throw new RuntimeException('ÉCHEC : ' . $message);
    }
    echo "OK : {$message}\n";
}

function countRows(PDO $db, string $table): int {
    if (!in_array($table, ['commande', 'client', 'produit'], true)) {
        throw new InvalidArgumentException('Table de test inconnue.');
    }
    return (int) $db->query("SELECT COUNT(*) FROM {$table}")->fetchColumn();
}

$db = new PDO('sqlite::memory:');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->exec('PRAGMA foreign_keys = ON');
$db->exec((string) file_get_contents(__DIR__ . '/../database/schema.sql'));
$db->exec((string) file_get_contents(__DIR__ . '/../database/seed.sql'));
$commandeColumns = array_column($db->query('PRAGMA table_info(commande)')->fetchAll(PDO::FETCH_ASSOC), 'name');
expect(!in_array('user_id', $commandeColumns, true), 'la table commande ne contient plus user_id');
$statusHistoryColumns = array_column($db->query('PRAGMA table_info(commande_statut)')->fetchAll(PDO::FETCH_ASSOC), 'name');
expect(!in_array('user_id', $statusHistoryColumns, true), 'la table commande_statut ne contient plus user_id');

$userId = 2;
$submissions = new FormSubmission($db);

// Une commande et sa clé sont enregistrées dans la même transaction.
$orderToken = bin2hex(random_bytes(16));
$ordersBefore = countRows($db, 'commande');
$orderId = (new Commande($db))->createWithDetails(
    ['client_id' => 1, 'date_commande' => '2026-12-15'],
    [['produit_id' => 1, 'quantite' => 1, 'prix' => 89.90]],
    $orderToken,
    $userId
);
expect(countRows($db, 'commande') === $ordersBefore + 1, 'la première soumission crée une commande');
expect($submissions->findResult($orderToken, $userId) === '/commandes/' . $orderId, 'la clé de commande retrouve le résultat enregistré');
expect(!array_key_exists('createur_id', (new Commande($db))->find($orderId)), 'le détail ne dépend plus d’un créateur stocké sur la commande');

$ordersAfterFirstSubmit = countRows($db, 'commande');
try {
    (new Commande($db))->createWithDetails(
        ['client_id' => 1, 'date_commande' => '2026-12-15'],
        [['produit_id' => 1, 'quantite' => 1, 'prix' => 89.90]],
        $orderToken,
        $userId
    );
    throw new RuntimeException('ÉCHEC : la clé de commande dupliquée a été acceptée.');
} catch (PDOException $exception) {
    expect(countRows($db, 'commande') === $ordersAfterFirstSubmit, 'une nouvelle tentative ne duplique pas la commande');
}

// L'historique conserve l'ancien et le nouveau statut ainsi que l'utilisateur.
$validatedStatusId = (int) $db->query("SELECT id FROM statut WHERE code = 'validated'")->fetchColumn();
expect((new Commande($db))->changeStatus($orderId, $validatedStatusId) === 'updated', 'un changement de statut valide est enregistré');
$history = (new CommandeStatut($db))->byCommande($orderId);
expect(count($history) === 2, 'l’historique contient la création et le changement de statut');
expect((int) $history[0]['ancien_statut_id'] === 1 && (int) $history[0]['statut_id'] === $validatedStatusId, 'la transition conserve les deux statuts');
expect(!array_key_exists('user_id', $history[0]), 'l’historique ne stocke pas user_id');
expect((new Commande($db))->changeStatus(3, 4) === 'delivered_cannot_cancel', 'une commande livrée ne peut pas être annulée');

// Le rollback protège aussi les créations de clients et de produits.
$clientToken = bin2hex(random_bytes(16));
$clientsBefore = countRows($db, 'client');
(new Client($db))->create(['nom' => 'Test', 'prenom' => 'Client', 'email' => 'test.client@example.test'], $clientToken, $userId);
$clientsAfterFirstSubmit = countRows($db, 'client');
expect($clientsAfterFirstSubmit === $clientsBefore + 1, 'la première soumission crée un client');
expect($submissions->findResult($clientToken, $userId) === '/clients', 'la clé du client retrouve le résultat enregistré');
try {
    (new Client($db))->create(['nom' => 'Test', 'prenom' => 'Client 2', 'email' => 'test.client2@example.test'], $clientToken, $userId);
    throw new RuntimeException('ÉCHEC : la clé de client dupliquée a été acceptée.');
} catch (PDOException $exception) {
    expect(countRows($db, 'client') === $clientsAfterFirstSubmit, 'une nouvelle tentative ne duplique pas le client');
}

$productToken = bin2hex(random_bytes(16));
$productsBefore = countRows($db, 'produit');
$productInput = ['label' => 'Produit de test', 'prix' => 12.50, 'image_path' => 'product-placeholder.jpg', 'initial_stock' => 0, 'stock_user_id' => $userId];
$productId = (new Produit($db))->create($productInput, $productToken);
$productsAfterFirstSubmit = countRows($db, 'produit');
expect($productsAfterFirstSubmit === $productsBefore + 1, 'la première soumission crée un produit');
expect($submissions->findResult($productToken, $userId) === '/produits/' . $productId, 'la clé du produit retrouve le résultat enregistré');
try {
    (new Produit($db))->create($productInput, $productToken);
    throw new RuntimeException('ÉCHEC : la clé de produit dupliquée a été acceptée.');
} catch (PDOException $exception) {
    expect(countRows($db, 'produit') === $productsAfterFirstSubmit, 'une nouvelle tentative ne duplique pas le produit');
}

echo "Tous les parcours critiques vérifiés avec succès.\n";
