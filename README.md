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

## Prototype features
TODO: list anything that is only a prototype.

## Team
See `docs/TASKS.md`.

## Rules for AI tools
See [AGENTS.md](AGENTS.md) and [docs/DESIGN.md](docs/DESIGN.md).
