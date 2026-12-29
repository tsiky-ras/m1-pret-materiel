# Journal de la séance 2 : PHP à l'ancienne et SQLite

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU002595 |
| **Nom et prénom** | RASAMOELINA Tsiky Nomena |
| **Date** | 22/12/26 |
| **Durée réelle** | 3h |
| **Dépôt public** |https://github.com/tsiky-ras/m1-pret-materiel.git|
| **Chemin de ce journal** | `journal-ETU002595/seance-02/journal-seance-02.md` |
| **Dernier commit** | 4dc897b |
| **Système et version de PHP** | macOS, PHP 8.6.1  |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☑  | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☑ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☑ | ☐ | ☐ |
| Échappement et failles XSS | ☑ | ☐ | ☐ | ☐ |

---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
|20:46| 1 | Initialisation de la base de données |  |  |
|21:00| 2 | Alimentation de la page liste.php à avec les données de la base. | Synthaxe pour faire bootstrap des états. | J'ai demandé à l'IA les corrections que je devais faire. |
|22:00| 3 | Formulaire de prêt en PHP : GET/POST, validation serveur, transaction (prêt + état « Prêté »), redirection. | Synthaxe | Je me suis appuyée sur la documentation officielle |
|22:30 | 4 | Affichage de l'équipement et de son historique depuis la base, 404 si id invalide, bouton « Emprunter » conditionnel, redirection du formulaire vers le détail. |  |  |
| 16 : 45 | 5 | Factorisation |  |  |
| 17 : 15 | 6 | Test XSS |  |  |
| 17 : 30| 7 | Défi : page `retour.php` pour enregistrer le retour d'un équipement, bouton « Enregistrer le retour » dans `detail.php` | La page était vide | Traiter les données seulement en POST, et afficher le formulaire en GET (avec l'aide de l'IA) |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : Au premier lancement, la base et les tables sont créées. Aux lancements suivants, les tables existantes sont d'abord supprimées puis recréées. Le résultat est toujours le même, mais les données ajoutées entre temps sont supprimées.
> PDO::ERRMODE_EXCEPTION : renvoye une exception quand une requête SQL échoue.
> Le fichier .sqlite n'est pas versionné car il est généré et pas modifié, donc il n'y a aucune version puisque que c'est un fichier binaire, généré à chaque fois.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : `<?= ... ?>` et `<?php echo ... ?>` on utilise les deux pour afficher une valeur, mais <?php > est utiliser pour tout exemple les if, foreach... alors que `<?= ... ?>` seulement pour afficher des valeurs.
> On utilise `(int)` devant `$eq['id']` pour que peu importe le type de la valeur dans $eq['id'], on le changera en type int.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : Après un enregistrement, on est redirigé vers liste.php : F5 recharge seulement la liste. Sans redirection, la dernière requête du navigateur serait le POST du formulaire : F5 renverrait les mêmes données et le prêt serait enregistré deux fois.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : 36 lignes étaient identiques dans les 3 pages avant la factorisation.
> include et require permet tous les deux d'importer des fichiers mais require veut dire que le fichier est obligatoire et s'il n'existe pas ou est introuvable, l'execution est interrompue et un erreur s'affiche tandis que pour include, une erreur s'affiche mais l'execution est en cours. Il sera difficile de maintenir et de comprendre le projet à cause de cette pratique parce que si par exemple le chemin du fichier a été changé, ou si une variable a été changée, le programme ne marche plus, et pour la maintenance, il sera difficile de chercher où est ce que le variable a été déclarée.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Comportement dans la page équipement : Le script est enregistré tel quel dans la base. Sans échappement, il est écrit directement dans le HTML de la page : le navigateur le prend pour du code et l'exécute, donc la fenêtre s'affiche à chaque ouverture de la page.
> Réponse : Non, une requête protéger ne permet pas de protéger à elle seule l'application, elle ne protège que la base et pas l'affichage. L'échappement HTML et la requête préparée ne sont pas intérchangeables car même si les deux protègent tous les deux l'application, ils les protègent à des endroits différents. L'un protège la base et l'autre l'affichage. 

---

## 3\. Tests du formulaire (partie 3\)

