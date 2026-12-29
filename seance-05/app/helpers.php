<?php
// Chemin demandé, sans la requête (?q=...) ni la barre finale
function chemin_courant(): string
{
    $chemin = parse_url(Flight::request()->url, PHP_URL_PATH) ?: '/';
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

// Affiche une page d'erreur avec son code HTTP, puis arrête le script
function erreur(int $code, string $message): never
{
    Flight::response()->status($code);
    afficher('erreur', ['code' => $code, 'message' => $message], 'Erreur ' . $code);
    Flight::stop();  
    exit;            
}


function afficher(string $gabarit, array $donnees = [], string $titre = ''): void
{
    Flight::render($gabarit, $donnees, 'contenu');   // stocké dans $contenu, pas affiché
    Flight::render('layout', ['titre' => $titre]);   // affiche la page complète
}
