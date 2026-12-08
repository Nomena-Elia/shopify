<?php

declare(strict_types=1);

namespace app\controllers;

use app\helpers\ListHelper;
use app\middlewares\AuthMiddleware;
use app\models\Categorie;
use app\models\Produit;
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
        if (($user['role_label'] ?? '') === 'Gestionnaire') {
            return true;
        }
        $this->app->response()->status(403);
        $this->app->render('errors/403.twig', ['user' => $user]);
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
        $params = ListHelper::parse($_GET, ['categorie_id', 'prix_min', 'prix_max'], 'id', 'desc', 9, 45);
        $filters = $params['filters'];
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
            'message' => $_SESSION['produit_message'] ?? null,
            'error' => $_SESSION['produit_error'] ?? null,
        ]);
        unset($_SESSION['produit_message'], $_SESSION['produit_error']);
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
            'suggestions' => $produitModel->suggestionsByCategory($id),
            'historique' => $produitModel->getPriceHistory($id),
            'can_manage' => ($user['role_label'] ?? '') === 'Gestionnaire',
        ]);
    }

    public function createForm(): void {
        $user = $this->currentUser();
        if (!$this->requireManager($user)) return;
        $this->form($user);
    }

    public function store(): void {
        $user = $this->currentUser();
        if (!$this->requireManager($user)) return;
        $input = Produit::normalizeInput($this->app->request()->data);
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
        try {
            $id = $produitModel->create($input);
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
        $errors = $produitModel->validateInput($input);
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

    public function delete(int $id): void {
        $user = $this->currentUser();
        if (!$this->requireManager($user)) return;
        $produit = (new Produit())->find($id);
        try {
            if ($produit === null || !(new Produit())->delete($id)) {
                $_SESSION['produit_error'] = 'Ce produit est introuvable.';
            } else {
                $_SESSION['produit_message'] = 'Le produit a été supprimé.';
                $this->removeUploadedImage($produit['image_path'] ?? null);
            }
        } catch (PDOException | RuntimeException $exception) {
            $_SESSION['produit_error'] = 'Ce produit est utilisé dans une commande et ne peut pas être supprimé.';
        }
        $this->app->redirect('/produits');
    }
}
