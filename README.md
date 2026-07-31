# Portfolio Backend

API REST (Laravel) qui alimente en contenu un site portfolio, avec un panneau d'administration intégré pour tout gérer sans toucher au code.

## À quoi ça sert

Ce projet n'est pas un site en lui-même : c'est le backend qui sert de source de vérité pour un site portfolio front-end séparé (consommé en JSON via `/api`). Il expose publiquement :

- **`GET /api/settings`** — contenu éditable du site (H1 du hero, menu, coordonnées de contact, réseaux sociaux, SEO...)
- **`GET /api/projects`**, **`GET /api/projects/{slug}`** — projets du portfolio
- **`GET /api/skills`**, **`GET /api/skills/{category}`** — compétences, filtrables par catégorie
- **`GET /api/blog`**, **`GET /api/blog/{slug}`**, **`GET /api/blog/category/{category}`** — articles de blog
- **`GET /api/experiences`** — expériences professionnelles
- **`GET /api/formations`** — parcours de formation
- **`GET /api/testimonials`** — témoignages
- **`GET /api/services`** — services proposés
- **`POST /api/contact`** — formulaire de contact (honeypot anti-bot, limité à 5 requêtes/min, notifie l'admin par e-mail en file d'attente)
- **`POST /api/newsletter`** — inscription newsletter (limitée à 5 requêtes/min)
- **`POST /api/track`** — traçage de visiteurs (limité à 60 requêtes/min)

Une route web (`/newsletter/unsubscribe/{token}`) gère le désabonnement en un clic depuis les e-mails envoyés. Une autre (`/storage/{path}`) sert de filet de sécurité : si un média uploadé a disparu du disque (hébergeurs à disque éphémère, effacé à chaque redéploiement), il est resservi depuis une copie stockée en base (`MediaBlob`) et réécrit sur disque au passage.

### Administration (Filament)

Toute la gestion de contenu passe par un back-office [Filament 4](https://filamentphp.com/) (accessible sous `/admin` par défaut) : ressources CRUD pour les projets, compétences, articles de blog, expériences, formations, témoignages, services, messages de contact, réglages du site, abonnés à la newsletter et visiteurs — plus des widgets de statistiques (nombre de visites, graphique de fréquentation).

## Stack technique

- **PHP** 8.3+
- **Laravel** 13
- **Filament** 4 (panneau d'administration)
- **SQLite** par défaut en local (configurable en MySQL/PostgreSQL via `.env`)
- File d'attente base de données (`QUEUE_CONNECTION=database`) pour l'envoi asynchrone des e-mails
- Envoi d'e-mails via [Brevo](https://www.brevo.com) en production (le SMTP sortant classique est souvent bloqué chez les hébergeurs comme Render)
- Vite pour la compilation des assets du panneau d'admin

## Installation en local

Prérequis : PHP 8.3+, Composer, Node.js/npm.

```bash
# 1. Cloner et installer les dépendances
git clone https://github.com/morel156/portfolio-backend.git
cd portfolio-backend
composer install
npm install

# 2. Configurer l'environnement
cp .env.example .env
php artisan key:generate

# 3. Base de données (SQLite par défaut)
touch database/database.sqlite
php artisan migrate

# 4. Compiler les assets
npm run build
```

Le projet fournit aussi un script Composer tout-en-un qui enchaîne ces étapes :

```bash
composer run setup
```

### Lancer le serveur de développement

```bash
composer run dev
```

Cette commande démarre en parallèle le serveur PHP (`php artisan serve`), le worker de file d'attente (`php artisan queue:listen`), les logs en direct (`php artisan pail`) et Vite (`npm run dev`).

Sans le script Composer, il est possible de lancer chaque brique séparément :

```bash
php artisan serve          # serveur HTTP
php artisan queue:listen   # traitement des e-mails en file
npm run dev                # assets front (panneau admin)
```

### Variables d'environnement notables

- `MAIL_MAILER` — `log` en local, `brevo` en production (nécessite `BREVO_API_KEY` et un expéditeur `MAIL_FROM_ADDRESS` vérifié dans Brevo)
- `DB_CONNECTION` — `sqlite` par défaut, adaptable en MySQL/PostgreSQL
- CORS (`config/cors.php`) : origines autorisées en local (`localhost`, `127.0.0.1`, réseau local) — à restreindre au domaine exact du site en production

### Tests

```bash
composer run test
```

## Structure notable

- `app/Models` — `Project`, `Skill`, `BlogPost`, `Experience`, `Formation`, `Testimonial`, `Service`, `Contact`, `Setting`, `Subscriber`, `Visitor`, `MediaBlob`
- `app/Http/Controllers` — contrôleurs API publics (un par ressource ci-dessus)
- `app/Filament/Resources` — ressources d'administration correspondantes
- `routes/api.php` — routes publiques de l'API
- `routes/web.php` — désabonnement newsletter et filet de sécurité pour les médias
- `database/migrations` — schéma des tables (projets, compétences, blog, contacts, réglages, visiteurs, abonnés, blobs média...)
