<?php

use app\controllers\ApiExampleController;
use app\controllers\TestDonneControler;
use app\middlewares\SecurityHeadersMiddleware;
use app\controllers\CooperativeController;
use flight\Engine;
use flight\net\Router;

/** 
 * @var Router $router 
 * @var Engine $app
 */


Flight::route('GET /test-db', function () {
    try {
        $nom = Flight::db()->query('SELECT DATABASE()')->fetchColumn();
        echo "Connexion réussie à la base : " . htmlspecialchars($nom);
    } catch (PDOException $e) {
        echo "Erreur de connexion : " . htmlspecialchars($e->getMessage());
    }
});

Flight::route('GET /journal-list-moto-livreurs', [CooperativeController::class, 'getJournalMotoLivreur']);


// This wraps all routes in the group with the SecurityHeadersMiddleware
$router->group('', function(Router $router) use ($app) {

	$router->get('/', function() use ($app) {
		$app->render('welcome', [ 'message' => 'You are gonna do great things!' ]);
	});

	$router->get('/hello-world/@name', function($name) {
		echo '<h1>Hello world! Oh hey '.$name.'!</h1>';
	});

	$router->group('/api', function() use ($router) {
		$router->get('/users', [ ApiExampleController::class, 'getUsers' ]);
		$router->get('/users/@id:[0-9]', [ ApiExampleController::class, 'getUser' ]);
		$router->post('/users/@id:[0-9]', [ ApiExampleController::class, 'updateUser' ]);
	});
	
}, [ SecurityHeadersMiddleware::class ]);



