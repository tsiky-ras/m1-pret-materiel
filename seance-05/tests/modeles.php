<?php
// 1. Base temporaire, définie AVANT la configuration
define('DB_FILE', tempnam(sys_get_temp_dir(), 'pret'));

require __DIR__ . '/../config/config.php';
require __DIR__ . '/../vendor/autoload.php'; 

use App\Core\Database;
use App\Models\Equipement;
use App\Models\Pret;

// Supprime la base temporaire à la fin, même après une erreur
register_shutdown_function(fn() => unlink(DB_FILE));

// 2. Création des tables et des données de départ
Database::connexion()->exec(file_get_contents(RACINE . '/schema.sql'));

// 3. Fonction de vérification
$echecs = 0;

function verifier(bool $condition, string $message): void
{
    global $echecs;
    if (!$condition) {
        $echecs++;
    }
    echo ($condition ? 'OK    ' : 'ÉCHEC ') . $message . "\n";
}

// 4. Équipements
verifier(count(Equipement::tous()) === 4, 'tous() sans recherche renvoie les 4 équipements');

$resultat = Equipement::tous('PC-014');
verifier(count($resultat) === 1 && $resultat[0]['reference'] === 'PC-014', 'tous() avec recherche renvoie seulement PC-014');

verifier(Equipement::trouver(1) !== false, 'trouver() renvoie un équipement existant');
verifier(Equipement::trouver(999) === false, 'trouver() renvoie false si l\'équipement n\'existe pas');

$etats = array_unique(array_column(Equipement::disponible(), 'etat'));
verifier($etats === ['Disponible'], 'disponible() ne renvoie que des équipements disponibles');

// 5. Validation : l'équipement 1 est disponible, le 2 est déjà prêté
$valeurs = [
    'emprunteur'  => 'Test',
    'email'       => 'test@example.com',
    'equipement'  => 1,
    'date_sortie' => '2026-12-28',
    'date_retour' => '2026-12-30',
    'remarques'   => '',
];

verifier(Pret::valider($valeurs) === [], 'valider() accepte un prêt correct');
verifier(
    Pret::valider(['email' => 'faux'] + $valeurs) === ["L'adresse e-mail n'est pas valide."],
    'valider() refuse un e-mail invalide'
);
verifier(
    Pret::valider(['equipement' => 2] + $valeurs) === ["Cet équipement n'est pas disponible."],
    'valider() refuse un équipement déjà prêté'
);
verifier(
    Pret::valider(['date_retour' => '2027-01-11'] + $valeurs) === [],
    'valider() accepte un prêt de 14 jours'
);
verifier(
    Pret::valider(['date_retour' => '2027-01-12'] + $valeurs) === ['La durée maximale du prêt est de 14 jours.'],
    'valider() refuse un prêt de 15 jours'
);
// Le prêt 3 (Hery) n'est pas rendu, son retour est prévu le 2026-12-20
verifier(Pret::enRetard('2026-12-20') === [], 'enRetard() ne compte pas un prêt à rendre le jour même');
verifier(array_column(Pret::enRetard('2026-12-21'), 'id') === [3], 'enRetard() trouve le prêt non rendu et dépassé, pas les prêts rendus');

// 6. Prêt puis retour
Pret::enregistrer($valeurs);
$id = (int) Database::connexion()->lastInsertId();
verifier(Equipement::trouver(1)['etat'] === 'Prêté', 'enregistrer() passe l\'équipement à « Prêté »');

Pret::rendre($id, '2026-12-29');
verifier(Equipement::trouver(1)['etat'] === 'Disponible', 'rendre() remet l\'équipement à « Disponible »');
verifier(Pret::trouver($id)['date_retour_effective'] === '2026-12-29', 'rendre() enregistre la date de retour');

// 7. Bilan
echo $echecs === 0 ? "\nTous les tests sont réussis.\n" : "\n$echecs test(s) en échec.\n";
exit($echecs === 0 ? 0 : 1);