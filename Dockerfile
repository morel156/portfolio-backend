# ─────────────────────────────────────────────────────────────────────────
# Image de déploiement du backend Laravel + Filament sur Render (PostgreSQL).
# Render construit ce Dockerfile et lance l'entrypoint (migrations + serveur).
#
# PHP 8.4 : le composer.lock a été généré en local sous PHP 8.4 (Herd) et
# verrouille des paquets Symfony 8.1 qui exigent php >= 8.4.1. Une image 8.3
# fait donc échouer `composer install`.
# ─────────────────────────────────────────────────────────────────────────
FROM php:8.4-cli

# Dépendances système + extensions PHP nécessaires à Laravel / Filament / PostgreSQL.
RUN apt-get update && apt-get install -y --no-install-recommends \
      git unzip \
      libpq-dev libzip-dev libicu-dev libonig-dev \
      libpng-dev libjpeg-dev libfreetype6-dev \
  && docker-php-ext-configure gd --with-freetype --with-jpeg \
  && docker-php-ext-install -j"$(nproc)" \
      pdo pdo_pgsql pgsql mbstring bcmath intl zip gd exif \
  && rm -rf /var/lib/apt/lists/*

# Composer (copié depuis l'image officielle).
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# 1) Dépendances PHP d'abord (couche Docker mise en cache tant que composer.* ne change pas).
COPY composer.json composer.lock ./
RUN composer install --no-dev --prefer-dist --no-interaction \
      --no-scripts --no-autoloader

# 2) Code de l'application.
COPY . .

# 3) Autoload optimisé (sans scripts : filament:upgrade tourne au runtime dans l'entrypoint,
#    quand l'environnement est complet).
RUN composer dump-autoload --optimize --no-dev --no-scripts \
  && php artisan package:discover --ansi || true

# Droits d'écriture Laravel.
RUN chmod -R ug+rw storage bootstrap/cache

# Entrypoint : publie les assets, migre, seed (non destructif), puis sert l'app.
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

CMD ["/usr/local/bin/entrypoint.sh"]
