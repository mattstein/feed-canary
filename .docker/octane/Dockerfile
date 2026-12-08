# Web: FrankenPHP serving the app, deployed as a Coolify Application for health-gated rolling
# deploys. Laravel Octane runs it in worker mode: each worker boots the app once and serves
# requests from memory.

FROM serversideup/php:8.5-frankenphp

ENV PHP_OPCACHE_ENABLE=1
ENV AUTORUN_ENABLED=true

USER root

RUN install-php-extensions pcntl pdo_pgsql redis

RUN apt-get update && \
    apt-get install -y zip unzip git && \
    curl -sL https://deb.nodesource.com/setup_22.x | bash - && \
    apt-get install -y nodejs && \
    rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html

COPY --chown=www-data:www-data composer.json composer.lock package*.json ./

USER www-data

RUN --mount=type=cache,target=/root/.composer \
    composer install --prefer-dist --no-interaction --optimize-autoloader --no-dev

RUN --mount=type=cache,target=/root/.npm \
    npm ci --prefer-offline

COPY --chown=www-data:www-data . /var/www/html

RUN npm run build

ENV AUTORUN_LARAVEL_MIGRATION=true

# The script each Octane worker runs. Octane would write it on start too; built in, it's owned and in place before then.
RUN cp vendor/laravel/octane/src/Commands/stubs/frankenphp-worker.php public/frankenphp-worker.php

# Octane records the running server here, and octane:status and octane:reload read it. storage/ can be shared with
# the outgoing web container during a rolling deploy, so each container keeps its own.
ENV OCTANE_STATE_FILE=/tmp/octane-server-state.json

# serversideup's Caddyfile, not Octane's own: it keeps the image's trusted proxies, headers and /healthcheck. Octane
# sets LARAVEL_OCTANE=1 when it starts FrankenPHP, which points that Caddyfile's php_server at the worker script.
# --port must match the image's CADDY_HTTP_PORT. The entrypoint's automations (migrations) still run first.
# Each worker is replaced after 500 requests, so memory a request leaves behind can't build up.
CMD ["php", "artisan", "octane:start", \
    "--server=frankenphp", \
    "--port=8080", \
    "--caddyfile=/etc/frankenphp/Caddyfile", \
    "--max-requests=500"]
