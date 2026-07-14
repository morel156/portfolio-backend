#!/usr/bin/env sh
# ─────────────────────────────────────────────────────────────────────────
# Démarrage du conteneur sur Render.
# Les migrations/seeders tournent ICI (au runtime) car la base Neon n'est
# joignable qu'à l'exécution, pas pendant le build Docker.
# ─────────────────────────────────────────────────────────────────────────
set -e

echo "→ Publication des assets Filament + lien de stockage"
php artisan filament:assets || true
php artisan storage:link || true

echo "→ Migrations de la base"
php artisan migrate --force

echo "→ Seeders (non destructifs — préservent tes éditions admin)"
php artisan db:seed --class=HomeSectionsSeeder --force || true
php artisan db:seed --class=PageSectionsSeeder --force || true
# Contenu initial : seedé UNIQUEMENT si la base est vide (voir InitialContentSeeder).
php artisan db:seed --class=InitialContentSeeder --force || true
# Compte admin depuis ADMIN_EMAIL / ADMIN_PASSWORD.
php artisan db:seed --class=AdminUserSeeder --force || true

echo "→ Mise en cache config/routes"
php artisan config:cache || true
php artisan route:cache || true

echo "→ Serveur en écoute sur 0.0.0.0:${PORT:-10000}"
exec php artisan serve --host 0.0.0.0 --port "${PORT:-10000}"
