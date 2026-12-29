<?php
namespace App\Core;

class Request
{
    public function methode(): string
    {
        return $_SERVER['REQUEST_METHOD'];
    }

    public function chemin(): string
    {
        return chemin_courant();
    }

    public function get(string $cle): string
    {
        return trim(champ($_GET, $cle));
    }

    public function post(string $cle): string
    {
        return trim(champ($_POST, $cle));
    }
}