<?php

use app\controllers\ApiExampleController;
use app\controllers\CooperativeController;
use app\middlewares\SecurityHeadersMiddleware;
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

$router->group('/benefices-et-rentabilite', function (Router $router) {
    $router->get('/journal-list-moto-livreurs', [CooperativeController::class, 'getJournalMotoLivreur']);
    $router->get('/benefice-par-moto', [CooperativeController::class, 'getBeneficeParMoto']);
    $router->get('/benefice-par-jour', [CooperativeController::class, 'getBeneficeParJour']);
    $router->get('/tournees-rentables', [CooperativeController::class, 'getTourneesPlusRentables']);
});

$router->group('/salaire-livreurs', function(Router $router) use ($app) {
    // Affichage du salaire journalier de chaque livreur
    $router->get('/salaires-journaliers', [CooperativeController::class, 'getSalairesJournaliers']);
    // Pourcentages et versements minimums (formulaires + historiques)
    $router->get('/parametres', [CooperativeController::class, 'getParametresSalaires']);
    $router->post('/parametres/taux', [CooperativeController::class, 'postTauxSalaires']);
    $router->post('/parametres/versement-minimum', [CooperativeController::class, 'postVersementMinimum']);
});


// ============================================================
// PARTIE 3 : SAISIE DES TOURNEES
// ============================================================

$router->group('/tournees', function(Router $router) {

    // Afficher le formulaire de saisie.
    $router->get(
        '/nouvelle',
        [CooperativeController::class, 'afficherFormulaireTournee']
    );

    // Enregistrer une nouvelle tournee.
    $router->post(
        '/enregistrer',
        [CooperativeController::class, 'enregistrerTournee']
    );

}, [SecurityHeadersMiddleware::class]);

$router->group('/salaire-livreurs',function(Router $router) use ($app) {
	
});
$router->group('/salaire-livreurs',function(Router $router) use ($app) {
	
});
$router->group('/salaire-livreurs',function(Router $router) use ($app) {
	
});
 


$router->group('/pannes', function (Router $router) {
    $router->get('/nouvelle', [CooperativeController::class, 'afficherFormulairePanne']);
    $router->post('/enregistrer', [CooperativeController::class, 'enregistrerPanne']);
    $router->get('/motos-disponibles', [CooperativeController::class, 'afficherMotosDisponibles']);
    $router->get('/taux-mensuel', [CooperativeController::class, 'afficherTauxPannes']);
}, [SecurityHeadersMiddleware::class]);

$router->group('/salaire-livreurs', function (Router $router) {
    $router->get('/salaires-journaliers', [CooperativeController::class, 'getSalairesJournaliers']);
    $router->get('/parametres', [CooperativeController::class, 'getParametresSalaires']);
    $router->post('/parametres/taux', [CooperativeController::class, 'postTauxSalaires']);
    $router->post('/parametres/versement-minimum', [CooperativeController::class, 'postVersementMinimum']);
}, [SecurityHeadersMiddleware::class]);

$router->group('', function (Router $router) use ($app) {
    $router->get('/', function () use ($app) {
        $app->render('accueil');
    });

    $router->get('/hello-world/@name', function ($name) {
        echo '<h1>Hello world! Oh hey ' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '!</h1>';
    });

    $router->group('/api', function (Router $router) {
        $router->get('/users', [ApiExampleController::class, 'getUsers']);
        $router->get('/users/@id:[0-9]', [ApiExampleController::class, 'getUser']);
        $router->post('/users/@id:[0-9]', [ApiExampleController::class, 'updateUser']);
    });
}, [SecurityHeadersMiddleware::class]);
