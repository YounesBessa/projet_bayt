# BAYT

A childcare marketplace: parents find nurseries, childminders and babysitters on a map, book a time slot for their child, and both sides track bookings, invoices and payments.

**Live demo:** https://bayt.demo.younesbessa.com (demo account in “Run it locally”, data resets nightly)

![BAYT home page: search form, list of professionals and map of Rouen](docs/screenshots/main.webp)

> School project (NFactory School, Rouen, March–April 2021), team of 4 — my role: front-end (forms and dashboard styling). Most of the original code is by teammate Allan L. ([hhhallan](https://github.com/hhhallan)). Reworked in 2026 (security fixes, bookings, invoices, demo).

## Features

- **Map search**: type an address, pick a type of care (nursery, childminder, babysitter) and get the professionals sorted by distance, on a Leaflet / OpenStreetMap map.
- **Professional profiles** with description, hourly rate, address, contact details and a booking form.
- **Bookings**: parents request a slot for one of their children; the professional accepts or declines it from their **planning**; parents can cancel.
- **Invoices and payments**: every finished booking becomes an invoice (printable); the professional marks it as paid and the parent sees what is left to pay.
- **Two account types** (parents and professionals) with children records (allergies, medical notes, emergency contacts) and a profile page.
- French interface, responsive down to mobile.

| Search results | Professional dashboard | Mobile |
|---|---|---|
| ![Babysitters sorted by distance from a searched place](docs/screenshots/search.webp) | ![Babysitter dashboard with planning, invoices and upcoming bookings](docs/screenshots/dashboard.webp) | ![Mobile view of the map and nursery list](docs/screenshots/mobile.webp) |

## Tech stack

**PHP 8.4 (hand-made MVC, no framework) · MariaDB / MySQL · jQuery 3.8 · Leaflet 1.9 · OpenStreetMap / Nominatim · Docker**

## Run it locally

```bash
docker compose -f compose.demo.yaml up -d --build
```

Open <http://localhost:4250>. The database is created and filled with demo data on first start
(about 20 professionals around Rouen, 8 families, 30 bookings).

| Demo account | E-mail | Password |
|---|---|---|
| Parent (Sophie Martin) | `parent.demo@example.com` | `demo-password` |
| Babysitter (Camille Lefèvre) | `sitter.demo@example.com` | `demo-password` |

Reset the demo data (e.g. nightly cron): `docker compose -f compose.demo.yaml exec app php bin/reset.php`.
Tests: `docker compose -f compose.demo.yaml exec app php tests/run.php`.

Without Docker: PHP 8.1+ with `pdo_mysql` and MySQL/MariaDB, create an empty `bayt` database, set the `DB_*` variables (or
`Config/DbConfig.local.php`), run `php bin/reset.php`, then `php -S localhost:8000 -t public`.

## How it works

```
browser ──▶ public/index.php ──▶ Config/routeur.php (?page=…) ──▶ App/Controller ──▶ App/Model ──▶ MariaDB
   │                                                                   │
   │                                                                   └──▶ App/Views (layout default.php, escaped with e())
   └── public/assets/js (per page): home.js map search, single.js mini-map, localisation.js address geocoding (Nominatim)
```

- Each page loads only the scripts it needs; the map data comes from `?page=map` (JSON, filterable by `role`).
- Every POST form carries a CSRF token (`Core\Csrf`); data is stored raw and escaped on output.
- Logins and sign-ups are rate limited (`Core\RateLimiter`, table `rate_limits`); sessions are regenerated on login.
- With `APP_DEMO=1` a banner is shown, demo credentials are pre-filled, and notification e-mails are written to
  `storage/logs/mail.log` instead of being sent.

<details>
<summary>Project structure</summary>

```
public/                 web root: index.php (front controller) + assets (css, js, logo)
Config/                 routeur.php (?page=… switch), DbConfig.php (env vars / local override)
Core/                   App, Autoloader, Controller, Model, Database, Auth, Csrf, Flash,
                        RateLimiter, Mailer, helpers.php (e(), phone/date/money formatting)
App/Controller/         Home, User (auth, profile), Kid, Localisation (map), Booking
App/Model/              UserModelParent, UserModelPro, KidModel, BookingModel
App/Views/              templates (default.php = layout), auth/, bookings/
bin/reset.php           drop + create schema + demo seed (--no-seed, --if-empty)
bin/migrate.php         upgrade a 2021 database (migrations/*.sql)
database.sql            current schema
migrations/             phone numbers as strings, decode HTML-encoded data, bookings
tests/run.php           dependency-free unit tests (helpers, CSRF, mailer)
Dockerfile, compose.demo.yaml, docker/   demo image (php:8.4-apache) + MariaDB 11.8
```
</details>

<details>
<summary>Configuration</summary>

Copy `.env.example` to `.env` to override the compose defaults.

| Variable | Default | Description |
|---|---|---|
| `APP_DEMO` | `1` (compose) | Demo mode: banner, pre-filled demo accounts, e-mails only logged |
| `MAIL_ENABLED` | `0` | `1` sends notifications with PHP `mail()` (ignored in demo mode) |
| `MAIL_FROM` | `no-reply@bayt.localhost` | Sender address of notifications |
| `APP_PORT` | `4250` | Host port of the demo |
| `DB_HOST`, `DB_PORT` | `localhost`, `3306` | Database server (`db` in compose) |
| `DB_NAME`, `DB_USER`, `DB_PASSWORD` | `bayt`, `root`, empty | Database credentials (compose: `bayt` / `change-me`) |
</details>

## Notes

- Address search and the map need internet access: tiles come from OpenStreetMap and geocoding from the public
  Nominatim service, whose usage policy limits it to light use (about one request per second).
- Payments are not processed online: the professional records that a booking was paid (cash, transfer, CESU…).

## Team & credits

- Team (NFactory School, 2021): Benjamin H. (project lead), [Allan L. / hhhallan](https://github.com/hhhallan) (back-end,
  34 of the 40 original commits: MVC core, router, authentication, map, dashboard, children, profile page),
  [Taïr F. / TairFall](https://github.com/TairFall) (back-end, first parent/professional sign-up),
  [Younès B. / YounesBessa](https://github.com/YounesBessa) (front-end: styling of the login, sign-up, child and
  location forms, header buttons).
- Original team repository: [nfs-projects/nfs__projet_bayt](https://github.com/nfs-projects/nfs__projet_bayt)
  (formerly `hhhallan/projet_bayt`), also forked as [needforschool/bayt](https://github.com/needforschool/bayt).
- Map data © [OpenStreetMap](https://www.openstreetmap.org/copyright) contributors, maps by [Leaflet](https://leafletjs.com/).
- All demo people, e-mails (`@example.com`) and phone numbers (ARCEP ranges reserved for fiction) are fictitious.