| Test | Résultat observé | Conforme au cahier des charges ? |
| :---- | :---- | :---- |
| Formulaire vide | Sans novalidate : le navigateur bloque l'envoi. Avec novalidate : la page affiche « Le nom est obligatoire », « E-mail non valide », « Les deux dates sont obligatoires », « Équipement non disponible » | oui |
| E-mail invalide | Message « L'adresse e-mail n'est pas valide. », et les autres valeurs restent dans le formulaire | oui |
| Retour antérieur à la sortie | Message « Le retour prévu ne peut pas être avant la sortie. » (le navigateur ne bloque pas ce cas) |  oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | Redirection vers liste.php, l'équipement apparaît en « Prêté » et n'est plus proposé dans le formulaire | oui |
| Actualisation (F5) après enregistrement |  |  |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | Dans les outils de développement, change le value d'une <option> en 2 (l'équipement prêté), puis envoie : message « Cet équipement n'est pas disponible. », rien n'est enregistré | oui |

---

## 4\. Expériences de sécurité (partie 6\)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) :
  `$sql = "SELECT * FROM equipements WHERE designation LIKE '%" . $q . "%' ORDER BY reference";`  
- **Recherche normale** (valeur saisie et résultat) : `Caméra` : un seul équipement affiché, CA-007 Caméra. La recherche fonctionne.  
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication :
  - Requête obtenue : `SELECT * FROM equipements WHERE designation LIKE '%' OR '1'='1%' ORDER BY reference`
  - Résultat affiché : les 4 équipements, alors qu'aucune désignation ne contient ce texte.
  - Explication : l'apostrophe saisie ferme la chaîne SQL, et la suite est exécutée comme du SQL au lieu d'être cherchée comme du texte. C'est une injection SQL. Ici, c'est `designation LIKE '%'` qui est vrai pour toutes les lignes ; `'1'='1%'` est faux, car le `%` final du code se colle au `1`.  
- **Correction appliquée** (copiez la ligne de code) :  
$stmt = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE :q ORDER BY reference');
$stmt->execute(['q' => '%' . $q . '%']);
- **Résultat après correction** : la recherche `' OR '1'='1` affiche « Aucun équipement trouvé. » au lieu des 4 équipements, et `Caméra` affiche toujours un seul équipement.

### Expérience B : faille XSS

- **Ligne de code sans échappement** :  
- **Valeur enregistrée** :  
- **Comportement observé dans la page** :  
- **Explication** :  
- **Correction appliquée et résultat** :

---

## 5\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 2 - niveau 1
- **Essai seul avant le prompt** (durée, résultat) :  8 min
- **Prompt envoyé** :  Corriger de ma boucle 
    <?php foreach ($equipements as $eq): 
        if ($eq['etat'] === 'Disponible') {
            $eq['etat'] = ?><span class="badge bg-success">Disponible</span><?php;
        } elseif ($eq['etat'] === 'Prêté') {
            $eq['etat'] = ?><span class="badge bg-warning text-dark">Prêté</span><?php;
        } elseif ($eq['etat'] === 'En panne') {
            $eq['etat'] = '<span class="badge bg-danger">En panne</span>';
        }
    ?>
    pour mettre des pastilles de couleurs en fonction des états équipement.
- **Réponse retenue** (résumé) : dans la boucle, stocker dans une variable la classe Bootstrap correspondant à l'état, puis l'utiliser dans l'attribut `class` de l'élément à styliser (`<span class="badge <?= $classe ?>">`). 
- **Réponse rejetée ou modifiée**, avec la raison :  
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) :  Modification et test dans le navigateur
- **Apprentissage** (une phrase, avec vos mots) : Stocker dans une variable la class Bootstrap et l'appeler ensuite dans l'élément à styliser.

### Échange n° 2

- **Partie / niveau** : Partie 7 (défi) - niveau 3
- **Essai seul avant le prompt** (durée, résultat) : 15 min ; une première version de `retour.php` avec les deux `UPDATE` dans une transaction, mais la page affichait seulement « Données invalides. »
- **Prompt envoyé** : Quelle est l'erreur pour que ce message s'affiche et les corretions que je devrais apporter ?
- **Réponse retenue** (résumé) : Le message « Données invalides. » s'affichait parce que la page vérifiait la date de retour dès son ouverture. En arrivant par un lien (GET), le formulaire n'a pas encore été envoyé : $_POST['date_retour'] était vide. 
- **Réponse rejetée ou modifiée**, avec la raison : 
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : test dans le navigateur
- **Apprentissage** (une phrase, avec vos mots) : Je sais maintenant qu'une même page PHP peut être exécutée deux fois : une fois pour afficher le formulaire, une fois pour le traiter. Il faut donc savoir dans quel cas on se trouve. .

---

