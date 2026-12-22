# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU002595|
| **Nom et prénom** | RASAMOELINA Tsiky Nomena|
| **Date** |21/12/26 |
| **Durée réelle** | 4 heures |
| **Dépôt public** |https://github.com/tsiky-ras/m1-pret-materiel.git|
| **Chemin de ce journal** | `journal-ETU002595/seance-01/journal-seance-01.md` |
| **Dernier commit** |fdd499c|

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☑ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☑ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☑ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☑ | ☐ | ☐ |
| Tests responsive | ☐ | ☑ | ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 19 : 50 | 1 | Squelette liste.html complété (10 trous), 3 équipements saisis| Validateur W3C erreur 503 (Service Unavailable) ||
|21 : 55 | 2 | Squelette formulaire.html complété, ajout de mes équipements | | |
|18 : 00 | 3 | Habillage Bootstrap des pages liste.html et formulaire.html | A choisir les bonnes classes à utiliser| Se baser sur la documentation et demander à l'IA de m'expliquer pourquoi choisir telles ou telles classees|
|19 : 25 | 4 | Tester le responsive  | | |
|19 : 55 | 5 | Construction de la page detail.html || |
|21 : 00| 6 | Défi au choix : mode sombre | | |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : meta viewport permet d'adapter l'affichage d'une page à la taille de l'écran. Avec la ligne, le contenu de la pages est plus lisible sur un plus petit écran comme sur un écran de téléphone alors que sans la ligne, la page s'affiche comme sur un ordinateur ce qui rend le contenu illisible. On sépare thead et tbody parce que thead représente les titres ou en-tête du tableau et tbody les données du tableau. Et cela permet aussi d'appliquer des CSS différents pour chaque élément.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : La différence entre l'id et le name se trouve au niveau de leur utilisation. L'id permet d'identifier un élément des autres (comme un numéro d'un joueur), et le name permet de savoir à quel groupe il appartient (comme des joueurs appartenant à une même équipe ou comme pour des boutons radio). Name nous servira en PHP parce qu'on va récupérer et traiter sa valeur.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : La navigation se replie quand la largeur de l'écran est inférieure à 992 px. C'est la classe navbar-expand-lg qui commande ce seuil.

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 3, niveau 2 (navigation)
- **Essai seul avant le prompt** (durée, résultat) : 30 minutes ; ma page avait une navigation HTML simple (`<nav>` avec trois liens `<a>`) sans Bootstrap, et je ne savais pas quel composant utiliser pour obtenir une barre qui se replie sur mobile.
- **Prompt envoyé** : « En m'appuyant sur la documentation officielle de Bootstrap 5.3, qu'est-ce que je dois utiliser et comment pour faire une barre responsive avec marque, 2 liens, bouton de repli sur mobile, lien de la page courante visible ? »
- **Réponse retenue** (résumé) : utiliser le composant Navbar : `navbar navbar-expand-lg` pour la barre responsive, `navbar-brand` pour la marque, `navbar-toggler` avec `data-bs-toggle="collapse"` et `data-bs-target` pour le bouton de repli, `collapse navbar-collapse` pour la zone qui se replie, `navbar-nav` / `nav-item` / `nav-link` pour les liens, et `active` + `aria-current="page"` pour le lien de la page courante. Le fichier `bootstrap.bundle.min.js` doit être chargé pour que le bouton fonctionne.
- **Réponse rejetée ou modifiée**, avec la raison : je n'ai pas copié l'exemple ; j'ai écrit la navbar moi-même en suivant la liste des classes. J'ai d'abord gardé 3 liens (Accueil, Équipements, Nouveau prêt), puis j'ai supprimé « Accueil » pour respecter la consigne de 2 liens, car la marque mène déjà à l'accueil.
- **Vérification effectuée** : test dans le navigateur en réduisant la fenêtre pour voir apparaître le bouton ☰ et vérifier que le menu s'ouvre et se ferme.
- **Apprentissage** : J'ai appris à faire un menu qui se replie sur mobile : le bouton ouvre la zone dont l'`id` correspond à son `data-bs-target`, et `navbar-expand-lg` fixe la largeur à partir de laquelle le menu s'affiche en entier.

