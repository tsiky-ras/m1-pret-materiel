# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** | ETU002595 |
| **Nom et prénom** | RASAMOELINA Tsiky Nomena |
| **Date** | 26/12/26 |
| **Durée réelle** | |
| **Dépôt public** |https://github.com/tsiky-ras/m1-pret-materiel.git|
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | |
| **Système et version de PHP** | macOS, PHP 8.6.1  |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☑ | ☐ | ☐ |
| Écrire une expression régulière simple | ☐ | ☑ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☑ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☑ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☑ | ☐ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.
> Le code était dispérsé


---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 20:30 | 1 | Configuration, connexion unique, `chemin_courant()` et `index.php` | `/equipements/` gardait sa barre finale | Utiliser `rtrim` et appeler `chemin_courant()` dans `index.php` |
| 21:30 | 2 | Routes, routeur `repartir()` et actions provisoires | |
| 18:00 | 3 | Migration des pages : actions, gabarits, `layout.php` et `vue()` | `css/` et `js/` inaccessibles, car hors de `public/` | Dossiers déplacés dans `public/` et liens avec `url()` |
| 18:45 | 4 | Test des neuf requêtes du routeur avec `curl` | Choisir le code pour un prêt déjà rendu | Code 409 : le prêt existe, mais il est déjà rendu |
| 18:55 | 5 | Base placée dans `public/`, puis remise dans `data/` | La base était téléchargeable (code 200) | Garder la base hors de `public/` (code 404) |
| | 6 | | | |

### Observations de la partie 1 : adresses visitées

Serveur lancé depuis `seance-03/` avec `php -S localhost:8000 -t public`.

| Adresse visitée | Méthode | URI | Chemin | Requête | Code HTTP |
|---|---|---|---|---|---|
| `/` | GET | `/` | `/` | vide | 200 |
| `/equipements` | GET | `/equipements` | `/equipements` | vide | 200 |
| `/equipements/3?q=cam` | GET | `/equipements/3?q=cam` | `/equipements/3` | `q=cam` | 200 |
| `/n-importe-quoi` | GET | `/n-importe-quoi` | `/n-importe-quoi` | vide | 200 |

- **Ce qui change** : l'URI et le chemin, à chaque adresse. La requête n'est remplie que pour `/equipements/3?q=cam` : l'URI contient alors `?q=cam`, mais pas le chemin.
- **Ce qui reste identique** : la méthode (GET), le code 200, le type de contenu (`text/plain`) et le fichier exécuté, `public/index.php`.
- **Constat** : `/n-importe-quoi` répond 200 et non 404, car aucun routeur ne vérifie encore si l'adresse existe.

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : La différence avant et après le trim pour /equipements et /equipements/ c'est qu'avant les deux n'avaient pas le même chemin qui était pour chacun /equipements et /equipements/. Mais maintenant pour les deux, on a /equipements.
> public/ est passé en racine pour que le navigateur n'ait accès qu'à index.php. Contrairement à la séance 2, où on appelait les fichiers directement dans l'URL, maintenant toutes les requêtes passent par public/index.php. C'est pour restreindre l'accès au code et aux données.

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse :

> 404 et 405 n'indiquent pas le même problème. 404 : l'adresse n'existe pas (/equipements/abc). 405 : l'adresse existe, mais pas avec cette méthode (POST /equipements). On sait ainsi s'il faut corriger l'adresse ou la méthode.

> La conversion en entiers est nécessaire car preg_match renvoie toujours du texte ("3"), alors que les actions attendent un entier (int $id). En le faisant dans le routeur, on l'écrit une seule fois, et toutes les actions reçoivent directement un entier.

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : Un seul fichier PHP est accessible directement : public/index.php. Chaque ancienne page contenait le chargement de db.php, l'appel à connecter() et l'inclusion de l'en-tête et du pied de page. Le choix de la couleur du badge était aussi répété dans la liste et la fiche. Tout cela est maintenant écrit une seule fois, dans index.php, layout.php et classe_etat().

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : Les fichiers de configuration, les mots de passe et les bases de données doivent rester hors de `public/`. Dans `public/`, on ne met que `index.php`, le CSS et le JavaScript.

---

## 3. Tests du routeur (partie 4)

| Test | Code attendu | Code obtenu | Justification |
|---|---|---|---|
| `GET /` | 200 | 200 | Page d'accueil |
| `GET /equipements/` | 200 | 200 | `rtrim` enlève la barre finale : même page que `/equipements` |
| `GET /equipements/3?q=x` | 200 | 200 | `parse_url` ignore `?q=x` : fiche de l'équipement 3 |
| `GET /equipements/999` | 404 | 404 | La route existe, mais pas l'équipement |
| `GET /equipements/abc` | 404 | 404 | `(\d+)` n'accepte que des chiffres : aucune route |
| `POST /equipements` | 405 | 405 | L'adresse existe, mais seulement en GET |
| `GET /prets/3/retour` | 405 | 405 | L'adresse existe, mais seulement en POST |
| `POST /prets/3/retour` (prêt déjà rendu) | 409 | 409 | Le prêt existe, mais il est déjà rendu : rien n'est modifié |
| `GET /index.php` | 404 | 404 | Aucune route ne correspond à `/index.php` |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : `http://localhost:8000/pret-materiel.sqlite` (nom de ma base) : code 200, le fichier complet est téléchargé.
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : 404 pour les trois adresses (base testée : `/data/pret-materiel.sqlite`).
- **Explication du risque** : n'importe qui peut télécharger la base et lire les noms et les e-mails des emprunteurs, sans passer par l'application.
- **Règle d'architecture retenue** : `public/` ne contient que ce que le navigateur doit recevoir.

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

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-03/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> 

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> 

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> 

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> 

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> 

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> 

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois limites de mon code actuel (pour la séance 4)** :
  1.
  2.
  3.
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [ ] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-03/` du dépôt public
- [ ] Captures dans `journal/seance-03/captures/`
- [ ] Sources placées dans `seance-03/`, commits poussés
- [ ] Tag `seance-03` créé et poussé
