# Seaward Properties

A WordPress portfolio project: a custom block theme and plugin for **Seaward Properties**, a fictional Cape Town estate agency.
Seaward is not a real business. All photos will be free-licence stock.

> Work in progress. Full write-up, screenshots, Lighthouse scores and a Playground demo arrive with v1.0.

## Stack

WordPress 6.6+ · PHP 8.2 · MySQL 8 · block theme (`theme.json` v3) · custom blocks with the Interactivity API · Docker · WP-CLI · PHPCS (WordPress-Extra) · GitHub Actions

## Run locally

Requires Docker.

```sh
cp .env.example .env
docker compose up -d
docker compose run --rm cli sh /scripts/setup.sh
```

| Service | URL |
|---|---|
| Site | http://localhost:8080 (admin: `admin` / `password`) |
| phpMyAdmin | http://localhost:8081 |
| Mailpit (local email) | http://localhost:8025 |

## Coding standards

```sh
docker run --rm -v "$PWD:/app" -w /app composer:2 sh -c "composer install && vendor/bin/phpcs"
```

## Layout

```
theme/seaward/          block theme
plugin/seaward-core/    post types, meta, REST routes, blocks
docker/mu-plugins/      local-only helpers (Mailpit SMTP)
bin/setup.sh            WP-CLI setup, run inside the cli container
```
