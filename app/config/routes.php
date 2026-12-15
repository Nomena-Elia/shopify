<?php

use app\controllers\ApiExampleController;
use app\controllers\AdminController;
use app\controllers\AuditLogController;
use app\controllers\AuthController;
use app\controllers\CommandeController;
use app\controllers\ClientController;
use app\controllers\ErrorController;
use app\controllers\HomeController;
use app\controllers\ProduitController;
use app\controllers\ProfileController;
use app\middlewares\AuthMiddleware;
// use App\Middlewares\AuthMiddleware;
use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;

session_start();

/** 
 * @var Router $router 
 * @var Engine $app
 */

// This wraps all routes in the group with the SecurityHeadersMiddleware
$router->group('', function(Router $router) use ($app) {
	$router->group('/error', function(Router $router) use ($app) {
		$router->get('/401', [ErrorController::class, 'show401']);
		$router->get('/403', [ErrorController::class, 'show403']);
		$router->get('/404', [ErrorController::class, 'show404']);
	});
	$router->get('/reset-password', [AuthController::class, 'resetPasswordForm']);
	$router->post('/reset-password', [AuthController::class, 'resetPassword']);
	$router->get('/verify-email', [AuthController::class, 'verifyEmailForm']);
	$router->post('/verify-email', [AuthController::class, 'confirmEmail']);
	$router->post('/verify-email/resend', [AuthController::class, 'resendEmailVerification']);
	$router->get('/forgot', [AuthController::class, 'forgotPasswordForm']);
	$router->post('/forgot', [AuthController::class, 'forgotPasswordSendEmail']);
	$router->get('/', [HomeController::class, 'homeNotAuth']);
	$router->group('/home', function(Router $router) use ($app) {
		$router->get('/', [HomeController::class, 'home']);
	}, [AuthMiddleware::handle()]);
	$router->group('/profil', function(Router $router) {
		$router->get('/', [ProfileController::class, 'show']);
		$router->get('/modifier-identite', [ProfileController::class, 'editIdentity']);
		$router->get('/modifier-email', [ProfileController::class, 'editEmail']);
		$router->get('/modifier-mot-de-passe', [ProfileController::class, 'editPassword']);
		$router->post('/photo', [ProfileController::class, 'updatePhoto']);
		$router->post('/informations', [ProfileController::class, 'updatePersonalInfo']);
		$router->post('/email', [ProfileController::class, 'updateEmail']);
		$router->post('/mot-de-passe', [ProfileController::class, 'updatePassword']);
		$router->post('/verifier-mot-de-passe', [ProfileController::class, 'verifyCurrentPassword']);
	}, [AuthMiddleware::handle(['Admin', 'Gestionnaire', 'Employe'])]);
	$router->group('/admin/comptes', function(Router $router) {
		$router->get('/', [AdminController::class, 'comptes']);
		$router->post('/@id:[0-9]+/statut', [AdminController::class, 'updateAccountState']);
		$router->post('/@id:[0-9]+/role', [AdminController::class, 'updateAccountRole']);
	}, [AuthMiddleware::handle(['Admin'])]);
	$router->group('/admin/journal', function(Router $router) {
		$router->get('/', [AuditLogController::class, 'index']);
	}, [AuthMiddleware::handle(['Admin'])]);
	$router->group('/admin/dashboard', function(Router $router) {
		$router->get('/', [AdminController::class, 'dashboard']);
		$router->post('/seuil-stock', [AdminController::class, 'updateStockThreshold']);
	}, [AuthMiddleware::handle(['Admin'])]);
	$router->group('/clients', function(Router $router) {
		$router->get('/', [ClientController::class, 'list']);
		$router->get('/corbeille', [ClientController::class, 'trash']);
		$router->get('/trash', [ClientController::class, 'trash']);
		$router->post('/corbeille/vider', [ClientController::class, 'emptyTrash']);
		$router->delete('/corbeille/vider', [ClientController::class, 'emptyTrash']);
		$router->delete('/trash/empty', [ClientController::class, 'emptyTrash']);
		$router->post('/', [ClientController::class, 'store']);
		$router->get('/nouveau', [ClientController::class, 'createForm']);
		$router->post('/@id:[0-9]+/restaurer', [ClientController::class, 'restore']);
		$router->put('/@id:[0-9]+/restore', [ClientController::class, 'restore']);
		$router->post('/@id:[0-9]+/supprimer-definitivement', [ClientController::class, 'forceDelete']);
		$router->delete('/@id:[0-9]+/force', [ClientController::class, 'forceDelete']);
		$router->post('/@id:[0-9]+/supprimer', [ClientController::class, 'delete']);
		$router->delete('/@id:[0-9]+', [ClientController::class, 'delete']);
		$router->get('/@id:[0-9]+/edit', [ClientController::class, 'showEdit']);
		$router->post('/update', [ClientController::class, 'update']);
		$router->get('/@id:[0-9]+', [ClientController::class, 'show']);
	}, [AuthMiddleware::handle(['Admin', 'Gestionnaire'])]);
	$router->group('/produits', function(Router $router) {
		$router->get('/', [ProduitController::class, 'list']);
		$router->get('/corbeille', [ProduitController::class, 'trash']);
		$router->get('/trash', [ProduitController::class, 'trash']);
		$router->post('/corbeille/vider', [ProduitController::class, 'emptyTrash']);
		$router->post('/@id:[0-9]+/restaurer', [ProduitController::class, 'restore']);
		$router->post('/@id:[0-9]+/supprimer-definitivement', [ProduitController::class, 'forceDelete']);
		$router->get('/nouveau', [ProduitController::class, 'createForm']);
		$router->post('/', [ProduitController::class, 'store']);
		$router->get('/@id:[0-9]+/modifier', [ProduitController::class, 'editForm']);
		$router->post('/@id:[0-9]+/modifier', [ProduitController::class, 'update']);
		$router->post('/@id:[0-9]+/stock', [ProduitController::class, 'stockMovement']);
		$router->post('/@id:[0-9]+/supprimer', [ProduitController::class, 'delete']);
		$router->get('/@id:[0-9]+', [ProduitController::class, 'show']);
	}, [AuthMiddleware::handle()]);
	$router->group('/commandes', function(Router $router) {
		$router->get('/', [CommandeController::class, 'list']);
		$router->get('/nouvelle', [CommandeController::class, 'createForm']);
		$router->post('/', [CommandeController::class, 'store']);
		$router->post('/@id:[0-9]+/statut', [CommandeController::class, 'updateStatus']);
		$router->get('/@id:[0-9]+/modifier', [CommandeController::class, 'editForm']);
		$router->post('/@id:[0-9]+/modifier', [CommandeController::class, 'update']);
		$router->post('/@id:[0-9]+/annuler', [CommandeController::class, 'cancel']);
		$router->post('/@id:[0-9]+/supprimer', [CommandeController::class, 'delete']);
		$router->get('/@id:[0-9]+', [CommandeController::class, 'show']);
	}, [AuthMiddleware::handle(['Admin', 'Gestionnaire', 'Employe'])]);
	$router->group('/sidebar', function(Router $router) {
		$router->get('/', [HomeController::class, 'sidebar']);
	}, [AuthMiddleware::handle(['Admin', 'Gestionnaire', 'Employe'])]);

	$router->get('/login', [AuthController::class, 'showLogin']);
	$router->post('/login', [AuthController::class, 'login']);
	$router->post('/logout', [AuthController::class, 'logout']);
	$router->get('/register', [AuthController::class, 'showRegister']);
	$router->post('/register', [AuthController::class, 'register']);

	$router->get('/hello-world/@name', function($name) {
		echo '<h1>Hello world! Oh hey '.$name.'!</h1>';
	});

	$router->group('/api', function() use ($router) {
		$router->get('/users', [ ApiExampleController::class, 'getUsers' ]);
		$router->get('/users/@id:[0-9]', [ ApiExampleController::class, 'getUser' ]);
		$router->post('/users/@id:[0-9]', [ ApiExampleController::class, 'updateUser' ]);
	});
	
}, [ SecurityHeadersMiddleware::class ]);
