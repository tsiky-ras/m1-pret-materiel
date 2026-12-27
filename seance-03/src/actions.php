<?php
// GET /
function action_accueil(): void
{
    vue('accueil', [], 'Accueil');
}

// GET /equipements
function action_liste(): void
{
    $q = trim(champ($_GET, 'q'));

    $stmt = connecter()->prepare('SELECT * FROM equipements WHERE designation LIKE :q ORDER BY reference');
    $stmt->execute(['q' => '%' . $q . '%']);

    vue('liste', ['q' => $q, 'equipements' => $stmt->fetchAll()], 'Équipements');
}

// GET /equipements/{id}
function action_detail(int $id): void
{
    afficher_fiche($id, date('Y-m-d'), []);
}

// GET /prets/nouveau
function action_formulaire(): void
{
    $saisie = [
        'emprunteur'  => '',
        'email'       => '',
        'equipement'  => (int) (champ($_GET, 'equipement')),
        'date_sortie' => '',
        'date_retour' => '',
        'remarques'   => '',
    ];

    afficher_formulaire($saisie, []);
}

// POST /prets/nouveau
function action_enregistrer(): void
{
    $saisie = [
        'emprunteur'  => trim(champ($_POST, 'emprunteur')),
        'email'       => trim(champ($_POST, 'email')),
        'equipement'  => (int) (champ($_POST, 'equipement')),
        'date_sortie' => champ($_POST, 'date_sortie'),
        'date_retour' => champ($_POST, 'date_retour'),
        'remarques'   => trim(champ($_POST, 'remarques')),
    ];
    $pdo = connecter();
    $erreurs = [];

    if ($saisie['emprunteur'] === '') {
        $erreurs[] = 'Le nom est obligatoire.';
    }
    if (!filter_var($saisie['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }
    if ($saisie['date_sortie'] === '' || $saisie['date_retour'] === '') {
        $erreurs[] = 'Les deux dates sont obligatoires.';
    } elseif ($saisie['date_retour'] < $saisie['date_sortie']) {
        $erreurs[] = 'Le retour prévu ne peut pas être avant la sortie.';
    }

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM equipements WHERE id = ? AND etat = 'Disponible'");
    $stmt->execute([$saisie['equipement']]);
    if ($stmt->fetchColumn() == 0) {
        $erreurs[] = "Cet équipement n'est pas disponible.";
    }

    if (count($erreurs) > 0) {
        afficher_formulaire($saisie, $erreurs);
        return;
    }

    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare('INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                               VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $saisie['equipement'],
            $saisie['emprunteur'],
            $saisie['email'],
            $saisie['date_sortie'],
            $saisie['date_retour'],
            $saisie['remarques'],
        ]);

        $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?");
        $stmt->execute([$saisie['equipement']]);

        $pdo->commit();
    } catch (PDOException $ex) {
        $pdo->rollBack();
        throw $ex;
    }

    rediriger('/equipements/' . $saisie['equipement']);
}

// POST /prets/{id}/retour : $id est le numéro du prêt, pas de l'équipement
function action_retour(int $id): void
{
    $pdo = connecter();

    $stmt = $pdo->prepare('SELECT * FROM prets WHERE id = ?');
    $stmt->execute([$id]);
    $pret = $stmt->fetch();

    if ($pret === false) {
        erreur(404, 'Prêt introuvable.');
    }
    if ($pret['date_retour_effective'] !== null) {
        erreur(409, 'Ce prêt est déjà rendu.');
    }

    $date_retour = champ($_POST, 'date_retour');
    $erreurs = [];

    if ($date_retour === '') {
        $erreurs[] = 'La date de retour est obligatoire.';
    } elseif ($date_retour < $pret['date_sortie']) {
        $erreurs[] = 'Le retour ne peut pas être avant la sortie.';
    }

    if (count($erreurs) > 0) {
        afficher_fiche($pret['equipement_id'], $date_retour, $erreurs);
        return;
    }

    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare('UPDATE prets SET date_retour_effective = ? WHERE id = ?');
        $stmt->execute([$date_retour, $id]);

        $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ?");
        $stmt->execute([$pret['equipement_id']]);

        $pdo->commit();
    } catch (PDOException $ex) {
        $pdo->rollBack();
        throw $ex;
    }

    rediriger('/equipements/' . $pret['equipement_id']);
}

// Affiche la fiche, avec les erreurs éventuelles du formulaire de retour
function afficher_fiche(int $id, string $date_retour, array $erreurs): void
{
    $pdo = connecter();

    $stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
    $stmt->execute([$id]);
    $equipement = $stmt->fetch();

    if ($equipement === false) {
        erreur(404, 'Équipement introuvable.');
    }

    $stmt = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC');
    $stmt->execute([$id]);
    $prets = $stmt->fetchAll();

    $pret_en_cours = null;
    foreach ($prets as $pret) {
        if ($pret['date_retour_effective'] === null) {
            $pret_en_cours = $pret;
            break;
        }
    }

    vue('detail', [
        'equipement'    => $equipement,
        'prets'         => $prets,
        'pret_en_cours' => $pret_en_cours,
        'date_retour'   => $date_retour,
        'erreurs'       => $erreurs,
    ], "Détails de l'équipement");
}

// Affiche le formulaire de prêt, vide ou avec les valeurs déjà saisies
function afficher_formulaire(array $saisie, array $erreurs): void
{
    $stmt = connecter()->prepare('SELECT id, reference, designation FROM equipements WHERE etat = ? ORDER BY reference');
    $stmt->execute(['Disponible']);
    $equipements = $stmt->fetchAll();

    vue('formulaire', [
        'saisie'      => $saisie,
        'erreurs'     => $erreurs,
        'equipements' => $equipements,
    ], 'Nouveau prêt');
}
