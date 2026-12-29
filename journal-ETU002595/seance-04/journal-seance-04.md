# Journal de la séance 4 : MVC fait maison

| | |
|---|---|
| **Numéro ETU** | ETU002595 |
| **Nom et prénom** | RASAMOELINA Tsiky Nomena |
| **Date** | 28/12/26 |
| **Durée réelle** | 3h |
| **Dépôt public** | https://github.com/tsiky-ras/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal-ETU002595/seance-04/journal-seance-04.md` |
| **Dernier commit** | 5a4d054 |
| **Système et version de PHP** | macOS, PHP 8.6.1  |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☑ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☑ | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☑ | ☐ |
| Écrire un test automatisé simple | ☐ | ☑ | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☑ | ☐ | ☐ |

Notez aussi lesquelles des trois limites de la séance 3 la séance 4 doit traiter.

La liste des trois limites (section 9 du journal 3) n'a pas été remplie. La comparaison reprend donc les défauts notés dans la section 8, question 6, du même journal.

| Limite de la séance 3 | Traitée en séance 4 ? | Comment |
|---|---|---|
| Le SQL est dans les actions, mélangé à la lecture du formulaire, à la validation et au choix de la page | Oui | Le SQL et la validation passent dans les modèles, les contrôleurs font le lien avec les vues |
| Les fonctions sont globales et `actions.php` grossit à chaque nouvelle page | Oui | Classes, espaces de noms et chargement automatique |
| Le code des actions est difficile à tester : tout est vérifié à la main avec `curl` | En partie | `tests/modeles.php` teste les modèles, mais pas toute l'application |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 10:10 | 1 | Structure des dossiers et classe `Database`, création des méthodes dans Equipements | |
| 10:45 | 2 | Chargeur automatique `autoload.php`, test avec `essai.php` | `init.php` chargeait encore les fichiers de `src/`, absents en séance 4 | Charger `config.php` et `autoload.php`, puis utiliser `Database::connexion()` |
| 11:30 | 3 | Création des classes `Request`, `Controller` et `Router`, puis les trois contrôleurs et le modèle `Pret`. ||
| 13:00 | 4 | Écriture de `tests/modeles.php` : 11 vérifications des modèles sur une base temporaire | `DB_FILE` était défini deux fois : dans le test et dans `config.php` | Dans `config.php`, définir `DB_FILE` seulement s'il n'existe pas encore |
| 18:00 | 5 | Ajout de la règle des 14 jours dans `Pret::valider()` et de deux tests (14 et 15 jours) | | |
| 19:00 | 6 | Ajout de `Pret::enRetard()`, de la page `/prets/retards` et de deux tests | | |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

> Réponse : static devant une méthode signifie qu'on n'a pas besoin de créer un nouvel objet pour appeler la fonction.On l'appelle directement avec le nom de la classe à laquelle elle appartient.
> La connexion est conservée dans une propriété statique afin de l'ouvrir une seule fois par requête HTTP et de la réutiliser dans tous les modèles. Sans cela, chaque appel à Database::connexion() ouvrirait une nouvelle connexion.
>self:: désigne la classe et this l'objet. self:: désigne la classe elle-même : on l'utilise pour les propriétés et méthodes statiques, par exemple self::$pdo. $this-> désigne l'objet courant : on l'utilise pour ses propriétés et méthodes d'instance, par exemple $this->nom.

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> Réponse : PHP appelle le chargeur quand on utilise une classe qui n'est pas encore chargée.
> Si le nom du fichier ne correspond pas à celui de la classe, le chargeur ne trouve pas le fichier et PHP s'arrête avec l'erreur `Class "..." not found`.

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> Réponse : erreur() est publique pour qu'on puisse l'appeler depuis l'extérieur de la classe.
> La validation dans le modèle permet de ne pas dupliquer les règles : s'il y a une modification, on ne modifie qu'un seul fichier.

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Réponse : Les contrôleurs, le routeur, les vues et le JavaScript.
> Les contrôleurs et le routeur ont besoin d'une vraie requête HTTP, et `rediriger()` et `erreur()` arrêtent le script avec `exit`. Les vues et le JavaScript se vérifient dans un navigateur.

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Réponse : Un seul fichier : Pret.php. En séance 2, il fallait aussi modifier un seul fichier, formulaire.php, mais la validation y est mélangée avec le SQL et le HTML. En séance 4, c'est plus facile : on sait tout de suite où changer, et on peut tester la règle sans navigateur.

---

