# api-club-robotique

## Description

API REST du club de robotique : les membres publient des ateliers (programmation, électronique, impression 3D...) et les visiteurs les consultent sans compte. Chaque atelier appartient à un utilisateur, possède un niveau (débutant, intermédiaire, avancé) et plusieurs compétences. L'écriture et la suppression sont réservées au propriétaire de l'atelier, grâce à des jetons Sanctum et une Policy. Le projet reprend uniquement les notions vues de la session 01 à la session 14 de l'Atelier Framework Côté Serveur.

## Les quatre rôles

| Rôle | Modèle | Relations | Rôle dans le domaine |
|---|---|---|---|
| Propriétaire | `User` | `hasMany` ateliers | Le membre du club qui crée un atelier. |
| Ressource principale | `Atelier` | `belongsTo` `User`, `belongsTo` `Niveau`, `belongsToMany` `Competence` | L'atelier proposé : titre, description, date, durée, places, ouverture. |
| Ressource parente | `Niveau` | `hasMany` ateliers ; lecture seule dans l'API ; `slug` unique | Le niveau requis : débutant, intermédiaire ou avancé. |
| Étiquette | `Competence` | N:N avec `Atelier`, table pivot `atelier_competence` (index unique composé + timestamps) | Les compétences travaillées : programmation, capteurs, etc. |

L'atelier possède six colonnes métier : `titre`, `description`, `date_atelier`, `duree_minutes` (minimum 15), `places_max` (minimum 1) et `est_ouvert` (booléen).

## Installation

Prérequis : PHP 8.3 ou plus avec les extensions `pdo_sqlite` et `sqlite3`, Composer, et Git. La base de données est SQLite. Le projet n'a pas de pages Blade : `npm` et `composer run dev` ne sont pas nécessaires.

### Bash

```bash
git clone https://github.com/Hayfa-Hichri/api-club-robotique.git
cd api-club-robotique
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate:fresh --seed
php artisan test
php artisan serve --port=8010
```

### PowerShell

```powershell
git clone https://github.com/Hayfa-Hichri/api-club-robotique.git
cd api-club-robotique
composer install
copy .env.example .env
php artisan key:generate
New-Item database\database.sqlite -ItemType File
php artisan migrate:fresh --seed
php artisan test
php artisan serve --port=8010
```

L'API répond ensuite sur `http://localhost:8010/api`. Le port 8010 évite le conflit avec le Mini-CMS, qui occupe le port 8000 sur la même machine ; avec un `php artisan serve` sans option, remplacez simplement `8010` par `8000` dans les exemples. `migrate:fresh --seed` vide la base avant de la remplir : elle sert à reconstruire les données de démonstration sur un clone neuf.

## Comptes de test

Le seeder crée deux utilisateurs. Tous les mots de passe sont `password`.

| Nom | E-mail | Mot de passe |
|---|---|---|
| Yassine Trabelsi | `yassine@example.com` | `password` |
| Ines Ben Ali | `ines@example.com` | `password` |

Le seeder crée aussi 3 niveaux (`debutant`, `intermediaire`, `avance`), 5 compétences et 20 ateliers, dont chacun possède deux compétences.

## Endpoints

Toutes les adresses sont préfixées par `/api`. La colonne « Jeton » indique si l'en-tête `Authorization: Bearer <jeton>` est obligatoire.

| Méthode | URI | Jeton | Rôle |
|---|---|---|---|
| POST | `/api/register` | non | Inscription : crée un utilisateur et renvoie un jeton, réponse `201` ; `422` si l'e-mail est déjà pris ou le mot de passe trop court. |
| POST | `/api/login` | non | Connexion, réponse `201` avec un jeton ; `422` si les identifiants sont invalides. |
| POST | `/api/logout` | oui | Révoque le jeton utilisé, réponse `204`. |
| GET | `/api/ateliers` | non | Liste paginée des ateliers, avec `?niveau=<slug>`, `?competence=<slug>` et `?per_page=` (1 à 50). |
| GET | `/api/ateliers/{atelier}` | non | Détail d'un atelier, `404` s'il est inconnu. |
| POST | `/api/ateliers` | oui | Créer un atelier pour l'utilisateur connecté, réponse `201`. |
| PUT/PATCH | `/api/ateliers/{atelier}` | oui | Modifier un atelier, réservé à son propriétaire, réponse `200`. |
| DELETE | `/api/ateliers/{atelier}` | oui | Supprimer un atelier, réservé à son propriétaire, réponse `204`. |
| GET | `/api/niveaux` | non | Niveaux avec le nombre d'ateliers (`ateliers_count`). |
| GET | `/api/niveaux/{niveau}` | non | Détail d'un niveau, `404` s'il est inconnu. |
| GET | `/api/competences` | non | Liste des compétences triées par nom, avec le nombre d'ateliers (`ateliers_count`). |
| GET | `/api/competences/{competence}` | non | Détail d'une compétence avec son nombre d'ateliers, `404` si elle est inconnue. |
| GET | `/api/user` | oui | Compte associé au jeton. |

