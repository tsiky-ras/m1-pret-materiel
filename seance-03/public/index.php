<?php
require_once __DIR__ . '/../src/helpers.php';

header('Content-Type: text/plain; charset=UTF-8');

echo 'Méthode : ' . $_SERVER['REQUEST_METHOD'] . "\n";
echo 'URI      : ' . $_SERVER['REQUEST_URI'] . "\n";
echo 'Chemin   : ' . chemin_courant() . "\n";
echo 'Requête  : ' . ($_SERVER['QUERY_STRING'] ?? '') . "\n";