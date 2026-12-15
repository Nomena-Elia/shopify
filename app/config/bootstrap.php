<?php

/*
 * This is the file called bootstrap who's job is to make sure that all the
 * required services, plugins, connections, etc. are loaded and ready to go
 * for every request made to the application.
 */
$ds = DIRECTORY_SEPARATOR;
require(__DIR__ . $ds . '..' . $ds . '..' . $ds . 'vendor' . $ds . 'autoload.php');
if(file_exists(__DIR__. $ds . 'config.php') === false) {
	Flight::halt(500, 'Config file not found. Please create a config.php file in the app/config directory to get started.');
}

// It is better practice to not use static methods for everything. It makes your
// app much more difficult to unit test easily.
// This is important as it connects any static calls to the same $app object
$app = Flight::app();

/*
 * Load the config file
 * P.S. When you require a php file and that file returns an array, the array
 * will be returned by the require statement where you can assign it to a var.
 */
$config = require('config.php');

ini_set('display_errors', '1');
error_reporting(E_ALL);


Flight::set('flight.handle_errors', true);
Flight::set('flight.log_errors', true);

/*
 * Load the services file.
 * A "service" is basically something special that you want to use in your app.
 * For instance, need a database connection? You can set up a database service.
 * Need caching? You can setup a Redis service
 * Need to send email? You can setup a mailgun/sendgrid/whatever service to send emails.
 * Need to send SMS? You can setup a Twilio service.
 * 
 * All the services and how they are configured are setup in the services file.
 * In many cases, services are all attached to something called a "services container"
 * or more simply, a "container". The container manages if you should share the same
 * service, or if you should create a new instance of the service every time you need it.
 * That's a discussion for another day. Suffice to say, that Flight has a basic concept
 * of a services container by registering classes to the Engine class.
 */ 

require 'app/services/MailService.php';

use app\api\Reponse;
use app\services\MailService;
use app\utils\MailConfig;
$emailConf = parse_ini_file(__DIR__ . $ds . '..' . $ds . '..' . $ds . 'shopit.properties');
$mailConfig = new MailConfig();
$mailConfig->host = $emailConf['smtp.host'];
$mailConfig->port = $emailConf['smtp.port'];
$mailConfig->username = $emailConf['smtp.user'];
$mailConfig->password = $emailConf['smtp.password'];
$mailConfig->email = $emailConf['smtp.email'];
$mailConfig->name = $emailConf['smtp.name'];
Flight::register('mailer', MailService::class, [$mailConfig]);

require('services.php');

// Whip out the ol' router and we'll pass that to the routes file
$router = $app->router();

require __DIR__. '/../../vendor/autoload.php';

Flight::set('upload', $config['upload']);
Flight::set('secret', $emailConf['hash.secret']);
Flight::set('app_url', $config['app_url']);

Flight::set('flight.views.path', __DIR__. '/../views');

Flight::map('render', function (string $template, array $data = []): void {
    $requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $data['current_path'] = is_string($requestPath) ? $requestPath : '/';
    $loader = new \Twig\Loader\FilesystemLoader(Flight::get('flight.views.path'));
    $twig = new \Twig\Environment($loader, [
        'cache' => __DIR__ . '/cache/twig',
        'auto_reload' => true,
    ]);

    echo $twig->render($template, $data);
});

Flight::map('notFound', function () {
    if (str_starts_with(Flight::request()->url, '/api')) {
        Reponse::erreur('Route introuvable', 404);
    } else {
        Flight::render('errors/404.twig');
    }
});


/*
 * Load the routes file. the $router variable above is passed into the routes.php
 * file below so that you can define routes in that file.
 * A route is really just a URL, but saying route makes you sound cooler.
 * When someone hits that URL, you point them to a function or method 
 * that will handle the request.
 */
require('routes.php');
require('app/api/routes.php');

// At this point, your app should have all the instructions it needs and it'll
// "start" processing everything. This is where the magic happens.
$app->start();
/*
 .----..---.  .--.  .----.  .---.     .---. .-. .-.  .--.  .---.    .----. .-. .-..----. .----..-.  .-.
{ {__ {_   _}/ {} \ | {}  }{_   _}   {_   _}| {_} | / {} \{_   _}   | {}  }| { } || {}  }| {}  }\ \/ / 
.-._} } | | /  /\  \| .-. \  | |       | |  | { } |/  /\  \ | |     | .--' | {_} || .--' | .--'  }  {  
`----'  `-' `-'  `-'`-' `-'  `-'       `-'  `-' `-'`-'  `-' `-'     `-'    `-----'`-'    `-'     `--'  
*/