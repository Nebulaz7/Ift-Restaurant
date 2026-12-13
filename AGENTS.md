# AGENTS.md: Rules for any AI assistant working on this repo

If you are an AI assistant (Claude, ChatGPT, Copilot, Cursor, Gemini, anything else), read this file fully BEFORE writing code. Also read `docs/DESIGN.md` and your person's section in `docs/TASKS.md`.

## The project
A restaurant website for a university Web App Development project (Group 4). It has a home page, About page, Menu page, Reservation form page and Contact page. The reservation form is processed by PHP and saved in a MySQL database.

The people using you are BEGINNERS. Write simple, readable code. Explain what you did in plain English. Never assume they know what a framework, build tool or terminal command is.

## Tech stack (strict)
- Frontend: plain HTML5, CSS3 and vanilla JavaScript.
- Backend: PHP 8 and MySQL.
- Runs on XAMPP (Apache + MySQL). Open pages through `http://localhost/Ift-Restaurant/frontend/index.html`, never by double clicking a file.
- DO NOT use: React, Vue, Next.js, Tailwind, Bootstrap, jQuery, npm, Node, build tools, or any CSS/JS framework.
- Allowed from a CDN: Google Fonts only.

## Separation of concerns (the most important rule)
- `frontend/` is what the visitor sees: HTML, CSS, JS, images. **No PHP and no SQL in here.**
- `backend/` is what the server does: form processing, validation, database access. **No page design in here** (the only exception is the small result pages in `backend/views/`).
- `database/` holds `.sql` files only.
- The frontend talks to the backend ONLY through the form `action` (a POST to `backend/process_reservation.php`).

## Folder structure (do not change it)
```
frontend/
  index.html
  pages/        about.html  menu.html  reservation.html  contact.html
  css/          base.css (global)
  css/pages/    home.css  about.css  menu.css  reservation.css  contact.css
  js/           main.js (global)
  js/pages/     reservation.js
  assets/images/  hero/  about/  menu/  ui/
backend/
  process_reservation.php   (the form posts here)
  config/       config.sample.php  db.php  (config.php is never committed)
  helpers/      validator.php  view.php
  views/        reservation_success.php  reservation_error.php
database/       table.sql  seed.sql
docs/           DESIGN.md  TASKS.md  CONTENT.md  TESTING.md  credits/  report/  presentation/
```
- Never rename, move or delete files or folders.
- File names are lowercase with no spaces.

## Paths (beginners get these wrong, be careful)
- `frontend/index.html` links to `pages/about.html` and uses `css/base.css`.
- Files inside `frontend/pages/` link to `../index.html`, `menu.html` (same folder) and use `../css/base.css`, `../assets/images/menu/jollof.jpg`.
- Form in `frontend/pages/reservation.html` posts to `../../backend/process_reservation.php`.

## Hard rules
1. **Only edit the files listed for your person in `docs/TASKS.md`.** If you think another file needs a change, tell the user and stop. Do not edit it.
2. **Never edit** the header or footer blocks, `frontend/css/base.css`, `frontend/js/main.js`, anything in `backend/` or `database/`. Only the team leader changes those.
3. Every HTML page already has a header, a `<main>` and a footer. **Edit only between the `PAGE CONTENT` comment markers** inside `<main>`. Do not touch `<head>`, the nav or the footer.
4. Page specific CSS goes in that page's own file in `frontend/css/pages/`. Never put page CSS in `base.css`.
5. Use the CSS variables from `base.css` (colors, fonts, spacing). Never hard code a new color or font.
6. Do not reformat or rewrite whole files. Make the smallest change that does the job.
7. Do not add libraries, plugins or new dependencies.
8. No lorem ipsum. Use the real content from `docs/CONTENT.md` or ask the user for it.
9. Add short plain English comments above each section of code.
10. Prices are in Naira, written like `₦3,500`.

## Quality rules
- **Mobile first.** Style for phones first, then add `@media (min-width: 768px)` and `@media (min-width: 1024px)`.
- **Accessibility.** Every `<img>` has a meaningful `alt`. Every form input has a `<label>`. Use semantic tags (`<section> <article> <ul>`). One `<h1>` per page (already in the template).
- **Images.** Only use files in `frontend/assets/images/`. JPG or WebP, under 300KB each. Add `loading="lazy"` except on the hero image.
- **No emoji as icons.** No inline styles. No `!important`.

## PHP and database rules (leader only, for the form)
- The form uses `method="POST"`.
- ALWAYS validate on the server in PHP, even if JavaScript already validated.
- ALWAYS use PDO prepared statements. Never put user input straight into an SQL string.
- ALWAYS wrap output of user data in `htmlspecialchars()` (the `e()` helper).
- Validation for the reservation form: name (required, 2 to 60 chars), phone (required, valid Nigerian style number), email (optional but valid if filled), date (required, today or later), time (required, within opening hours), party size (required, 1 to 20).
- On error: show the error page with a "Go back and fix" button that uses `history.back()` so typed values are kept.
- On success: show a confirmation with the reservation details.
- Database login lives in `backend/config/config.php`, which is NOT committed. Never commit passwords.

## How to answer the user
1. Say in 2 or 3 sentences what you are going to do.
2. Give the code for ONE file at a time, with the file path as a heading.
3. Tell them exactly where to paste it and how to test it in the browser.
4. If something is unclear, ask a question instead of guessing.

## Before you say you are done, check
- [ ] Only my assigned files were changed
- [ ] Page works at phone width (375px) and desktop width
- [ ] No console errors in the browser
- [ ] All images have alt text and are listed in my credits file
- [ ] Looks like `docs/DESIGN.md`, not like a generic template
