<?php
require_once __DIR__ . '/../src/config.php';
require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/actions.php';
require_once __DIR__ . '/../src/router.php';

// Exécutée à la fin de chaque requête, même après un exit
register_shutdown_function('journaliser');

$routes = require __DIR__ . '/../src/routes.php';

repartir($_SERVER['REQUEST_METHOD'], chemin_courant(), $routes);
?>