Les réponses de liste sont des collections JSON avec `data`, `links` et `meta` (pagination). Les relations sont chargées avec `with()` et `withCount()` : aucune erreur de chargement paresseux sur les listes. Les filtres sont isolés dans deux scopes du modèle `Atelier` (`filtreNiveau` et `filtreCompetence`), ce qui garde le contrôleur lisible.

## Bonus

Les trois bonus facultatifs de l'étape 15 sont couverts :

| Bonus | Ce qui est livré | Où |
|---|---|---|
| 1. Inscription par API | `POST /api/register` valide `name`, `email` (unique) et `password` (8 caractères minimum, confirmé) dans `RegisterRequest`, crée l'utilisateur et renvoie un jeton avec un statut `201`. Un e-mail déjà utilisé renvoie `422`. | `app/Http/Requests/RegisterRequest.php`, `AuthController::register`, `tests/Feature/RegisterApiTest.php` |
| 2. Lecture des étiquettes | Les compétences sont les étiquettes du club : `GET /api/competences` et `GET /api/competences/{competence}` répondent avec `CompetenceResource` en lecture seule, avec `ateliers_count` et un `404` si l'étiquette est inconnue. | `CompetenceController`, `CompetenceResource`, `tests/Feature/CompetenceApiTest.php` |
| 3. Second filtre | `GET /api/ateliers?niveau=<slug>` s'ajoute à `?competence=<slug>` ; les deux sont validés dans `IndexAtelierRequest`, isolés dans deux scopes du modèle et couverts par des tests (filtre seul, filtres combinés, slug inconnu). | `Atelier::scopeFiltreNiveau`, `Atelier::scopeFiltreCompetence`, `tests/Feature/AtelierApiTest.php`, `tests/Feature/AtelierFiltresTest.php` |

## Tests

Le projet compte 32 tests Pest, exécutés sur SQLite en mémoire avec les migrations rejouées à chaque test :

```bash
php artisan test
```

Ils couvrent la structure JSON et la pagination (taille de page, dernière page, liens qui conservent les filtres), les filtres `?niveau=` et `?competence=` seuls ou combinés, l'inscription avec un e-mail déjà pris, les réponses `401`, `403`, `404` et `422`, la création avec synchronisation des compétences, la suppression par le propriétaire, le cycle connexion → jeton → déconnexion, et un parcours complet création → modification → suppression.

## Auto-vérification

Avant de rendre le projet, trois commandes suffisent :

```bash
php artisan migrate:fresh --seed
php artisan test
php artisan route:list --path=api
```

- `migrate:fresh --seed` doit créer 2 utilisateurs, 3 niveaux, 5 compétences et 20 ateliers ;
- `php artisan test` doit afficher 32 tests réussis ;
- `route:list --path=api` doit lister 13 routes.

Il reste à vérifier dans le navigateur que le dépôt GitHub est public et que le tag `v1.0` pointe sur le dernier commit.

## Authentification par jeton

La connexion accepte un corps JSON `email` / `password` :

```http
POST /api/login
Content-Type: application/json

{
    "email": "yassine@example.com",
    "password": "password"
}
```

La réponse contient un jeton Sanctum :

```json
{
    "token": "1|un-jeton-tres-long",
    "token_type": "Bearer"
}
```

Ce jeton s'envoie ensuite dans l'en-tête de chaque requête protégée :

```http
Authorization: Bearer 1|un-jeton-tres-long
Accept: application/json
```

La déconnexion révoque uniquement le jeton présenté. Le groupe `api` n'utilise ni session ni cookie : chaque client doit donc envoyer son jeton à chaque requête.

## Codes d'erreur

Les erreurs sont renvoyées en JSON dès que la requête envoie `Accept: application/json`, avec un champ `message` (et un champ `errors` pour les erreurs de validation).

| Code | Quand |
|---|---|
| `401` | Jeton absent, invalide ou révoqué sur une route protégée. |
| `403` | Jeton valide, mais atelier d'un autre utilisateur : la Policy refuse avant la validation. |
| `404` | Atelier, niveau ou compétence inconnu. |
| `422` | Validation échouée (champ manquant, description trop courte, durée inférieure à 15 minutes, `niveau_id` inconnu...) ou slug inconnu dans `?niveau=` / `?competence=`. |

