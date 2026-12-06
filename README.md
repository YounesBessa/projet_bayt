# BAYT – childcare marketplace (school project)

> *Projet Garde d'enfant : BAYT met en relation des parents et des professionnels de la garde d'enfants.*

School project (March–April 2021) on the theme of the "uberisation" of work and the
collaborative economy. BAYT lets childcare professionals (nurseries, childminders,
babysitters) publish their location, and lets parents find them on a map, see their
details and register their children.

This repository is a fork of the team repository
[nfs-projects/nfs__projet_bayt](https://github.com/nfs-projects/nfs__projet_bayt).
It is written in plain PHP with a small hand-made MVC structure (no framework).

## Team and my contributions

Planned split (from the original README):
- Front-end: Younès B., Benjamin H.
- Back-end: Taïr F., Allan L.

In the git history, almost all of the code (MVC core, router, authentication, map,
dashboard, children, single page, most of the CSS) was committed by Allan L.
(`hhhallan`, 34 of 40 commits); Taïr F. (`TairFall`) committed the first
parent/professional sign-up.

**My part ([YounesBessa](https://github.com/YounesBessa)) is small: 3 commits on the last
day (2 April 2021), all styling:** the login/sign-up/child forms and the location form
(`App/Views/auth/*`, `kid.php`, `localisation.php`, `style.css`), the dashboard button in
the header and the login button.

## Features

- Two kinds of accounts, each with sign-up and login: **parents** (`user_part`) and
  **professionals** (`user_pro`, role: nursery, childminder or babysitter).
- **Home page map** (Leaflet + OpenStreetMap): search a place (Nominatim geocoding) and see
  the professionals as colour-coded markers with a popup (name, role, e-mail, phone,
  link to the detail page).
- **Professional detail page** (`?page=single&id=…`) with the address reverse-geocoded
  from the stored coordinates.
- **Dashboard** depending on the role:
  - professionals set their location from an address (geocoded in the browser, then
    saved as lat/lon);
  - parents add children (name, birth date, medical issues, allergies, two emergency
    contacts) and list them.
- Static pages: about, team/contact.

## Tech stack

- PHP 8.1+ (tested on PHP 8.4; namespaces, PSR-4-like autoloader, PDO/MySQL)
- Hand-made MVC: `Core/` (App, Autoloader, Controller, Model, Database), `App/`
  (controllers, models, views), a `switch` router in `Config/routeur.php`
- JavaScript: jQuery 3.8, Leaflet 1.9, Nominatim API, Fetch
- HTML/CSS

## Project structure

```
public/index.php          front controller (defines ROOT, loads Core\App and the router)
Config/routeur.php        ?page=… routing
Config/DbConfig.php       database settings (+ optional DbConfig.local.php override)
Core/                     framework-like base classes
App/Controller/           Home, User (auth), Kid, Localisation
App/Model/                UserModelParent, UserModelPro, KidModel, LocalisationModel
App/Views/                templates (default.php = layout) and assets (css, js, img)
database.sql              MySQL schema (user_part, user_pro, enfants)
```

## Running locally

Requirements: PHP 8.1 or later (tested on 8.4) with `pdo_mysql`, MySQL or MariaDB.

1. Create the database:
   ```bash
   mysql -u root -p < database.sql
   ```
2. Database credentials: the defaults in `Config/DbConfig.php` are `root` with no password
   on `localhost` (XAMPP/MAMP). For other credentials, copy
   `Config/DbConfig.local.example.php` to `Config/DbConfig.local.php` (ignored by git)
   and edit it.
3. Serve the **project root** (the views load their assets with `../App/Views/assets/…`,
   so `public/` alone is not enough):
   ```bash
   php -S localhost:8000
   ```
   then open <http://localhost:8000/public/index.php>.
   With XAMPP, put the folder in `htdocs/` and open
   `http://localhost/projet_bayt/public/index.php`.

The map and address features need internet access (OpenStreetMap tiles, Nominatim, CDNs).

## Limitations

- Unfinished in places: the "what are you looking for" filter on the home page, and the
  "Mes factures", "Planning" and "Mes paiements" dashboard tiles do nothing.
- All JavaScript files are loaded on every page, so pages without a map or form log
  errors in the console.
- Phone numbers are stored as integers (the leading 0 is re-added in the views).
- The children list loads every child and filters by user in the view.
- No CSRF protection; data is HTML-encoded before being stored rather than on output.
