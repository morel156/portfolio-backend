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

# Le disque de Render est éphémère : on réécrit sur disque les uploads
# (images d'articles/projets, CV…) sauvegardés dans la base Neon.
echo "→ Restauration des médias uploadés depuis la base"
php artisan media:restore || true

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

# ─────────────────────────────────────────────────────────────────────────
# Worker de file d'attente (emails contact / newsletter / nouvel article).
# Render free ne permet pas de service worker séparé → on le lance en
# arrière-plan DANS ce conteneur. Les jobs sont stockés dans la base Neon :
# si le conteneur s'endort, ils sont traités au prochain réveil.
# La boucle relance le worker s'il s'arrête (--max-time le recycle chaque
# heure pour éviter les fuites mémoire).
# ─────────────────────────────────────────────────────────────────────────
echo "→ Worker de file (emails) en arrière-plan"
(
  while :; do
    php artisan queue:work database --sleep=3 --tries=3 --timeout=120 --max-time=3600 || true
    sleep 2
  done
) &

echo "→ Serveur en écoute sur 0.0.0.0:${PORT:-10000}"
exec php artisan serve --host 0.0.0.0 --port "${PORT:-10000}"
