<?php
namespace App\Models;

use App\Core\Database;

class Equipement
{
    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public static function tous(string $rechercher = ''): array
    {
        if ($rechercher === '') {
            return Database::connexion()
                ->query('SELECT * FROM equipements ORDER BY reference')
                ->fetchAll();
        }

        $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE reference LIKE :rechercher OR designation LIKE :rechercher ORDER BY reference');
        $stmt->execute([':rechercher' => '%' . $rechercher . '%']);
        return $stmt->fetchAll();
    }

    public static function disponible(): array
    {
        return Database::connexion()
            ->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference")
            ->fetchAll();  
    }

    public static function estDisponible(int $id): bool
    {
        $equipement = self::trouver($id);
        return $equipement !== false && $equipement['etat'] === 'Disponible';
    }

    public static function decompte(): int
    {
        return Database::connexion()
            ->query('SELECT COUNT(*) FROM equipements GROUP BY etat')
            ->fetchColumn();
    }
}
