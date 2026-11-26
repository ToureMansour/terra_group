# TERRA Group — Site institutionnel

Application Laravel complète pour le site public et l’administration de TERRA Group : cartographie/SIG, télédétection, collecte et gestion de données, développement web, communication graphique et formation.

## Stack

- Laravel 13 / PHP 8.4
- MySQL 8
- Eloquent ORM, migrations, seeders, Form Requests
- Blade, HTML5, CSS3, JavaScript natif
- Vite pour le build des assets
- Interface publique bilingue FR/EN
- Administration authentifiée en français

## Démarrage local

Prérequis : PHP 8.3+, Composer, Node.js/npm, MySQL.

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Créer la base MySQL `terra_group`, puis configurer `.env` :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=terra_group
DB_USERNAME=root
DB_PASSWORD=
APP_URL=http://localhost:8000
```

Initialiser la base et les contenus de démonstration institutionnels :

```bash
php artisan migrate:fresh --seed
npm run build
php artisan admin:create
php artisan serve
```

- Site public : `http://localhost:8000/fr` puis `http://localhost:8000/en`
- Administration : `http://localhost:8000/admin`

`php artisan admin:create` demande le nom, l’e-mail et le mot de passe de façon interactive et sécurisée. Aucun compte ni mot de passe par défaut n’est créé automatiquement.

## Contenus initialisés

Les seeders créent :

- les 3 départements institutionnels ;
- le catalogue complet des prestations par domaine ;
- les formations ;
- les catégories de réalisations et d’actualités ;
- les paramètres généraux, SEO et textes d’accueil/à propos.

Les pages Réalisations et Actualités démarrent volontairement vides : elles sont remplies depuis l’administration après validation des vrais projets et publications.

## Administration

Modules disponibles sous `/admin` :

- Tableau de bord
- Départements
- Prestations
- Formations
- Réalisations
- Actualités
- Messages de contact
- Médiathèque
- Paramètres généraux, coordonnées, réseaux sociaux, SEO, textes d’accueil et à propos

Les images téléversées sont stockées dans `public/uploads` via le disque `public_direct`, ce qui évite de dépendre d’un lien symbolique `storage` sur un hébergement mutualisé.

## Multilingue et SEO

- Préfixes d’URL : `/fr/...` et `/en/...`
- Le contenu métier possède des champs `*_fr` et `*_en`
- Les libellés d’interface sont dans `lang/fr` et `lang/en`
- Balises `hreflang`, canonical, Open Graph et sitemap : `/sitemap.xml`
- `public/robots.txt` autorise le site et exclut `/admin`

## Commandes utiles

```bash
php artisan migrate:fresh --seed   # réinitialiser et reseeder
php artisan test                   # tests PHPUnit
npm run build                      # build Vite production
npm run dev                        # serveur Vite dev
vendor/bin/pint                    # formatage PHP Laravel Pint
php artisan route:list             # routes
php artisan view:clear             # vider le cache des vues
php artisan config:cache           # production : cache config
php artisan route:cache            # production : cache routes
php artisan view:cache             # production : cache vues
```

## Déploiement sur hébergement mutualisé

Préparation côté développement :

1. Configurer `.env` en production : `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://domaine`, identifiants MySQL réels.
2. Exécuter `npm run build` et conserver `public/build`.
3. Télécharger le projet sur l’hébergement.
4. Placer le document root sur le dossier `public` si l’hébergeur le permet ; sinon adapter la configuration Apache/Nginx pour pointer vers `public/index.php`.
5. Rendre inscriptibles `storage/` et `bootstrap/cache/`.
6. Rendre inscriptible `public/uploads/`.
7. Exécuter les migrations : `php artisan migrate --force`.
8. Créer le premier administrateur : `php artisan admin:create`.
9. Mettre en cache : `php artisan config:cache && php artisan route:cache && php artisan view:cache`.
10. Activer SSL/HTTPS et forcer la redirection HTTP → HTTPS.
11. Prévoir des sauvegardes régulières de la base MySQL et du dossier `public/uploads`.

Ne pas déployer `.env`, `vendor/` de développement, `node_modules/`, `tests/` ou les fichiers d’outils locaux.

## Vérifications déjà effectuées

- `php artisan migrate:fresh --seed` : OK sur MySQL 8.4
- `php artisan test` : 10 tests, 63 assertions
- `npm run build` : OK
- Pages publiques FR/EN, contact, sitemap, robots et admin : vérifiées en local
