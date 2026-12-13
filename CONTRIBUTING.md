# CONTRIBUTING.md: Beginner guide

## 1. One time setup
1. Install **XAMPP** (Apache + MySQL + PHP), **VS Code** and **Git**.
2. Open the XAMPP folder, then `htdocs`. Open a terminal there and run:
   ```
   git clone https://github.com/Nebulaz7/Ift-Restaurant.git
   ```
3. Start **Apache** and **MySQL** in the XAMPP control panel.
4. Open `http://localhost/phpmyadmin`, click Import and choose `database/table.sql`, then `database/seed.sql`.
5. In `backend/config/`, copy `config.sample.php` to `config.php` (the leader will tell you the values).
6. Open `http://localhost/Ift-Restaurant/` in your browser. If you see the site, you are ready.

## 2. Daily workflow
Always make your own branch. Never work on `main`.

```
git checkout main
git pull
git checkout -b yourname-task      # example: dave-menu-page
```

Work on your files only (see `docs/TASKS.md`). Inside an HTML page, edit only between the `PAGE CONTENT` comments. Check in the browser often. When something works:

```
git add .
git commit -m "Add menu page starter"
git push -u origin yourname-task
```

Then open GitHub, click "Compare & pull request", and tell the leader. The leader reviews and merges.

Before you start working each day: `git checkout main`, `git pull`, then `git checkout yourname-task`, `git merge main`.

**If Git confuses you:** send your files to the leader on WhatsApp. That is better than breaking the repo.

## 3. Using AI to help (read this)
AI is allowed, but you are responsible for what you submit. Your lecturer may ask you to explain your code.

1. Start every new AI chat by pasting the full contents of `AGENTS.md` and `docs/DESIGN.md`, then your section of `docs/TASKS.md`.
2. Use this starter prompt:
   > I am a beginner. Here are my project rules (AGENTS.md), the design guide (DESIGN.md) and my task. Build only my assigned file, step by step. Explain each part in simple words. Do not use any framework.
3. Ask it to **explain** the code, not only write it. If you do not understand a line, ask "what does this line do?"
4. If you use Cursor, Copilot or Claude Code, it will read `AGENTS.md` by itself. Still check that it only edits your files.
5. Always test in the browser at phone width (press F12, click the phone icon). If it looks like a generic template, tell the AI: "Follow DESIGN.md exactly."
6. Never paste passwords or `config.php` into an AI tool.

## 4. Rules everyone follows
- Only edit your own files.
- Commit small and often.
- Lowercase file names, no spaces.
- Images go in the correct `frontend/assets/images/` subfolder, under 300KB.
- Never commit `config.php`.
- If you copied an image, add its source in your credits file in `docs/credits/`.
- Install the **EditorConfig** extension in VS Code so everyone's formatting matches.

## 5. Common problems
- **Form gives 404 or shows PHP code:** open the site through `http://localhost/Ift-Restaurant/frontend/...`, not by double clicking the file.
- **Cannot connect to database:** MySQL is not running in XAMPP, or `config.php` is wrong.
- **CSS not updating:** hard refresh with Ctrl + Shift + R.
- **Push rejected:** run `git pull` first, then push again.
