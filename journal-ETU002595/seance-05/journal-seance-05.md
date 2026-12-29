# Journal de la séance 5 : Flight PHP

| | |
|---|---|
| **Numéro ETU** | ETU002595 |
| **Nom et prénom** | RASAMOELINA Tsiky Nomena |
| **Date** | 29/12/26 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/tsiky-ras/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal-ETU002595/seance-05/journal-seance-05.md` |
| **Dernier commit** |  |
| **Système et version de PHP** | macOS, PHP 8.6.1  |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☑ | ☐ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☑ | ☐ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☑ | ☐ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☑ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☑ | ☐ | ☐ |

Rappelez les trois éléments de code écrits à la main que vous aviez notés à la fin de la séance 4.
1. Le chargeur automatique (`app/autoload.php`)
2. Le routeur (`app/Core/Router.php`)
3. La validation du formulaire (`Pret::valider()`)

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 20:20 | 1 | Installation de Flight 3.19.6 avec Composer, association de `App\` au dossier `app/` dans `composer.json`, `composer dump-autoload`, remplacement de `app/autoload.php` par `vendor/autoload.php` | | |
| 20:45 | 2 | Démarrage avec `Flight::start()`, trois routes Flight, suppression de `Router`, `Request` et `Controller`, contrôleurs en classes simples | Erreur 500 : `detail(int $id)` recevait du texte | Déclarer `string $id` et convertir avec `(int) $id` |
| 21:15 | 3 | Fonctions d'aide `afficher()` et `erreur()`, migration des trois contrôleurs, routes des prêts, page 404 avec `Flight::map('notFound')`, redirections avec `Flight::redirect()` (303, contre 302 en séance 4) | | |
| | 4 | Tableau de comparaison entre le code de la séance 4 et Flight, puis conclusion | | |
| 21:45 | 5 | Lecture de `Route.php`, `Router.php` et `Engine.php`, tests avec `curl -i` du 405 et de la redirection | | |
| 21:50 | 6 | Défi A : création de `ApiController`, routes `GET /api/equipements` et `GET /api/equipements/@id`, erreur 404 en JSON | | |

### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> Réponse : `composer.lock` contient la liste exacte des bibliothèques installées, y compris les dépendances des dépendances, avec leur version précise et leur origine. `composer.json` indique seulement une plage de versions acceptées : par exemple, `^3.19` pour Flight accepte toute version à partir de 3.19 et avant 4.0.
> On versionne `composer.lock` pour que tout le monde installe exactement les mêmes versions.
> `composer install` installe les versions inscrites dans `composer.lock`, sans le modifier. Si ce fichier n'existe pas, Composer choisit les versions d'après `composer.json` et le crée.
> `composer update` cherche les versions les plus récentes autorisées par `composer.json`, les installe et met à jour `composer.lock`.

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> Réponse : C'est Flight qui crée l'objet contrôleur. Dans `routes.php`, on donne seulement le nom de la classe et celui de la méthode.
> Si la méthode déclare `int $id`, `GET /equipements/2` renvoie une erreur 500 avec ce message :
> `App\Controllers\EquipementController::detail(): Argument #1 ($id) must be of type int, string given, called in .../vendor/flightphp/core/flight/core/Dispatcher.php on line 344`
> Explication : l'identifiant est extrait de l'URL, donc Flight le transmet sous forme de texte (`"2"`). D'habitude, PHP convertit `"2"` en `2`, mais `Dispatcher.php` commence par `declare(strict_types=1)`. Comme c'est ce fichier qui appelle la méthode, PHP refuse la conversion et lance une `TypeError`. Le motif `\d+` vérifie que la valeur ne contient que des chiffres, mais ne change pas son type.
> Correction : déclarer `string $id` et convertir dans la méthode avec `(int) $id`. Le routeur de la séance 4 n'avait pas ce problème, car il convertissait les paramètres avec `intval`.

**Partie 4 : quelle conclusion tirez-vous du tableau de comparaison : fonctions prises en charge par le micro-framework, et éléments restant à votre charge ?**

| Fonction | Séance 4 (code écrit par moi) | Séance 5 (Flight) | Lignes supprimées (estimation) |
|---|---|---|---|
| Lecture de la méthode et du chemin | `Request::methode()` et `Request::chemin()` | Lus par Flight, `Flight::request()->url` pour le menu | 9 |
| Correspondance des routes | `Router::repartir()` : boucle et `preg_match` | `Flight::route()` | 25 |
| Paramètres d'URL | `(\d+)`, puis `intval` dans le routeur | `@id:\d+`, puis `(int) $id` dans le contrôleur | 2 |
| Lecture de GET et POST | `Request::get()` et `Request::post()` | `Flight::request()->query` et `->data` | 9 |
| Rendu des vues | `Controller::vue()` : `extract`, `ob_start`, `require` | `Flight::render()`, appelé par `afficher()` | 10 (5 réécrites) |
| Réponses 404 et 405 | Fin de `Router::repartir()` | `Flight::map('notFound')` pour la 404, 405 automatique | 5 (3 réécrites) |
| Redirection | `Controller::rediriger()` : `header` et `exit`, code 302 | `Flight::redirect()`, code 303 | 5 |
| Chargement des classes | `app/autoload.php` | `vendor/autoload.php`, généré par Composer et non par Flight | 12 |
| **Total** | | | **environ 77** |

