<?php
namespace App\Controllers;

class AccueilController
{
    public function index(): void
    {
        vue('accueil', [], 'Accueil');
    }
}
?>