## Exemple curl.exe

Après avoir obtenu un jeton avec `POST /api/login`, on crée un atelier avec ce jeton :

```bash
curl.exe -X POST -H "Accept: application/json" -H "Content-Type: application/json" -H "Authorization: Bearer VOTRE_JETON" -d "{\"titre\":\"Atelier capteurs\",\"description\":\"Un atelier pour brancher les capteurs du robot.\",\"date_atelier\":\"2026-12-20\",\"duree_minutes\":120,\"places_max\":10,\"est_ouvert\":true,\"niveau_id\":1,\"competences\":[1,2]}" http://localhost:8010/api/ateliers
```

La réponse `201` contient l'atelier créé, son auteur, son niveau et ses compétences. Remplacer `VOTRE_JETON` par un jeton réel obtenu dans Postman ; ne jamais écrire un vrai jeton dans ce fichier.

## Collection Postman

La collection est exportée dans `docs/postman/api-club-robotique.postman_collection.json`. Elle utilise deux variables de collection :

- `{{base_url}}` : `http://localhost:8010` (port du serveur lancé avec `php artisan serve --port=8010`) ;
- `{{token}}` : vide à l'export, puis remplie automatiquement par le script de la requête « Connexion ».

La requête « Connexion » enregistre le jeton renvoyé par l'API dans `{{token}}` ; les autres requêtes héritent de l'authentification Bearer de la collection. Lancer d'abord « Connexion », puis les autres requêtes dans l'ordre. La collection contient 18 requêtes, dont « Inscription », « Détail d'une compétence » et quatre requêtes d'erreur (« Erreur 401 », « Erreur 403 », « Erreur 404 », « Erreur 422 ») qui documentent les codes attendus.

Chaque requête embarque un script de test qui vérifie son code HTTP (`200`, `201`, `204`, `401`, `403`, `404`, `422`) et, pour les filtres, le contenu renvoyé : l'onglet « Test Results » de Postman doit être entièrement vert. Ces assertions remplacent une relecture manuelle des codes.

## Choix d'architecture

### Pourquoi la ressource principale appartient-elle à l'utilisateur, et que protège la Policy ?

C'est l'utilisateur qui propose un atelier : il en est responsable, il choisit sa date, son nombre de places et ses compétences. C'est donc l'atelier qui porte `user_id`. La Policy `AtelierPolicy` protège un risque concret du club : un membre ne doit pas pouvoir modifier la date, le niveau ou le nombre de places de l'atelier d'un autre membre, ni le supprimer. La règle est écrite une seule fois : `update` et `delete` comparent `$user->id` à `$atelier->user_id`. La Form Request l'appelle dans `authorize()`, ce qui donne un `403` avant la validation, et `destroy` commence par `Gate::authorize('delete', $atelier)`. Un administrateur du site n'existe pas dans ce projet : seul le propriétaire agit sur son atelier.

### À quel besoin réel d'un utilisateur de l'API répond le filtre ?

Un visiteur du club veut savoir quels ateliers sont accessibles à son niveau, par exemple « quels ateliers puis-je suivre en tant que débutant ? ». Sans filtre, il devrait parcourir toutes les pages de la liste. Avec `?niveau=debutant`, l'API ne renvoie que les ateliers de ce niveau, et le slug est comparé exactement : la même URL donne le même résultat sur SQLite et sur un autre SGBD. Le second filtre `?competence=capteurs` répond à la même logique pour les étiquettes : il s'appuie sur `whereHas` car la relation est N:N. Les deux filtres sont validés dans `IndexAtelierRequest` : un slug inconnu renvoie `422` avec un message en français plutôt qu'une liste vide trompeuse.

### Quelle requête produirait un problème N+1 sans with(), et comment l'avez-vous évité ?

La liste paginée `GET /api/ateliers` affiche, pour chaque atelier, son auteur, son niveau et ses compétences. Sans chargement anticipé, chaque atelier de la page déclencherait une requête pour son utilisateur, une pour son niveau et une pour ses compétences : avec 10 ateliers, cela ferait jusqu'à 31 requêtes au lieu de 4. Le contrôleur utilise `with('user', 'niveau', 'competences')`, et la liste des niveaux utilise `withCount('ateliers')` pour compter en une seule requête. `Model::preventLazyLoading(! app()->isProduction())` est actif dans `AppServiceProvider` : si un `with()` manque, le développement et les tests lèvent une erreur au lieu de ralentir silencieusement l'API.