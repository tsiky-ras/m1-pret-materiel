<?php
namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use App\Core\Controller;

class PretController extends Controller
{
    public function formulaire(): void
    {
        $this->afficherFormulaire([
            'emprunteur'  => '',
            'email'       => '',
            'equipement'  => (int) $this->request->get('equipement'),
            'date_sortie' => '',
            'date_retour' => '',
            'remarques'   => '',
        ], []);
    }

    public function retards(): void
    {
        $this->vue('retards', ['prets' => Pret::enRetard()], 'Prêts en retard');
    }

    public function enregistrer(): void
    {
        $valeurs = [
            'emprunteur'  => $this->request->post('emprunteur'),
            'email'       => $this->request->post('email'),
            'equipement'  => (int) $this->request->post('equipement'),
            'date_sortie' => $this->request->post('date_sortie'),
            'date_retour' => $this->request->post('date_retour'),
            'remarques'   => $this->request->post('remarques'),
        ];

        $erreurs = Pret::valider($valeurs);
        if (count($erreurs) > 0) {
            $this->afficherFormulaire($valeurs, $erreurs);
            return;
        }

        Pret::enregistrer($valeurs);
        $this->rediriger('/equipements/' . $valeurs['equipement']);
    }

    public function retour(int $id): void
    {
        $pret = Pret::trouver($id);
        if ($pret === false) {
            $this->erreur(404, 'Prêt introuvable.');
        }
        if ($pret['date_retour_effective'] !== null) {
            $this->erreur(409, 'Ce prêt est déjà rendu.');
        }

        $date = $this->request->post('date_retour');
        $erreurs = Pret::validerRetour($pret, $date);
        if (count($erreurs) > 0) {
            $fiche = new EquipementController($this->request);
            $fiche->afficherFiche($pret['equipement_id'], $date, $erreurs);
            return;        
        }

        Pret::rendre($id, $date);
        $this->rediriger('/equipements/' . $pret['equipement_id']);
    }

    private function afficherFormulaire(array $saisie, array $erreurs): void
    {
        $this->vue('formulaire', [
            'saisie'      => $saisie,
            'erreurs'     => $erreurs,
            'equipements' => Equipement::disponible(),
        ], 'Nouveau prêt');
    }
}
?>