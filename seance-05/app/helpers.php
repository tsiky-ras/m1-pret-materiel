<?php
// Chemin demandé, sans la requête (?q=...) ni la barre finale
function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

// Échappe un texte avant affichage dans une page HTML
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

// Lit un champ de $_GET ou $_POST : chaîne vide s'il est absent ou si c'est un tableau
function champ(array $source, string $nom): string
{
    $valeur = $source[$nom] ?? '';
    return is_string($valeur) ? $valeur : '';
}

// Construit une adresse de l'application à partir de la racine du site
function url(string $chemin): string
{
    return '/' . ltrim($chemin, '/');
}

// Classe Bootstrap du badge selon l'état de l'équipement
function classe_etat(string $etat): string
{
    return match ($etat) {
        'Disponible' => 'bg-success',
        'Prêté'      => 'bg-warning text-dark',
        default      => 'bg-danger',
    };
}

// Ajoute une ligne au journal d'accès : date, méthode, chemin, code de réponse
function journaliser(): void
{
    $ligne = date('c') . ' ' . $_SERVER['REQUEST_METHOD'] . ' ' . chemin_courant() . ' ' . http_response_code() . "\n";
    file_put_contents(LOG_FILE, $ligne, FILE_APPEND | LOCK_EX);
}

// Construit une page complète : le gabarit, puis la mise en page autour
function page(string $gabarit, array $donnees = [], string $titre = ''): string
{
    $contenu = Flight::view()->fetch($gabarit, $donnees);
    return Flight::view()->fetch('layout', ['contenu' => $contenu, 'titre' => $titre]);
}

// Affiche une page
function vue(string $gabarit, array $donnees = [], string $titre = ''): void
{
    echo page($gabarit, $donnees, $titre);
}

// Affiche une page d'erreur avec son code HTTP, puis arrête le script
function erreur(int $code, string $message): never
{
    Flight::halt($code, page('erreur', ['code' => $code, 'message' => $message], 'Erreur ' . $code));
    exit;
}

// Redirige vers une adresse de l'application, puis arrête le script
function rediriger(string $chemin): never
{
    Flight::redirect(url($chemin));
    Flight::stop();
    exit;
}