### Échange n° 2

- **Partie / niveau** : partie 3, niveau 2 (compréhension de la navigation)
- **Essai seul avant le prompt** : j'avais écrit ma navbar, elle s'affichait, mais je voulais comprendre le rôle de chaque classe et de chaque attribut.
- **Prompt envoyé** : « Explique-moi ce qu'on vient de faire ici » (avec le code de ma navbar).
- **Réponse retenue** : explication partie par partie (barre, conteneur, marque, bouton de repli, zone repliable, liens, lien actif). L'IA a aussi relevé 3 erreurs dans mon code : la zone repliable était un deuxième `<nav>` imbriqué et le premier `<nav>` n'était jamais fermé, `ms-auto` était écrit à côté de l'attribut `class` au lieu d'être dedans, et il y avait 3 liens au lieu de 2.
- **Réponse rejetée ou modifiée** : aucune ; j'ai corrigé les erreurs moi-même (le `<nav>` intérieur est devenu un `<div>`, `ms-auto` est passé dans `class`).
- **Vérification effectuée** : rechargement de la page après chaque correction ; les liens se placent bien à droite et le menu s'ouvre sur mobile.
- **Apprentissage** : J'ai appris que `active` met en évidence le lien de la page courante (il s'affiche plus clair dans la barre sombre), et qu'une classe écrite en dehors de l'attribut `class` est simplement ignorée, sans message d'erreur.

### Échange n° 3

- **Partie / niveau** : partie 3, niveau 2 (tous les éléments du tableau des résultats attendus)
- **Essai seul avant le prompt** : j'avais terminé la navigation et je devais faire les autres éléments (mise en page, tableau, bouton, formulaire, pied de page) sans CSS personnalisé.
- **Prompt envoyé** : « Il faut que je fasse cela » (avec le tableau des 7 éléments), puis la règle « pas de CSS personnalisé » pour savoir ce qu'elle impliquait.
- **Réponse retenue** : pour chaque élément, les classes Bootstrap à utiliser : `container` + `my-4` (mise en page), `table table-striped table-hover` et `badge` (tableau), `btn btn-sm btn-outline-primary` (« Voir »), `form-label` / `form-control` / `form-select` et `row` + `col-md-6` (formulaire), `btn btn-primary` (bouton principal), `border-top`, `text-center`, `text-body-secondary` (pied de page). Tout peut se faire avec Bootstrap, donc `style.css` reste vide et il n'y a rien à justifier.
- **Réponse rejetée ou modifiée** : j'ai ajouté les classes moi-même dans mes fichiers, élément par élément, au lieu de reprendre les extraits de code. Pour le bouton « Enregistrer le prêt », j'ai ajouté un `<div class="mt-3">` autour pour l'espacer du champ Remarques.
- **Vérification effectuée** : test dans le navigateur après chaque élément pour regarder le résultat (lignes rayées, survol, pastilles de couleur, dates côte à côte en grand écran et l'une sous l'autre en petit écran).
- **Apprentissage** : J'ai appris à rayer un tableau avec des lignes alternées sombres et claires (`table-striped`), et à mettre deux éléments côte à côte avec `row` et `col-md-6`, qui s'empilent automatiquement sur un petit écran.

### Échange n° 4

