# AGENTS.md: Rules for any AI assistant working on this repo

If you are an AI assistant (Claude, ChatGPT, Copilot, Cursor, Gemini, anything else), read this file fully BEFORE writing code. Also read `docs/DESIGN.md` and your person's section in `docs/TASKS.md`.

## The project
A restaurant website for a university Web App Development project (Group 4). It has a home page, About page, Menu page, Reservation form page and Contact page. The reservation form is processed by PHP and saved in a MySQL database.

The people using you are BEGINNERS. Write simple, readable code. Explain what you did in plain English. Never assume they know what a framework, build tool or terminal command is.

## Tech stack (strict)
- HTML5, CSS3, vanilla JavaScript, PHP 8, MySQL.
- Runs on XAMPP (Apache + MySQL). Pages are opened through `http://localhost/...`, never by double clicking a file.
- DO NOT use: React, Vue, Next.js, Tailwind, Bootstrap, jQuery, npm, Node, build tools, or any CSS/JS framework.
- Allowed from a CDN: Google Fonts only.

## Folder structure (do not change it)
```
index.php  about.php  menu.php  reservation.php  contact.php
process_reservation.php
includes/   header.php  footer.php  db.php  functions.php
css/        style.css (global)  home.css  about.css  menu.css  reservation.css  contact.css
js/         main.js  reservation.js
images/     hero/  about/  menu/  ui/
database/   schema.sql  seed.sql
docs/       DESIGN.md  TASKS.md  CREDITS.md
```
- Never rename, move or delete files or folders.
- File names are lowercase with no spaces.

## Hard rules
1. **Only edit the files listed for your person in `docs/TASKS.md`.** If you think another file needs a change, say so to the user and stop. Do not edit it.
2. **Never edit** `includes/header.php`, `includes/footer.php`, `includes/db.php`, or the `:root` variables in `css/style.css`. Only the team leader changes those.
3. Every page already has this start and end. Keep it:
   ```php
   <?php
   $page_title = 'Menu';
   $page_css   = 'menu.css';
   include 'includes/header.php';
   ?>
   ... your page content ...
   <?php include 'includes/footer.php'; ?>
   ```
   Do not write your own `<html>`, `<head>` or nav in a page.
4. Page specific CSS goes in that page's own CSS file (example: `css/menu.css`). Never put page CSS in `style.css`.
5. Use the CSS variables from `style.css` (colors, fonts, spacing). Never hard code a new color or font.
6. Do not reformat or rewrite whole files. Make the smallest change that does the job.
7. Do not add libraries, plugins or new dependencies.
8. No lorem ipsum. Use the real content from `docs/DESIGN.md` or ask the user for it.
9. Add short plain English comments above each section of code.
10. Prices are in Naira, written like `₦3,500`.

## Quality rules
- **Mobile first.** Style for phones first, then add `@media (min-width: 768px)` and `@media (min-width: 1024px)`.
- **Accessibility.** Every `<img>` has a meaningful `alt`. Every form input has a `<label>`. Use semantic tags (`<header> <nav> <main> <section> <footer>`). One `<h1>` per page.
- **Images.** Only use files in `images/`. JPG or WebP, under 300KB each. Add `loading="lazy"` except on the hero image.
- **Links.** Use relative links (`menu.php`, not `/menu.php` or full URLs).
- **No emoji as icons.** No inline styles. No `!important`.

## PHP and database rules (important for the form)
- Forms use `method="POST"`.
- ALWAYS validate on the server in PHP, even if JavaScript already validated.
- ALWAYS use PDO prepared statements. Never put user input straight into an SQL string.
- ALWAYS wrap output of user data in `htmlspecialchars()`.
- Validation for the reservation form: name (required, 2 to 60 chars), phone (required, valid Nigerian style number), email (optional but valid if filled), date (required, today or later), time (required, within opening hours), party size (required, 1 to 20).
- On error: go back to the form, show clear messages, keep the values the user already typed.
- On success: show a confirmation with the reservation details.
- Database login lives in `config.php`, which is NOT committed. Copy `config.sample.php` to `config.php`. Never commit passwords.

## How to answer the user
1. Say in 2 or 3 sentences what you are going to do.
2. Give the code for ONE file at a time, with the file path as a heading.
3. Tell them exactly where to paste it and how to test it in the browser.
4. If something is unclear, ask a question instead of guessing.

## Before you say you are done, check
- [ ] Only my assigned files were changed
- [ ] Page works at phone width (375px) and desktop width
- [ ] No console errors in the browser
- [ ] All images have alt text
- [ ] Looks like `docs/DESIGN.md`, not like a generic template
