<?php
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../vendor/autoload.php'; 
require RACINE . '/app/helpers.php';

use App\Core\Request;
use App\Core\Router;

$routeur = new Router(require RACINE . '/config/routes.php');
register_shutdown_function('journaliser');
$routeur->repartir(new Request());
    