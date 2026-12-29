<?php
namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class EquipementController
{
    public function liste(): void
    {
        $recherche = trim((string) (Flight::request()->query->q ?? ''));
        afficher('liste', ['q' => $recherche, 'equipements' => Equipement::tous($recherche)], 'Équipements');
    }

    public function detail(string $id): void
    {
        $this->afficherFiche((int) $id, date('Y-m-d'), []);
    }

    public function afficherFiche(int $id, string $date_retour, array $erreurs): void
    {
        $equipement = Equipement::trouver($id);
        if ($equipement === false) {
            erreur(404, 'Équipement introuvable.');
        }

        $prets = Pret::deEquipement($id);
        $pret_en_cours = null;
        foreach ($prets as $pret) {
            if ($pret['date_retour_effective'] === null) {
                $pret_en_cours = $pret;
                break;
            }
        }

        afficher('detail', [
            'equipement'    => $equipement,
            'prets'         => $prets,
            'pret_en_cours' => $pret_en_cours,
            'date_retour'   => $date_retour,
            'erreurs'       => $erreurs,
        ], "Détails de l'équipement");
    }
}
