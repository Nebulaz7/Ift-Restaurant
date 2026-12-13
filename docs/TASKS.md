# TASKS.md: Who does what

Rule: only touch your own files. Ask the leader (Nebulaz) if you need a change somewhere else.
Deadlines: TBD (leader fills in). Internal deadline is always a few days before the real one.

## Team leader: Nebulaz
- Files: `includes/*`, `css/style.css`, `process_reservation.php`, `database/*`, `config.sample.php`, `.gitignore`, `README.md`
- Does: skeleton, shared header and footer, database, PHP form processing, merging everyone's work, code review.

## Coders

### Mofifoluwa: Home and About
- Files: `index.php`, `about.php`, `css/home.css`, `css/about.css`
- Done when: both pages match `docs/DESIGN.md`, work on phone and desktop, all links work, images have alt text.

### DAVE: Menu
- Files: `menu.php`, `css/menu.css`
- Done when: all 5 categories shown, every item has name, description and price in Naira, category jump links work, readable on phone.

### Philips: Reservation and Contact
- Files: `reservation.php`, `contact.php`, `css/reservation.css`, `css/contact.css`, `js/reservation.js`
- Done when: form has all fields with labels, `method="POST"` and `action="process_reservation.php"`, JavaScript shows friendly errors before submit, contact page has address, hours, phone, email and map.

## Content

### Ayo: Website text
- Files: `docs/CONTENT.md` (write here, coders copy from it)
- Write: restaurant story, About text, tagline, 15 to 25 menu items with description and price, opening hours, contact details, FAQ for the form page.
- Done when: every coder has the text they need without asking.

### DanieL: Project report
- Files: `docs/report/` (one `.md` file per report section, or one Word document)
- Follow the report template from the project brief: Cover page, Introduction, Objectives, Tools and Technologies, Website Design, Implementation, PHP Form Processing, Screenshots, Testing, Challenges and Solutions, Conclusion, References, Appendices.
- Ask Ennywizzy for screenshots and the testing table.

## Images

### sonnex: Food and menu images
- Files: `images/menu/*`, `images/ui/*`
- Find 8 to 12 food photos matching the menu. JPG or WebP, 800px wide, under 300KB. Lowercase file names.
- Write alt text for each image in `docs/CREDITS.md` (file name, alt text, source link).

### swagman: Hero and ambience images
- Files: `images/hero/*`, `images/about/*`
- Find 1 hero image (1600px wide), 3 to 5 restaurant or kitchen images for About, and a logo if the group wants one.
- Log each image in `docs/CREDITS.md` the same way as sonnex.

## Testing and presentation

### Ennywizzy: Testing, screenshots, README help
- Files: `docs/TESTING.md`
- After pages are merged: open every page on a phone and a laptop, click every link, submit the form empty, submit it wrong, submit it correctly. Write the results in the testing table from the report template.
- Take all screenshots the report needs (including a mobile view) and give them to DanieL.
- Report bugs to the leader with: page, what you did, what happened, what you expected.

### Hennywealth: Presentation and printing
- Files: `docs/presentation/`
- Make the slides: problem, our solution, pages overview, live demo of the reservation form, challenges, what we learned. Also print and bind the final report and any required hard copies.

## If someone is stuck or missing
Tell the leader by the internal deadline minus 2 days. Do not wait until the last day.
