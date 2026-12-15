<?php

declare(strict_types=1);

namespace app\controllers;

use app\helpers\ListHelper;
use app\middlewares\AuthMiddleware;
use app\models\Categorie;
use app\models\FormSubmission;
use app\models\Parametre;
use app\models\Produit;
use DateTimeImmutable;
use flight\Engine;
use PDOException;
use RuntimeException;

class ProduitController {
    protected Engine $app;

    public function __construct(Engine $app) {
        $this->app = $app;
    }

    private function currentUser(): ?array {
        $user = AuthMiddleware::currentUser();
        if ($user === null) {
            $this->app->redirect('/login');
        }
        return $user;
    }

    private function requireManager(?array $user): bool {
        if ($user === null) {
            return false;
        }
        if (in_array(($user['role_label'] ?? ''), ['Gestionnaire', 'Admin'], true)) {
            return true;
        }
        $this->app->response()->status(403);
        $this->app->render('errors/403.twig', ['user' => $user]);
        return false;
    }

    private function requireAdmin(?array $user): bool {
        if ($user !== null && ($user['role_label'] ?? '') === 'Admin') {
            return true;
        }
        if ($user !== null) {
            $this->app->response()->status(403);
            $this->app->render('errors/403.twig', ['user' => $user]);
        }
        return false;
    }

    private function form(array $user, array $input = [], array $errors = [], bool $editing = false): void {
        $this->app->render('produit/form.twig', [
            'user' => $user,
            'input' => $input,
            'errors' => $errors,
            'editing' => $editing,
        ]);
    }

