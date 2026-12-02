# ==========================================
# Tahap 1: Build Aset Frontend (Vite & Tailwind)
# ==========================================
FROM node:22-alpine AS frontend
WORKDIR /app

COPY package.json package-lock.json ./
RUN npm ci

COPY resources ./resources
COPY public ./public
COPY vite.config.js ./

RUN npm run build

# ==========================================
# Tahap 2: Runtime PHP 8.4 & FrankenPHP
# ==========================================
FROM dunglas/frankenphp:1-php8.4-bookworm

# Instal ekstensi PHP yang dibutuhkan Laravel
RUN install-php-extensions \
    pdo_mysql \
    pdo_pgsql \
    gd \
    intl \
    zip \
    bcmath \
    opcache

# Instal Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Instal dependensi Composer
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist

# Salin seluruh kode proyek Laravel
COPY . .

# Salin hasil build Vite (folder public/build) dari Tahap 1
COPY --from=frontend /app/public/build ./public/build

# Optimasi autoloader & atur hak akses folder storage/cache
RUN composer dump-autoload --optimize \
    && mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# Salin konfigurasi Caddyfile
COPY Caddyfile /etc/caddy/Caddyfile

CMD ["frankenphp", "run", "--config", "/etc/caddy/Caddyfile"]