## 3. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| Nombre de vérifications écrites et nombre réussies | 13 écrites, 13 réussies | Oui |
| `grep -rn "Database" app/Controllers app/Views` | Aucune ligne trouvée | Oui |
| `grep -rnE "echo|<html|<div" app/Models` | Aucune ligne trouvée | Oui |
| `grep -rnE "\$_GET|\$_POST" app/Models app/Views` | Aucune ligne trouvée (motif écrit entre guillemets simples) | Oui |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302) | Mêmes codes qu'en séance 3 : 200, 302, 404, 405, et 409 pour un prêt déjà rendu | Oui |

---

## 4. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** : la règle est dans `Pret::valider()`, donc un seul fichier de l'application modifié, `app/Models/Pret.php`. J'ai aussi ajouté deux tests dans `tests/modeles.php`.
- **Même modification dans la séance 2 : fichiers concernés** : un seul aussi, `formulaire.php`, mais il contient en même temps la validation, le SQL et le HTML.
- **Conclusion sur la séparation des responsabilités** : le nombre de fichiers est le même, mais en séance 4 on sait tout de suite où changer, on ne touche ni au contrôleur ni à la vue, et on peut tester la règle sans navigateur.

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

- **Défi choisi** (A, B, C ou D) : page des prêts en retard, `/prets/retards`
- **Démarche suivie** :
  1. Modèle : `Pret::enRetard()` cherche les prêts non rendus dont la date de retour prévue est dépassée.
  2. Contrôleur : `PretController::retards()` appelle le modèle et choisit la vue.
  3. Route `GET /prets/retards`, vue `retards.php` et lien « Retards » dans le menu.
  4. Deux tests dans `tests/modeles.php` : le jour même (pas en retard) et le lendemain (en retard).
- **Résultat** (captures dans `journal/seance-04/captures/`) : la page affiche le prêt de Hery (PC-014, retour prévu le 2026-12-20). Après son retour, elle affiche « Aucun prêt en retard. ». Les 15 vérifications réussissent.
- **Limites constatées** : le nombre de jours de retard n'est pas affiché ; la date du jour est en UTC, donc un retard apparaît 3 heures plus tard à Madagascar ; il n'y a pas de connexion, donc n'importe qui peut voir les e-mails des emprunteurs.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**

> Le modèle contient les données et les règles de gestion : il lit et modifie la base, et vérifie les valeurs. La vue affiche dans une page les données reçues du contrôleur. Le contrôleur fait le lien : il reçoit la requête, appelle le modèle, puis choisit la vue à afficher.

**2. Deux règles de dépendance entre modèle, vue et contrôleur**

> La vue ne doit pas appeler le modèle ni la base directement : elle affiche seulement les données que le contrôleur lui donne.
> Le modèle ne doit pas contenir de HTML.

**3. Rôle du chargeur automatique et association d'une classe à un fichier**

> Le chargeur automatique sert à charger le fichier d'une classe quand on l'utilise pour la première fois, sans écrire de require pour chaque classe.

**4. Pourquoi tester un modèle sans passer par le navigateur ?**

> On test un modèle sans passer par le navigateur pour s'assurer que les fonctions marchent avant de les appeler dans le controleur.C'est plus rapide, et si un test échoue, on sait que l'erreur vient du modèle.


**5. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**

> Une méthode static peut être appelée sans créer d'objet, avec le nom de la classe. Une méthode d'instance doit être appelée sur un objet créé avec new.
> static : Pret::trouver($id), dans PretController::retour().> Instance : $routeur->repartir(new Request()), dans public/index.php. L'objet $routeur est créé juste avant avec new Router(...);

**6. Deux limites de ce MVC fait maison**
> Le routeur, le chargeur et la validation sont écrits à la main, donc c'est à nous de les corriger et de les maintenir.
>Il faut penser à écrire e() dans chaque vue pour protéger l'affichage, et un seul oubli crée une faille de sécurité.

---

## 9. Bilan

- **Une notion maintenant claire** : le trajet contrôleur - modèle - vue
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : app/Core/Router.php, ligne 26 : $controleur->$action(...array_map('intval', $trouve));
- **Part du travail assistée par l'IA** (estimation en %) : 40 %
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5)** :
  1. Le chargeur automatique (`app/autoload.php`)
  2. Le routeur (`app/Core/Router.php`)
  3. La validation du formulaire (`Pret::valider()`)
- **Question à poser en début de séance 5** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☑ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | ☑ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☑ | ☐ |
| Écrire un test automatisé simple | ☐ | ☑ | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☑ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [ ] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-04/` du dépôt public
- [ ] Captures dans `journal/seance-04/captures/`
- [ ] Sources placées dans `seance-04/`, commits poussés
- [ ] Tag `seance-04` créé et poussé
