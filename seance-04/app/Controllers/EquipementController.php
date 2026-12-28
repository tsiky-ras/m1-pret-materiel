<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class EquipementController extends Controller
{
    public function liste(): void
    {
        $q = $this->request->get('q');
        $this->vue('liste', ['q' => $q, 'equipements' => Equipement::tous($q)], 'Équipements');
    }

    public function detail(int $id): void
    {
        $this->afficherFiche($id, date('Y-m-d'), []);
    }

    public function afficherFiche(int $id, string $date_retour, array $erreurs): void
    {
        $equipement = Equipement::trouver($id);
        if ($equipement === false) {
            $this->erreur(404, 'Équipement introuvable.');
        }

        $prets = Pret::deEquipement($id);
        $pret_en_cours = null;
        foreach ($prets as $pret) {
            if ($pret['date_retour_effective'] === null) {
                $pret_en_cours = $pret;
                break;
            }
        }

        $this->vue('detail', [
            'equipement'    => $equipement,
            'prets'         => $prets,
            'pret_en_cours' => $pret_en_cours,
            'date_retour'   => $date_retour,
            'erreurs'       => $erreurs,
        ], "Détails de l'équipement");
    }
}
