<?php
namespace App\Models;

use App\Core\Database;
use PDOException;

class Pret
{
    private const DURATION_MAX = 14;
    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM prets WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public static function deEquipement(int $id): array
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC');
        $stmt->execute([$id]);
        return $stmt->fetchAll();
    }

    public static function valider(array $valeurs): array
    {
        $erreurs = [];

        if ($valeurs['emprunteur'] === '') {
            $erreurs[] = 'Le nom est obligatoire.';
        }
        if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "L'adresse e-mail n'est pas valide.";
        }
        if ($valeurs['date_sortie'] === '' || $valeurs['date_retour'] === '') {
            $erreurs[] = 'Les deux dates sont obligatoires.';
        } elseif ($valeurs['date_retour'] < $valeurs['date_sortie']) {
            $erreurs[] = 'Le retour prévu ne peut pas être avant la sortie.';
        } elseif (strtotime($valeurs['date_retour']) - strtotime($valeurs['date_sortie']) > self::DURATION_MAX * 24 * 60 * 60) {
            $erreurs[] = 'La durée maximale du prêt est de ' . self::DURATION_MAX . ' jours.';
        }
        if (!Equipement::estDisponible($valeurs['equipement'])) {
            $erreurs[] = "Cet équipement n'est pas disponible.";
        }

        return $erreurs;
    }

    public static function enregistrer(array $valeurs): void
    {
        $pdo = Database::connexion();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                                   VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->execute([
                $valeurs['equipement'],
                $valeurs['emprunteur'],
                $valeurs['email'],
                $valeurs['date_sortie'],
                $valeurs['date_retour'],
                $valeurs['remarques'],
            ]);

            $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?");
            $stmt->execute([$valeurs['equipement']]);

            $pdo->commit();
        } catch (PDOException $ex) {
            $pdo->rollBack();
            throw $ex;
        }
    }

    public static function validerRetour(array $pret, string $date): array
    {
        if ($date === '') {
            return ['La date de retour est obligatoire.'];
        }
        if ($date < $pret['date_sortie']) {
            return ['Le retour ne peut pas être avant la sortie.'];
        }
        return [];
    }

    public static function rendre(int $id, string $date): void
    {
        $pdo = Database::connexion();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('UPDATE prets SET date_retour_effective = ? WHERE id = ?');
            $stmt->execute([$date, $id]);

            $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = (SELECT equipement_id FROM prets WHERE id = ?)");
            $stmt->execute([$id]);

            $pdo->commit();
        } catch (PDOException $ex) {
            $pdo->rollBack();
            throw $ex;
        }
    }
    
    public static function enRetard(?string $date = null): array
    {
        $stmt = Database::connexion()->prepare('SELECT prets.*, equipements.reference, equipements.designation
                                                FROM prets
                                                JOIN equipements ON equipements.id = prets.equipement_id
                                                WHERE prets.date_retour_effective IS NULL AND prets.date_retour_prevue < ?
                                                ORDER BY prets.date_retour_prevue');
        $stmt->execute([$date ?? date('Y-m-d')]);
        return $stmt->fetchAll();
    }
}
