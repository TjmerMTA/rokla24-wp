# ROKLA24 — WordPress theme + demo

- `theme/rokla24/` — the WordPress theme: header with catalog menu, home page, footer; Ukrainian (`/`) and Russian (`/?lang=ru`).
- `./build.sh` — packs it into `docs/rokla24.zip`.
- `docs/` — demo page (GitHub Pages): real WordPress in the browser via WordPress Playground, installs `rokla24.zip`.
- `tools/` — helpers used to cut pictures from the client's mockups.

Install on a real site: WordPress → Appearance → Themes → Add → Upload → `rokla24.zip` → Activate.
All texts, links and pictures: Appearance → Customize → «ROKLA24: шапка, головна, підвал» (each text has UA and RU fields).
New products and reviews: admin menus «Новинки» and «Відгуки». Form enquiries: «Заявки».

Category pages (one template for every category): Товари → Категорії → a category → box «Сторінка категорії» (banner, advantages, blocks 1–3 with «after product №», SEO block and form, information blocks, FAQ, SEO fields, Russian address). Logos «Нам довіряють» are common: Товари → «Нам довіряють». A new category can copy all blocks from another one («Взяти блоки сторінки з категорії»).
Pictures of the demo category were cut from the client's mockup with `tools/cut-category.py`.
