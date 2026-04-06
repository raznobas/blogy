# Blogy

Simple SSR blog on PHP 8.1+, MySQL, and Smarty.

## Setup

1. Install dependencies:

```bash
composer install
```

1. Configure database:

```bash
cp .env.example .env
# update DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD
```

1. Run schema and seed:

```bash
php scripts/migrate.php
php scripts/seed.php --check-idempotent
```

## Styles (SCSS)

Install frontend tooling:

```bash
npm install
```

Build production CSS:

```bash
npm run styles:build
```

Run watcher for local style development:

```bash
npm run styles:dev
```

## Run

Use your local PHP server:

```bash
php -S localhost:8000 -t public
```

## Docker

One-command container startup (web + app + mysql):

```bash
docker compose up -d --build
```

Initialize schema and seed data from the `app` container:

```bash
docker compose exec app php scripts/migrate.php
docker compose exec app php scripts/seed.php --check-idempotent
```

Open route:

- `http://localhost:8080/`

