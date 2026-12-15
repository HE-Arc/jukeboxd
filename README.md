# Jukeboxd

Projet développement web - Alessandro Borrani, Axel Comte, Kevin Odiet

Jukeboxd est un réseau social permettant de référencer et de noter tous les albums de musique que vous écoutez. L'application vous offre également la possibilité de vous connecter avec vos amis pour explorer leurs favoris et partager vos propres découvertes musicales.

Application en ligne : https://jukeboxd-devweb.k8s-ext.ing.he-arc.ch

## Fonctionnalités

- Inscription, connexion et gestion du profil (photo, mot de passe, suppression du compte)
- Recherche d'albums via l'API Spotify, avec recherche en direct
- Fiche d'un album : pistes, marquage « écouté », favori, note de 0 à 5 par demi-étoile
- Profil public d'un membre, abonnements et abonnés
- Thème clair et sombre

## Technologies

| Domaine | Choix |
|---|---|
| Framework | Laravel 13 (PHP 8.4 ou plus) |
| Vues | Blade, Tailwind CSS 4, JavaScript sans framework (fetch) |
| Build du front | Vite 8 (Node 20.19 ou plus, Node 22 recommandé) |
| Base de données | SQLite |
| Données musicales | API Spotify (client credentials, résultats mis en cache) |
| Qualité | PHPUnit, Laravel Pint, GitHub Actions |

## Structure du code

Le projet Laravel se trouve dans le dossier `jukeboxd/`.

- `app/Models` : `User`, `Album`, `Artist`, `Rating`, `Follow`. Les albums et artistes sont identifiés par leur identifiant Spotify. Une note est unique par couple (utilisateur, album).
- `app/Http/Controllers` : `HomeController`, `AuthController`, `ProfileController`, `AlbumController`, `RatingController`, `SearchController`, `FollowerController`.
- `app/Services/SpotifyService.php` : appels à l'API Spotify, jeton et recherches mis en cache.
- `routes/web.php` : toutes les routes de l'application.
- `resources/views` : vues Blade.
- `tests` : tests PHPUnit.

## Installation en local

### Prérequis

- PHP 8.4 ou plus, avec Composer
- Node.js 20.19 ou plus, avec npm
- Un compte développeur Spotify : https://developer.spotify.com/dashboard (créer une application pour obtenir un Client ID et un Client Secret)

### Étapes

```bash
git clone https://github.com/HE-Arc/jukeboxd.git
cd jukeboxd/jukeboxd
composer run setup
```

`composer run setup` installe les dépendances PHP et Node, crée le fichier `.env` à partir de `.env.example`, génère la clé de l'application, crée la base SQLite et lance les migrations, crée le lien `public/storage` (photos de profil) et compile le front.

Ensuite :

1. Ouvrir `jukeboxd/.env` et renseigner `SPOTIFY_CLIENT_ID` et `SPOTIFY_CLIENT_SECRET`.
2. Si la migration se plaint d'une base introuvable, créer un fichier vide `jukeboxd/database/database.sqlite`, puis relancer `php artisan migrate`.
3. Lancer le serveur de développement : `composer run dev`.
4. Ouvrir http://localhost:8000.

Pour avoir quelques albums et un compte de test (`test@example.com`, créé seulement avec `APP_ENV=local`) : `php artisan db:seed`.

### Tests et qualité du code

Depuis `jukeboxd/` :

```bash
php artisan test
vendor/bin/pint --test
```

`vendor/bin/pint` (sans `--test`) corrige automatiquement le style.

## Intégration et déploiement continus

Le workflow `.github/workflows/ci-cd.yml` s'exécute à chaque push et pull request vers `main` ou `dev`.

1. **Tests and code style** : installation de PHP 8.4 et Node 22, `composer install`, `npm ci`, `npm run build`, `vendor/bin/pint --test` puis `php artisan test`.
2. **Deploy on the container** : uniquement lors d'un push sur `main`, une fois les tests réussis. Le job notifie le container, attend la fin du déploiement et affiche les dernières lignes du journal. Il échoue si le déploiement échoue.

La branche `main` est donc la branche de production : tout push sur `main` met le site en ligne.

### Comment la notification fonctionne

Le port SSH du container n'est pas joignable depuis Internet. GitHub appelle donc une adresse du site lui-même :

```
GitHub Actions ──HTTPS──> https://<site>/_deploy/trigger
                              │  nginx
                              ▼
                  hook/router.php (127.0.0.1:9100)
                              │  vérifie la signature HMAC-SHA256
                              ▼
                  hook/run-deploy.sh ──> deploy.sh
```