    private function saveUploadedImage(bool $required, ?string &$error): ?string {
        $upload = $_FILES['image'] ?? null;
        if (!is_array($upload) || ($upload['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            if ($required) {
                $error = 'Veuillez choisir une image pour le produit.';
            }
            return null;
        }

        if (($upload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            $error = 'Le téléversement de l’image a échoué. Réessayez avec un fichier de 5 Mo maximum.';
            return null;
        }
        if (!is_uploaded_file($upload['tmp_name']) || (int) $upload['size'] > 5 * 1024 * 1024) {
            $error = 'L’image doit être valide et ne pas dépasser 5 Mo.';
            return null;
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($upload['tmp_name']);
        $extensions = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            'image/gif' => 'gif',
        ];
        $imageInfo = @getimagesize($upload['tmp_name']);
        if (!isset($extensions[$mime]) || $imageInfo === false || ($imageInfo['mime'] ?? '') !== $mime) {
            $error = 'Format invalide. Utilisez une image JPEG, PNG, WebP ou GIF.';
            return null;
        }

        $directory = dirname(__DIR__, 2) . '/public/uploads/products';
        if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
            $error = 'Le dossier de stockage des images est indisponible.';
            return null;
        }
        $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
        if (!move_uploaded_file($upload['tmp_name'], $directory . '/' . $filename)) {
            $error = 'Impossible d’enregistrer l’image sur le serveur.';
            return null;
        }
        return '/uploads/products/' . $filename;
    }

    private function removeUploadedImage(?string $path): void {
        if ($path === null || strpos($path, '/uploads/products/') !== 0 || basename($path) !== substr($path, strlen('/uploads/products/'))) {
            return;
        }
        $file = dirname(__DIR__, 2) . '/public' . $path;
        if (is_file($file)) {
            unlink($file);
        }
    }

    public function list(): void {
        $user = $this->currentUser();
        if ($user === null) return;

        $categories = (new Categorie())->all();
        $params = ListHelper::parse($_GET, ['categorie_id', 'prix_min', 'prix_max', 'stock_bas', 'seuil'], 'id', 'desc', 9, 45);
        $filters = $params['filters'];
        if ((string) ($filters['stock_bas'] ?? '') === '1') {
            $threshold = filter_var($filters['seuil'] ?? null, FILTER_VALIDATE_INT, [
                'options' => ['min_range' => 0, 'max_range' => 1000000000],
            ]);
            $filters['stock_bas'] = '1';
            $filters['seuil'] = $threshold === false || $threshold === null
                ? (new Parametre())->getInt('seuil_stock_bas', 5)
                : $threshold;
        } else {
            unset($filters['stock_bas'], $filters['seuil']);
        }
        $stockThreshold = (new Parametre())->getInt('seuil_stock_bas', 5);
        $categoryIds = array_map(static function (array $category): int {
            return (int) $category['id'];
        }, $categories);
        if (isset($filters['categorie_id'])) {
            $selectedCategory = filter_var($filters['categorie_id'], FILTER_VALIDATE_INT, [
                'options' => ['min_range' => 1],
            ]);
            if ($selectedCategory === false || !in_array($selectedCategory, $categoryIds, true)) {
                unset($filters['categorie_id']);
            } else {
                $filters['categorie_id'] = $selectedCategory;
            }
        }
        foreach (['prix_min', 'prix_max'] as $priceFilter) {
            if (isset($filters[$priceFilter]) && (!is_numeric($filters[$priceFilter]) || !is_finite((float) $filters[$priceFilter]) || (float) $filters[$priceFilter] < 0)) {
                unset($filters[$priceFilter]);
            }
        }
        if (isset($filters['prix_min'], $filters['prix_max']) && (float) $filters['prix_min'] > (float) $filters['prix_max']) {
            [$filters['prix_min'], $filters['prix_max']] = [$filters['prix_max'], $filters['prix_min']];
        }
        $params['filters'] = $filters;
        $params['stock_threshold'] = $stockThreshold;
        if (!in_array($params['sort'], ['id', 'label', 'prix'], true)) {
            $params['sort'] = 'id';
        }

        $produitModel = new Produit();
        $result = $produitModel->listPaginated($params);
        $total = (int) $result['total'];
        $pageCount = max(1, (int) ceil($total / $params['per_page']));
        if ($params['page'] > $pageCount) {
            $params['page'] = $pageCount;
            $params['offset'] = ($pageCount - 1) * $params['per_page'];
            $result = $produitModel->listPaginated($params);
        }

        $this->app->render('produit/list.twig', [
            'user' => $user,
            'produits' => $result['items'],
            'categories' => $categories,
            'filters' => $filters,
            'q' => $params['q'],
            'sort' => $params['sort'],
            'dir' => $params['dir'],
            'per_page' => $params['per_page'],
            'page' => $params['page'],
            'page_count' => $pageCount,
            'total' => $total,
            'first_item' => $total === 0 ? 0 : $params['offset'] + 1,
            'last_item' => min($params['offset'] + $params['per_page'], $total),
            'can_manage' => ($user['role_label'] ?? '') === 'Gestionnaire',
            'stock_threshold' => $stockThreshold,
            'message' => $_SESSION['produit_message'] ?? null,
            'error' => $_SESSION['produit_error'] ?? null,
            'csrf_token' => $this->trashCsrfToken(),
        ]);
        unset($_SESSION['produit_message'], $_SESSION['produit_error']);
    }

    public function trash(): void {
        $user = $this->currentUser();
        if (!$this->requireManager($user)) return;
        $params = ListHelper::parse($_GET, [], 'deleted_at', 'desc', 15, 100);
        $model = new Produit();
        $result = $model->listTrashPaginated($params);
        $total = (int) $result['total'];
        $pageCount = max(1, (int) ceil($total / $params['per_page']));
        if ($params['page'] > $pageCount) {
            $params['page'] = $pageCount;
            $params['offset'] = ($pageCount - 1) * $params['per_page'];
            $result = $model->listTrashPaginated($params);
        }
        foreach ($result['items'] as &$produit) {
            $purgeAt = (new DateTimeImmutable((string) $produit['deleted_at']))->modify('+30 days');
            $produit['days_remaining'] = (int) ceil(max(0, $purgeAt->getTimestamp() - time()) / 86400);
        }
        unset($produit);
        $this->app->render('produit/trash.twig', [
            'user' => $user,
            'produits' => $result['items'],
            'q' => $params['q'],
            'page' => $params['page'],
            'per_page' => $params['per_page'],
            'total' => $total,
            'page_count' => $pageCount,
            'first_item' => $total === 0 ? 0 : $params['offset'] + 1,
            'last_item' => min($params['offset'] + $params['per_page'], $total),
            'message' => $_SESSION['produit_trash_message'] ?? null,
            'message_type' => $_SESSION['produit_trash_message_type'] ?? 'success',
            'csrf_token' => $this->trashCsrfToken(),
            'can_force_delete' => ($user['role_label'] ?? '') === 'Admin',
        ]);
        unset($_SESSION['produit_trash_message'], $_SESSION['produit_trash_message_type']);
    }

    public function show(int $id): void {
        $user = $this->currentUser();
        if ($user === null) return;
        $produitModel = new Produit();
        $produit = $produitModel->find($id);
        if ($produit === null) {
            $this->app->response()->status(404);
            $this->app->render('errors/404.twig', ['user' => $user, 'message' => 'Produit introuvable.']);
            return;
        }
        $this->app->render('produit/show.twig', [
            'user' => $user,
            'produit' => $produit,
            'categories' => $produitModel->getCategories($id),
            'mouvements_stock' => $produitModel->getStockMovements($id),
            'suggestions' => $produitModel->suggestionsByCategory($id),
            'historique' => $produitModel->getPriceHistory($id),
            'can_manage' => ($user['role_label'] ?? '') === 'Gestionnaire',
            'stock_threshold' => (new Parametre())->getInt('seuil_stock_bas', 5),
            'message' => $_SESSION['produit_message'] ?? null,
            'error' => $_SESSION['produit_error'] ?? null,
            'csrf_token' => $this->trashCsrfToken(),
        ]);
        unset($_SESSION['produit_message'], $_SESSION['produit_error']);
    }

    public function createForm(): void {
        $user = $this->currentUser();
        if (!$this->requireManager($user)) return;
        $this->form($user);
    }

    public function store(): void {
        $user = $this->currentUser();
        if (!$this->requireManager($user)) return;
        $requestData = $this->app->request()->data;
        $submissionToken = trim((string) ($requestData->submission_token ?? ''));
        $previousResult = (new FormSubmission())->findResult($submissionToken, (int) $user['id']);
        if ($previousResult !== null) {
            $this->app->redirect($previousResult);
            return;
        }
        $input = Produit::normalizeInput($requestData);
        $produitModel = new Produit();
        $errors = $produitModel->validateInput($input);
        $uploadError = null;
        $imagePath = $this->saveUploadedImage(true, $uploadError);
        if ($uploadError !== null) {
            $errors['image'] = $uploadError;
        }
        if ($errors !== []) {
            $this->removeUploadedImage($imagePath);
            $this->form($user, $input, $errors);
            return;
        }
        $input['image_path'] = $imagePath;
        $input['stock_user_id'] = (int) $user['id'];
        try {
            $id = $produitModel->create($input, $submissionToken);
        } catch (\Throwable $exception) {
            $this->removeUploadedImage($imagePath);
            throw $exception;
        }
        $this->app->redirect('/produits/' . $id);
    }

    public function editForm(int $id): void {
        $user = $this->currentUser();
        if (!$this->requireManager($user)) return;
        $produit = (new Produit())->find($id);
        if ($produit === null) {
            $this->app->response()->status(404);
            $this->app->render('errors/404.twig', ['user' => $user, 'message' => 'Produit introuvable.']);
            return;
        }
        $this->form($user, $produit, [], true);
    }

    public function update(int $id): void {
        $user = $this->currentUser();
        if (!$this->requireManager($user)) return;
        $produitModel = new Produit();
        $existing = $produitModel->find($id);
        if ($existing === null) {
            $this->app->response()->status(404);
            $this->app->render('errors/404.twig', ['user' => $user, 'message' => 'Produit introuvable.']);
            return;
        }
        $input = Produit::normalizeInput($this->app->request()->data);
        $input['id'] = $id;
        $input['image_path'] = $existing['image_path'];
        $errors = $produitModel->validateInput($input, false);
        $uploadError = null;
        $newImagePath = $this->saveUploadedImage(false, $uploadError);
        if ($uploadError !== null) {
            $errors['image'] = $uploadError;
        }
        if ($errors !== []) {
            $this->removeUploadedImage($newImagePath);
            $this->form($user, $input, $errors, true);
            return;
        }
        if ($newImagePath !== null) {
            $input['image_path'] = $newImagePath;
        }
        try {
            $produitModel->update($input);
        } catch (\Throwable $exception) {
            $this->removeUploadedImage($newImagePath);
            throw $exception;
        }
        if ($newImagePath !== null && $existing['image_path'] !== $newImagePath) {
            $this->removeUploadedImage($existing['image_path']);
        }
        $this->app->redirect('/produits/' . $id);
    }

    public function stockMovement(int $id): void {
        $user = $this->currentUser();
        if (!$this->requireManager($user)) return;
        $input = $this->app->request()->data;
        if (!$this->validTrashCsrfToken((string) ($input->csrf_token ?? ''))) {
            $_SESSION['produit_error'] = 'La requête a expiré. Rechargez la page et réessayez.';
            $this->app->redirect('/produits/' . $id);
            return;
        }

        $type = (string) ($input->type ?? '');
        $quantite = filter_var($input->quantite ?? null, FILTER_VALIDATE_INT);
        $motif = trim((string) ($input->motif ?? ''));
        if (!in_array($type, ['entree', 'sortie'], true)
            || $quantite === false
            || $quantite <= 0
            || $quantite > 1000000000
            || $motif === ''
            || mb_strlen($motif) > 255) {
            $_SESSION['produit_error'] = 'Saisissez un type, une quantité entière positive et un motif de 255 caractères maximum.';
            $this->app->redirect('/produits/' . $id);
            return;
        }

        $result = (new Produit())->addStockMovement($id, (int) $user['id'], $type, $quantite, $motif);
        if ($result === 'recorded') {
            $_SESSION['produit_message'] = 'Le mouvement de stock a été enregistré.';
        } elseif ($result === 'insufficient_stock') {
            $_SESSION['produit_error'] = 'Stock insuffisant pour enregistrer cette sortie.';
        } elseif ($result === 'not_found') {
            $_SESSION['produit_error'] = 'Ce produit est introuvable.';
        } else {
            $_SESSION['produit_error'] = 'Le mouvement de stock n’a pas pu être enregistré.';
        }
        $this->app->redirect('/produits/' . $id);
    }

    public function delete(int $id): void {
        $user = $this->currentUser();
        if (!$this->requireManager($user)) return;
        if (!$this->validTrashCsrfToken((string) ($this->app->request()->data->csrf_token ?? ''))) {
            $_SESSION['produit_error'] = 'La requête a expiré. Rechargez la page et réessayez.';
        } elseif (!(new Produit())->softDelete($id, (int) $user['id'])) {
            $_SESSION['produit_error'] = 'Ce produit est introuvable ou déjà dans la corbeille.';
        } else {
            $_SESSION['produit_message'] = 'Le produit a été déplacé dans la corbeille.';
        }
        $this->app->redirect('/produits');
    }

    public function restore(int $id): void {
        $user = $this->currentUser();
        if (!$this->requireManager($user)) return;
        if (!$this->validTrashCsrfToken((string) ($this->app->request()->data->csrf_token ?? ''))) {
            $this->setTrashMessage('La requête a expiré. Rechargez la page et réessayez.', 'error');
        } else {
            $ok = (new Produit())->restore($id);
            $this->setTrashMessage($ok ? 'Le produit a été restauré.' : 'Ce produit n’est pas dans la corbeille.', $ok ? 'success' : 'error');
        }
        $this->app->redirect('/produits/corbeille');
    }

    public function forceDelete(int $id): void {
        $user = $this->currentUser();
        if (!$this->requireAdmin($user)) return;
        if (!$this->validTrashCsrfToken((string) ($this->app->request()->data->csrf_token ?? ''))) {
            $this->setTrashMessage('La requête a expiré. Rechargez la page et réessayez.', 'error');
            $this->app->redirect('/produits/corbeille');
            return;
        }
        $model = new Produit();
        $deletedProduct = $model->findDeleted($id);
        try {
            $deleted = $model->forceDelete($id);
            if ($deleted) $this->removeUploadedImage($deletedProduct['image_path'] ?? null);
            $this->setTrashMessage($deleted ? 'Le produit a été supprimé définitivement.' : 'Ce produit n’est pas dans la corbeille.', $deleted ? 'success' : 'error');
        } catch (PDOException | RuntimeException $exception) {
            $this->setTrashMessage('Suppression définitive impossible : ce produit est lié à une ou plusieurs commandes.', 'error');
        }
        $this->app->redirect('/produits/corbeille');
    }

    public function emptyTrash(): void {
        $user = $this->currentUser();
        if (!$this->requireAdmin($user)) return;
        if (!$this->validTrashCsrfToken((string) ($this->app->request()->data->csrf_token ?? ''))) {
            $this->setTrashMessage('La requête a expiré. Rechargez la page et réessayez.', 'error');
            $this->app->redirect('/produits/corbeille');
            return;
        }
        try {
            $result = (new Produit())->emptyTrash();
            foreach ($result['images'] as $image) $this->removeUploadedImage($image);
            $message = $result['deleted'] > 0
                ? 'La corbeille a été vidée (' . $result['deleted'] . ' produit(s)).'
                : 'Aucun produit ne pouvait être supprimé définitivement.';
            if ($result['linked'] > 0) $message .= ' ' . $result['linked'] . ' produit(s) liés à des commandes sont conservés.';
            $this->setTrashMessage($message, $result['linked'] > 0 ? 'error' : 'success');
        } catch (PDOException | RuntimeException $exception) {
            $this->setTrashMessage('Impossible de vider la corbeille pour le moment.', 'error');
        }
        $this->app->redirect('/produits/corbeille');
    }

    private function trashCsrfToken(): string {
        if (empty($_SESSION['produit_trash_csrf_token'])) {
            $_SESSION['produit_trash_csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['produit_trash_csrf_token'];
    }

    private function validTrashCsrfToken(string $token): bool {
        $stored = (string) ($_SESSION['produit_trash_csrf_token'] ?? '');
        return $stored !== '' && $token !== '' && hash_equals($stored, $token);
    }

    private function setTrashMessage(string $message, string $type): void {
        $_SESSION['produit_trash_message'] = $message;
        $_SESSION['produit_trash_message_type'] = $type;
    }
}
