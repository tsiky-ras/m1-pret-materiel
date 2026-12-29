<?php
namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class PretController
{
    public function formulaire(): void
    {
        $this->afficherFormulaire([
            'emprunteur'  => '',
            'email'       => '',
            'equipement'  => (int) Flight::request()->query->equipement,
            'date_sortie' => '',
            'date_retour' => '',
            'remarques'   => '',
        ], []);
    }

    public function retards(): void
    {
        afficher('retards', ['prets' => Pret::enRetard()], 'Prêts en retard');
    }

    public function enregistrer(): void
    {
        $valeurs = [
            'emprunteur'  => trim((string) (Flight::request()->data->emprunteur ?? '')),
            'email'       => trim((string) (Flight::request()->data->email ?? '')),
            'equipement'  => (int) trim((string) (Flight::request()->data->equipement ?? '')),
            'date_sortie' => trim((string) (Flight::request()->data->date_sortie ?? '')),
            'date_retour' => trim((string) (Flight::request()->data->date_retour ?? '')),
            'remarques'   => trim((string) (Flight::request()->data->remarques ?? '')),
        ];

        $erreurs = Pret::valider($valeurs);
        if (count($erreurs) > 0) {
            $this->afficherFormulaire($valeurs, $erreurs);
            return;
        }

        Pret::enregistrer($valeurs);
        Flight::redirect(url('/equipements/' . $valeurs['equipement'])); 
    }

    public function retour(string $id): void
    {
        $id = (int) $id;
        $pret = Pret::trouver($id);
        if ($pret === false) {
            erreur(404, 'Prêt introuvable.');
        }
        if ($pret['date_retour_effective'] !== null) {
            erreur(409, 'Ce prêt est déjà rendu.');
        }

        $date = trim((string) (Flight::request()->data->date_retour ?? ''));
        $erreurs = Pret::validerRetour($pret, $date);
        if (count($erreurs) > 0) {
            $fiche = new EquipementController();
            $fiche->afficherFiche($pret['equipement_id'], $date, $erreurs);
            return;        
        }

        Pret::rendre($id, $date);
        Flight::redirect(url('/equipements/' . $pret['equipement_id']));      // retour()
    }

    private function afficherFormulaire(array $saisie, array $erreurs): void
    {
        afficher('formulaire', [
            'saisie'      => $saisie,
            'erreurs'     => $erreurs,
            'equipements' => Equipement::disponible(),
        ], 'Nouveau prêt');
    }
}
?>