- Le workflow envoie `{ref, sha}` signé avec un secret partagé (en-tête `X-Hub-Signature-256`). Le récepteur refuse toute requête non signée, toute autre branche que `main` et tout identifiant de commit invalide.
- `run-deploy.sh` lance `deploy.sh` en arrière-plan et enregistre le résultat. Il ne considère le déploiement réussi que si le commit poussé est bien déployé.
- Le workflow interroge ensuite `GET /_deploy/status?sha=<sha>` (requête signée aussi) toutes les 10 secondes, jusqu'à 20 minutes.

### Secrets GitHub à configurer

Dans Settings, Secrets and variables, Actions :

| Secret | Valeur |
|---|---|
| `DEPLOY_WEBHOOK_URL` | `https://jukeboxd-devweb.k8s-ext.ing.he-arc.ch/_deploy` (sans `/` final) |
| `DEPLOY_WEBHOOK_SECRET` | le contenu du fichier `~/project/hook/secret` du container |

Pour changer le secret : écrire une nouvelle valeur d'au moins 32 caractères dans `~/project/hook/secret` sur le container, puis mettre le même dans GitHub.

## Déploiement sur le container de l'école

Le serveur est un container fourni par l'école (Debian 11, nginx, PHP 8.4, Node 18 par défaut). Seul le dossier `/home/laravel/project/` survit à un redémarrage. La documentation de l'école : https://github.com/HE-Arc/slides-devweb/wiki/D%C3%A9ploiement-:-Laravel

Connexion : `ssh -p <PORT> laravel@157.26.64.200` avec une clé publique enregistrée sur GitHub.

### Fichiers sur le container (hors dépôt)

| Fichier | Rôle |
|---|---|
| `~/project/custom-start.sh` | exécuté à chaque démarrage du container : lien `/var/www/public`, configuration nginx, démarrage du récepteur |
| `~/project/deploy.sh` | le déploiement (voir ci-dessous) |
| `~/project/hook/router.php` | récepteur du webhook |
| `~/project/hook/run-deploy.sh` | lance `deploy.sh` et note le résultat |
| `~/project/hook/nginx-site.conf` | configuration nginx avec l'adresse `/_deploy/` |
| `~/project/hook/secret` | secret partagé avec GitHub (ne jamais le versionner) |
| `~/project/.node/` | Node 22 (le Node 18 du container est trop ancien pour Vite 8) |
| `~/project/jukeboxd/` | clone du dépôt |

### Ce que fait `deploy.sh`

1. `git fetch` et `git reset --hard` sur `origin/main`, sauf si ce commit est déjà déployé.
2. Mode maintenance pendant le déploiement (`php artisan down`), retiré même en cas d'erreur.
3. `composer install --no-dev`, `npm install` et `npm run build` (Node 22).
4. `php artisan migrate --force`, puis le seeder (Faker n'est installé que pour cette étape).
5. `php artisan storage:link` si le lien manque, `php artisan optimize`, rechargement de php-fpm, fin de la maintenance.
6. Le dernier commit déployé avec succès est noté dans `~/project/.last-deployed`.

Le script force aussi le HTTPS dans le clone du serveur (le HTTPS s'arrête au proxy de l'école, sinon les liens CSS et JS seraient en HTTP et bloqués par les navigateurs). Cette modification n'est pas dans le dépôt.

### Fichier `.env` du serveur

Il n'est pas versionné, donc un déploiement ne le modifie jamais. Il doit contenir au minimum :

```
APP_ENV=production
APP_DEBUG=false
APP_URL=https://jukeboxd-devweb.k8s-ext.ing.he-arc.ch
DB_CONNECTION=sqlite
SPOTIFY_CLIENT_ID=...
SPOTIFY_CLIENT_SECRET=...
```

`APP_URL` doit être exact : les URL des photos de profil en dépendent. Après une modification de `.env` sur le serveur, lancer `~/project/deploy.sh --force` pour reconstruire le cache de configuration.

### En cas de problème

- **Déployer à la main** : `~/project/deploy.sh --force` en SSH.
- **Journaux** : `~/project/deploy.log`, `~/project/hook/deploy-run.log`, `~/project/hook/hook.log`, `jukeboxd/jukeboxd/storage/logs/laravel.log`.
- **Le webhook répond 502 après un redémarrage du container** : relancer `sh ~/project/custom-start.sh`.
- **Éviter** `composer install` et `npm` à la main sur le serveur : utiliser `deploy.sh`.

## Workflow Git

- `main` : production, déployée automatiquement.
- `dev` : intégration.
- Branches de travail `feat-<n>/<nom>` ou `fix/<nom>`, fusionnées dans `dev` par pull request (`Closes #<n>` pour fermer l'issue).
- Messages de commit courts, à l'infinitif en majuscules : `ADD ...`, `FIX ...`.