> Réponse : Avec Flight, je n'ai plus besoin d'écrire le code qui lit la requête, trouve la bonne route, récupère les paramètres de l'URL, affiche les vues, gère les erreurs 404 et 405 et fait les redirections. Le chargement des classes est fait par Composer. J'ai pu supprimer environ 77 lignes.
> Par contre, je dois toujours écrire tout ce qui concerne le prêt de matériel : les modèles avec le SQL, la validation du formulaire, les règles comme la durée maximale de 14 jours, et les gabarits. Je n'ai pas eu à modifier les modèles, car ils ne dépendent pas du routeur.

**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

> Réponse : Les deux routeurs renvoient 405 pour `GET /prets/3/retour`, mais le mien affichait ma page d'erreur, alors que Flight affiche un texte brut en anglais et ajoute l'en-tête `Allow: POST, OPTIONS`. Pour la redirection, Flight utilise le code 303, alors que la séance 4 renvoyait 302. J'ai aussi vu que Flight ne tient pas compte des majuscules : `/EQUIPEMENTS` fonctionne, alors que mon routeur renvoyait 404.
> La documentation explique comment utiliser Flight. Le code source montre ce qu'il fait vraiment et à quel endroit, par exemple le code 303 par défaut. Cela aide à comprendre un comportement inattendu ou un message d'erreur.

---

## 3. Vérifications des routes avec Flight

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200, page d'accueil | Oui |
| `GET /equipements/2` | 200, fiche de l'ordinateur portable PC-014 | Oui |
| `GET /equipements/abc` | 404, « Page introuvable. » | Oui |
| `GET /equipements/999` | 404, « Équipement introuvable. » | Oui |
| `POST /prets/nouveau` avec des données invalides | 200, formulaire réaffiché avec la liste des erreurs | Oui |
| `POST /prets/nouveau` avec des données valides (code de redirection) | 303 vers `/equipements/2` | Oui, mais le code était 302 en séance 4 |
| `GET /prets/3/retour` (route déclarée en POST seulement) | 405, texte brut de Flight : `Method Not Allowed. Allowed Methods are: POST, OPTIONS` | Oui, même code qu'en séance 4, mais sans la mise en page |
| `php tests/modeles.php` | 15 vérifications OK, « Tous les tests sont réussis. » | Oui |

---

## 4. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** : dans `net/Route.php`, ligne 156. Flight remplace `@id:[0-9]+` par `(?P<id>[0-9]+)`, puis compare l'URL avec `preg_match`, comme mon routeur.
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** : 405. Flight trouve la bonne URL, mais pas la bonne méthode. Il le décide dans `Engine.php`, ligne 702, et le code 405 est écrit à la ligne 917.
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** : 303, écrit dans `Engine.php`, ligne 928. En séance 4, j'avais 302, le code par défaut de PHP.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** :
- **Réponse retenue (résumé)** :
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 2

- **Partie / niveau** :
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** :
- **Réponse retenue (résumé)** :
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A
- **Démarche suivie** : Créer le fichier contrôleur ApiController.php. Demander à IA la fonction dans Flight pour convertir des données en tableau json.
- **Résultat** (captures dans `journal/seance-05/captures/`) :
- **Limites constatées** : L'API permet seulement de lire les équipements, pas d'enregistrer un prêt. La recherche ne marche pas : `/api/equipements?q=ordi` renvoie toute la liste. `/api/equipements/2abc` renvoie l'équipement 2, car `(int) "2abc"` donne 2. Une adresse inconnue comme `/api/inconnu` renvoie une page HTML et pas du JSON.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Apport de Composer à un projet PHP**

> Composer installe les bibliothèques dont le projet a besoin, comme Flight, avec leurs dépendances. Il charge aussi les classes automatiquement : je n'ai plus besoin de mon fichier `app/autoload.php`.

**2. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**

> On versionne `composer.lock` pour que tout le monde puisse installer les mêmes versions. On ne versionne pas `vendor/`, car `composer install` peut le recréer et ce n'est pas du code que j'ai écrit.

**3. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

> Dans `routes.php`, je déclare une route avec une adresse, une classe et une méthode. Quand `Flight::start()` est appelé, Flight cherche la route qui correspond à la requête. Ensuite, il crée lui-même le contrôleur et appelle la méthode avec les paramètres de l'URL.

**4. Un comportement de Flight qui a différé de votre routeur de la séance 4**

> Après l'enregistrement d'un prêt, Flight redirige avec le code 303, alors que mon routeur utilisait le code 302.

**5. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

> Les modèles, avec les requêtes SQL, et la validation du formulaire, par exemple la règle des 14 jours maximum pour un prêt.

**6. Une raison d'utiliser un micro-framework et une raison de s'en passer**

> Un micro-framework évite de réécrire le code de base, comme le routeur. Par contre, on dépend de ses choix et il faut apprendre comment il fonctionne : pour une toute petite application, on peut s'en passer.

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Résultat de l'installation de Docker (pour la séance 6)** :
  1. `docker --version` : Docker version 29.4.1, build 055a478
  2. `docker compose version` : Docker Compose version v5.1.3
  3.
- **Question à poser en début de séance 6** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☑ | ☐ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | ☐ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☐ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☐ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [ ] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-05/` du dépôt public
- [ ] Captures dans `journal/seance-05/captures/`
- [ ] Sources placées dans `seance-05/`, commits poussés
- [ ] Tag `seance-05` créé et poussé
