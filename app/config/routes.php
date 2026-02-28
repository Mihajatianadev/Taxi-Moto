<?php

use app\controllers\ProductController;
use app\controllers\CourseController;
use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;

/** @var Engine $app */
/** @var Router $router */

$router->group('', function (Router $router) use ($app) {

    $router->get('/', function () use ($app) {
        $controller = new CourseController($app);
        $controller->showForm();
    });
    // Fallback sans mod_rewrite : /index.php
    $router->get('/index.php', function () use ($app) {
        $controller = new CourseController($app);
        $controller->showForm();
    });

    // Affichage du formulaire de création de course
    $router->get('/course/nouvelle', function () use ($app) {
        $controller = new CourseController($app);
        $controller->showForm();
    });
    // Fallback sans mod_rewrite : /index.php/course/nouvelle
    $router->get('/index.php/course/nouvelle', function () use ($app) {
        $controller = new CourseController($app);
        $controller->showForm();
    });

    // Traitement de la soumission du formulaire
    $router->post('/course/nouvelle', function () use ($app) {
        $controller = new CourseController($app);
        $controller->createCourse();
    });
    // Fallback sans mod_rewrite : /index.php/course/nouvelle
    $router->post('/index.php/course/nouvelle', function () use ($app) {
        $controller = new CourseController($app);
        $controller->createCourse();
    });

    // Ajouter un conducteur
    $router->get('/course/ajouter-conducteur', function () use ($app) {
        $controller = new CourseController($app);
        $controller->showAddConducteur();
    });
    $router->post('/course/ajouter-conducteur', function () use ($app) {
        $controller = new CourseController($app);
        $controller->saveConducteur();
    });
    // Fallback index.php
    $router->get('/index.php/course/ajouter-conducteur', function () use ($app) {
        $controller = new CourseController($app);
        $controller->showAddConducteur();
    });
    $router->post('/index.php/course/ajouter-conducteur', function () use ($app) {
        $controller = new CourseController($app);
        $controller->saveConducteur();
    });

    // Ajouter une moto
    $router->get('/course/ajouter-moto', function () use ($app) {
        $controller = new CourseController($app);
        $controller->showAddMoto();
    });
    $router->post('/course/ajouter-moto', function () use ($app) {
        $controller = new CourseController($app);
        $controller->saveMoto();
    });
    // Fallback index.php
    $router->get('/index.php/course/ajouter-moto', function () use ($app) {
        $controller = new CourseController($app);
        $controller->showAddMoto();
    });
    $router->post('/index.php/course/ajouter-moto', function () use ($app) {
        $controller = new CourseController($app);
        $controller->saveMoto();
    });

    // Valider / refuser les courses pending
    $router->get('/course/validation', function () use ($app) {
        $controller = new CourseController($app);
        $controller->showValidation();
    });
    $router->post('/course/validation', function () use ($app) {
        $controller = new CourseController($app);
        $controller->processValidation();
    });
    // Fallback index.php
    $router->get('/index.php/course/validation', function () use ($app) {
        $controller = new CourseController($app);
        $controller->showValidation();
    });
    $router->post('/index.php/course/validation', function () use ($app) {
        $controller = new CourseController($app);
        $controller->processValidation();
    });

    // Modifier une course
    $router->get('/course/modifier/@id:[0-9]+', function ($id) use ($app) {
        $controller = new CourseController($app);
        $controller->showEditCourse($id);
    });
    // Fallback index.php
    $router->get('/index.php/course/modifier/@id:[0-9]+', function ($id) use ($app) {
        $controller = new CourseController($app);
        $controller->showEditCourse($id);
    });

    // Bilan financier
    $router->get('/course/bilan', function () use ($app) {
        $controller = new CourseController($app);
        $controller->showBilan();
    });
    // Fallback index.php
    $router->get('/index.php/course/bilan', function () use ($app) {
        $controller = new CourseController($app);
        $controller->showBilan();
    });

    // Bilan par conducteur
    $router->get('/course/bilan-conducteur', function () use ($app) {
        $controller = new CourseController($app);
        $controller->showBilanConducteur();
    });
    // Fallback index.php
    $router->get('/index.php/course/bilan-conducteur', function () use ($app) {
        $controller = new CourseController($app);
        $controller->showBilanConducteur();
    });

    // Paramètres
    $router->get('/course/parametres', function () use ($app) {
        $controller = new CourseController($app);
        $controller->showParametres();
    });
    $router->post('/course/parametres/prix-essence', function () use ($app) {
        $controller = new CourseController($app);
        $controller->updatePrixEssence();
    });
    $router->post('/course/parametres/pourcentage-salaire', function () use ($app) {
        $controller = new CourseController($app);
        $controller->updatePourcentageSalaire();
    });
    $router->post('/course/parametres/pourcentage-entretien', function () use ($app) {
        $controller = new CourseController($app);
        $controller->updatePourcentageEntretien();
    });
    $router->post('/course/parametres/consommation-moto', function () use ($app) {
        $controller = new CourseController($app);
        $controller->updateConsommationMoto();
    });
    // Fallback index.php
    $router->get('/index.php/course/parametres', function () use ($app) {
        $controller = new CourseController($app);
        $controller->showParametres();
    });
    $router->post('/index.php/course/parametres/prix-essence', function () use ($app) {
        $controller = new CourseController($app);
        $controller->updatePrixEssence();
    });
    $router->post('/index.php/course/parametres/pourcentage-salaire', function () use ($app) {
        $controller = new CourseController($app);
        $controller->updatePourcentageSalaire();
    });
    $router->post('/index.php/course/parametres/pourcentage-entretien', function () use ($app) {
        $controller = new CourseController($app);
        $controller->updatePourcentageEntretien();
    });
    $router->post('/index.php/course/parametres/consommation-moto', function () use ($app) {
        $controller = new CourseController($app);
        $controller->updateConsommationMoto();
    });

    $router->get('/produit/@id:[0-9]+', function ($id) use ($app) {
        $controller = new ProductController($app);

        $monProduit = $controller->getProduit($id);

        if ($monProduit) {
            $app->render('produit', ['produit' => $monProduit]);
        } else {
            $app->halt(404, "Produit introuvable");
        }
    });
}, [SecurityHeadersMiddleware::class]);