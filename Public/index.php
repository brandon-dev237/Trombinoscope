<?php

// 🔹 Démarrage session (utile pour login plus tard)
session_start();

// 🔹 Chargement des controllers
require_once '../controllers/HomeController.php';
require_once '../controllers/AdminController.php';
require_once '../controllers/PromotionController.php';
require_once '../controllers/AuthController.php'; // si tu en as un

// 🔹 Récupération de la page demandée
$page = $_GET['page'] ?? 'home';

// 🔹 Routing (le cœur du MVC)
switch ($page) {

    case 'home':
        (new HomeController())->index();
        break;

    case 'promotion':
        (new PromotionController())->index();
        break;

    case 'admin':
        (new AdminController())->index();
        break;

    case 'connexion':
        (new AuthController())->login();
        break;

    default:
        http_response_code(404);
        echo "<h1>404 - Page introuvable</h1>";
        break;
}
