<?php
namespace App\Core;

class Router
{
    public function __construct(private array $routes)
    {
    }

    public function repartir(Request $request): void
    {
        $chemin_connu = false;

        foreach ($this->routes as [$methode, $motif, [$classe, $action]]) {
            if (preg_match($motif, $request->chemin(), $trouve) !== 1) {
                continue;
            }
            $chemin_connu = true;

            if ($methode !== $request->methode()) {
                continue;
            }

            array_shift($trouve);
            $controleur = new $classe($request);
            $controleur->$action(...array_map('intval', $trouve));
            return;
        }

        $controleur = new Controller($request);
        if ($chemin_connu) {
            $controleur->erreur(405, 'Méthode non autorisée pour cette adresse.');
        }
        $controleur->erreur(404, 'Page introuvable.');
    }
}
?>