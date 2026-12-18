# DESIGN.md: How the site should look

The goal is a site that looks like a real restaurant made it, not like a default AI template. Follow this file exactly. Anything marked TBD must be decided by the group and filled in by the leader.

## Brand
- **IFT Food Republic:** TBD
- **Cuisine / style:** TBD (example: modern Nigerian grill and small chops)
- **Tagline:** TBD
- **Location:** TBD (use a real or believable address)
- **Opening hours:** TBD (example: Mon to Fri 11:00 to 22:00, Sat to Sun 10:00 to 23:00)
- **Phone / email:** TBD

## Colors (defined once in `frontend/css/base.css` as variables)
| Variable | Value | Use |
|---|---|---|
| `--color-bg` | `#FBF6EE` | page background (warm cream) |
| `--color-surface` | `#FFFFFF` | cards, form boxes |
| `--color-text` | `#2A211C` | body text (dark brown) |
| `--color-muted` | `#6E625A` | secondary text |
| `--color-primary` | `#B5472A` | buttons, links, highlights (terracotta) |
| `--color-primary-dark` | `#8E341C` | button hover |
| `--color-dark` | `#1F1814` | header, footer, hero overlay |
| `--color-accent` | `#D9A441` | small details only (gold) |

Use the primary color sparingly. Most of the page should be cream, white and dark brown.

## Typography
- Headings: **Playfair Display** (Google Fonts), weights 600 and 700.
- Body: **Inter** (Google Fonts), weights 400 and 500.
- Body text 16px minimum, line height 1.6.
- Headings: h1 `clamp(2rem, 5vw, 3.5rem)`, h2 `clamp(1.5rem, 3vw, 2.25rem)`.

## Layout and spacing
- Max content width 1100px, centered, with 16px side padding on phones.
- Spacing scale only: 8, 16, 24, 32, 48, 64, 96 px. Sections have 64px (phone) to 96px (desktop) vertical padding.
- Left aligned text by default. Only the hero and section titles may be centered.
- Border radius 8px on cards and inputs, 999px on pill buttons. Soft shadow only: `0 4px 16px rgba(0,0,0,0.08)`.

## Components
- **Button:** primary = terracotta background, white text, 12px 24px padding, pill shape, darker on hover, visible focus outline.
- **Card:** white surface, 8px radius, soft shadow, image on top, text below.
- **Section title:** small uppercase gold label above a Playfair heading.
- **Form:** one column on phones, two columns on desktop where it makes sense. Labels above inputs. Inputs at least 44px tall. Errors in red text under the field.

## Page layouts
- **Home:** full width hero image with dark overlay, IFT Food Republic, tagline and a "Reserve a Table" button. Then "Popular Dishes" (3 or 4 cards), a short About teaser with a photo, opening hours strip, and a final call to action.
- **About:** story section (text + photo side by side on desktop), "What we serve" section, 3 values or highlights, a team or chef section.
- **Menu:** categories (Starters, Mains, Sides, Desserts, Drinks). Each item has name, short description, price. Category navigation at top that jumps to each section. Photos on some items, not all.
- **Reservation:** short intro text, the form (name, phone, email, date, time, party size, special request), side box with opening hours and phone number.
- **Contact:** address, phone, email, opening hours table, embedded map or a map image, social links.

## Image style
- Real food photography: warm light, close ups, natural colors. No cartoons, no clip art, no obvious stock people smiling at laptops.
- Hero: 1600px wide. Cards: 800px wide. Save as JPG or WebP under 300KB.
- Name files clearly: `jollof-rice.jpg`, `hero-main.jpg`, `about-kitchen.jpg`.
- Log the source of every image in your credits file in `docs/credits/`. Use free sites (Unsplash, Pexels, Pixabay).

## Do NOT do this (common AI mistakes)
- No purple or blue gradients, no neon, no glassmorphism.
- No emoji used as icons or decoration.
- No giant cards grid on every page. Vary the layout.
- No "Welcome to our website" or "Lorem ipsum" copy.
- No centered text blocks longer than two lines.
- No random extra fonts or colors.
- No animations that distract. One subtle fade or hover effect is enough.

## Copy tone
Warm, short, confident. Describe food with senses (smoky, crisp, slow cooked). Short sentences. No buzzwords.