- **Partie / niveau** : partie 3, niveau 2 (vérification)
- **Essai seul avant le prompt** : j'avais appliqué les classes sur `liste.html` et `formulaire.html` et je voulais savoir si tout respectait la consigne.
- **Prompt envoyé** : « D'après ceci » (avec le tableau des résultats attendus), puis « Donne-moi les corrections s'il y en a ».
- **Réponse retenue** : un tableau élément par élément (OK / presque / à faire) avec les points à corriger : pastilles placées dans la colonne Référence au lieu de la colonne État, `btn-sm` manquant sur « Voir », `form-control` manquant sur certains champs, les deux dates dans une seule colonne, lien `active` sur la mauvaise page dans `liste.html` (copié depuis le formulaire), `<script>` placé entre `</head>` et `<body>`.
- **Réponse rejetée ou modifiée** : [à compléter : ce que tu as corrigé ou gardé, par ex. `bg-*` au lieu de `text-bg-*`]
- **Vérification effectuée** : relecture de chaque page dans le navigateur après correction, en comparant avec le tableau des résultats attendus.
- **Apprentissage** : J'ai appris qu'il faut vérifier le résultat par rapport à la consigne et pas seulement regarder si « ça s'affiche » : une pastille dans la mauvaise colonne ou un lien actif sur la mauvaise page ne provoquent aucune erreur, mais ne respectent pas la consigne.

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A, thème sombre avec un bouton de bascule en JavaScript. Je l'ai choisi plutôt que B parce qu'il me faisait pratiquer un peu de JavaScript, et qu'il se réalise sans écrire de CSS personnalisé (Bootstrap gère déjà les couleurs des deux modes).
- **Démarche suivie** : IA utilisée pour brouillonner les étapes (par où commencer), puis code écrit et testé moi-même. Choix effectués et justification :
  1. **Tester d'abord à la main** `data-bs-theme="dark"` sur `<html>` : pour vérifier que Bootstrap change bien toute la page avec ce seul attribut avant d'écrire du code. Le défi est de changer cet attribut quand on clique.
  2. **Attribut placé sur `<html>`** (`document.documentElement`) et pas sur `<body>` : l'attribut s'applique à toute la page, y compris à la balise racine, et c'est l'emplacement indiqué dans la documentation Bootstrap dans Customize, Color modes.
  3. **Bouton placé dans la navbar** avec un `id="btn-theme"` : il est visible sur toutes les pages au même endroit, et l'`id` permet de le retrouver en JavaScript avec `getElementById`.
  4. **Un seul fichier `js/theme.js`** partagé par toutes les pages : éviter de copier le même script dans chaque page ; une correction se fait à un seul endroit.
  5. **Navbar : suppression de `data-bs-theme` sur le `<nav>` et remplacement de `bg-dark` / `bg-light` par `bg-body-tertiary`** : un `data-bs-theme` sur la navbar était prioritaire sur celui de `<html>`, donc la navbar ne changeait pas de couleur et ses textes restaient foncés. `bg-body-tertiary` est une couleur Bootstrap qui s'adapte au thème.
- **Résultat** (captures dans `journal/seance-01/captures/`) : le bouton fait basculer la page entre mode clair et mode sombre (fond, tableau, formulaire, carte et navbar).
- **Limites constatées** :
  - Le thème n'est pas mémorisé : en changeant de page, la page revient en mode clair, car chaque page se recharge depuis zéro. Amélioration possible : enregistrer le choix avec `localStorage` et le relire au chargement.

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
|---|---|---|
| Nombre de classes sur la page liste | | |
| Lisibilité du HTML | | |
| Rapidité pour obtenir un premier résultat | | |
| Liberté de personnalisation | | |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> 

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> 

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> 

**4. Différence entre `container` et `container-fluid`**

> 

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> 

**6. Intérêt et coût d'un framework CSS**

> 

---

## 7. Bilan

- **Une notion maintenant claire** : Bootstrap 
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 20 %
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☑ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☑ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☑ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☑ | ☐ |
| Tests responsive | ☐ | ☐ | ☑ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [ ] Pages validées sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-01/` du dépôt public
- [ ] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [ ] Sources placées dans `seance-01/`, commits poussés
- [ ] Tag `seance-01` créé et poussé