## 6\. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
| `Données invalides.` (message de mon propre code, `retour.php` ligne 12) | La page est ouverte en GET : `$_POST['date_retour']` n'existe pas encore, donc `die` arrête le script avant l'affichage du formulaire | Traiter les données seulement si `$_SERVER['REQUEST_METHOD'] === 'POST'` | Séparer l'affichage du formulaire (GET) et son traitement (POST) |

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : [lettre], enregistrer le retour d'un équipement prêté.  
- **Démarche suivie** :
  1. **Première version de `retour.php`** : deux `UPDATE` dans une transaction, mais la page n'afficahit rien dès son ouverture.
  2. **Correction avec l'IA** : en GET, la page affiche le formulaire ; en POST, elle vérifie la date et enregistre le retour.
  3. **Vérifications côté serveur** : la date est obligatoire et ne peut pas être avant la date de sortie. S'il n'y a aucun prêt en cours, la page affiche un message avec un code 404.
  4. **Transaction** : la date de retour du prêt et l'état « Disponible » de l'équipement sont enregistrés ensemble, ou pas du tout.
  5. **Redirection** vers `detail.php` après l'enregistrement, pour ne pas renvoyer le formulaire avec F5.
  6. **Bouton « Enregistrer le retour »** dans `detail.php`, affiché seulement si l'équipement est « Prêté ».
- **Résultat** (captures dans `journal/seance-02/captures/`) : le retour de l'ordinateur portable PC-014 (emprunté par Hery) est enregistré au 2026-12-26, et l'équipement est repassé de « Prêté » à « Disponible ».  
- **Limites constatées** : une date de retour dans le futur est acceptée, un retour enregistré par erreur ne peut pas être annulé depuis l'application, et n'importe qui peut enregistrer un retour car il n'y a pas de connexion.

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Différence entre GET et POST, avec un usage de chacun dans l'application**
>Réponse : GET sert à afficher une page, POST à envoyer des données qui modifient la base. GET affiche le formulaire de retour d'un emprunt et POST envoye ensuite la date du retour dans la base et la modifie.

**2\. Pourquoi une requête préparée plutôt qu'une concaténation ?**
> Réponse : Réponse : On utilise une requête préparée pour éviter de confondre le SQL et la valeur saisie. Avec une concaténation, si une personne tape du code SQL au lieu d'une vraie valeur (ex : ' OR '1'='1), la base l'exécute : c'est une injection SQL, qui peut fausser le résultat, mais aussi donner accès à d'autres données. Avec une requête préparée, prepare fixe d'abord la requête, puis execute envoie la valeur à part : elle est toujours traitée comme du simple texte.

**3\. Rôle de `htmlspecialchars`, et faille évitée**
> Réponse : htmlspecialchars sert à afficher un texte tel quel dans une page HTML, même s'il contient des caractères spéciaux. Il les remplace par des codes, donc le navigateur les affiche au lieu de les interpréter. Cela évite la faille XSS : sans lui, un nom comme <script>alert('XSS')</script> enregistré dans la base serait exécuté à l'ouverture de la page.

**4\. Pourquoi rediriger après un POST réussi ?**
> Réponse : Pour éviter de renvoyer les valeurs d'un formulaire et risquer un doublon des données.

**5\. Différence entre `include` et `require`**
> Réponse : include et require font la même chose, mais require arrête l'execution include et require permet tous les deux d'importer des fichiers mais require veut dire que le fichier est obligatoire et s'il n'existe pas ou est introuvable, l'execution est interrompue et un erreur s'affiche tandis que pour include, une erreur s'affiche mais l'execution est en cours.

**6\. Deux défauts de l'organisation actuelle du code (une page, un fichier)**
> Réponse : Tout est mélangé dans le même fichier (SQL, HTML...), répétion de code pour le style des badges par exemple, il faut modifier plusieurs fchiers si on en change un.
---

## 9\. Bilan

- **Une notion maintenant claire** : GET, POST, beginTransaction()
- **Une notion encore floue** :  
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  
- **Part du travail assistée par l'IA** (estimation en %) : 40%
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3\) : 1\. 2\. 3\.  
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☑ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☑ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☑ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☑ | ☐ |
| Échappement et failles XSS | ☐ | ☐ | ☑ | ☐ |

---

## 10\. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base sans erreur  
- [ ] Numéro ETU renseigné en tête de journal  
- [ ] Journal placé dans `journal/seance-02/` du dépôt public  
- [ ] Captures dans `journal/seance-02/captures/`  
- [ ] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés  
- [ ] Tag `seance-02` créé et poussé