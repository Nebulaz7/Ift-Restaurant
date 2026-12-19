# Restaurant Website (Group 4)

University Web App Development project. A responsive restaurant website built with HTML, CSS, JavaScript, PHP and MySQL.

## Pages
Home, About, Menu, Reservation, Contact.

## Structure
- `frontend/` : HTML, CSS, JavaScript and images (what visitors see)
- `backend/` : PHP form processing and database connection
- `database/` : SQL files
- `docs/` : design guide, task list, content, credits, testing, report

## How to run
See [CONTRIBUTING.md](CONTRIBUTING.md) for the full setup. Short version:
1. Install XAMPP and start Apache and MySQL.
2. Put this folder in `htdocs`.
3. Import `database/table.sql` in phpMyAdmin.
4. Copy `backend/config/config.sample.php` to `backend/config/config.php`.
5. Open `http://localhost/Ift-Restaurant/`.

## Forms processed by PHP
- Reservation form (`frontend/pages/reservation.html` posts to `backend/process_reservation.php`).

## Live deployment (Azure VM)
The site is also running on an Ubuntu VM (`ssh nocturne`).

- URL: `https://ift.20.164.202.119.nip.io/` (HTTPS via Caddy, free nip.io hostname for the VM IP; `http://20.164.202.119/` still works)
- Web server: Caddy 2 (serves the files and sends `.php` to PHP)
- PHP: 8.1 FPM with `pdo_mysql`
- Database: MySQL 8 (`ift_restaurant`)
- App folder on the server: `/srv/ift-restaurant`
- Database login: `/srv/ift-restaurant/backend/config/config.php` (created on the VM, never committed)

### One time server setup
1. Install `php8.1-fpm`, `php8.1-cli`, `php8.1-mysql`, `php8.1-mbstring` and `mysql-server`.
2. Put the site files in `/srv/ift-restaurant`.
3. Import `database/table.sql` and `database/seed.sql` into MySQL.
4. Create a MySQL user (for example `ift_user`) with `SELECT, INSERT` on `ift_restaurant.*`.
5. Copy `backend/config/config.sample.php` to `backend/config/config.php` and fill in the database values. Keep this file private (`www-data:www-data`, `600`).
6. Add this block to `/etc/caddy/Caddyfile`, then reload Caddy (`sudo systemctl reload caddy`):

```caddy
ift.20.164.202.119.nip.io {
    root * /srv/ift-restaurant
    encode zstd gzip
    php_fastcgi unix//run/php/php8.1-fpm.sock
    file_server
}

http://20.164.202.119 {
    root * /srv/ift-restaurant
    encode zstd gzip
    php_fastcgi unix//run/php/php8.1-fpm.sock
    file_server
}
```

### Updating the live site
Copy the changed files from the repo to `/srv/ift-restaurant` on the VM. Do not overwrite the server's `backend/config/config.php`.

## Prototype features
TODO: list anything that is only a prototype.

## Team
See `docs/TASKS.md`.

## Rules for AI tools
See [AGENTS.md](AGENTS.md) and [docs/DESIGN.md](docs/DESIGN.md).
