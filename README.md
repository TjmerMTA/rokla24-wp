# ROKLA24 — WordPress theme + demo

- `theme/rokla24/` — the WordPress theme: header with catalog menu, home page, footer; Ukrainian (`/`) and Russian (`/?lang=ru`).
- `./build.sh` — packs it into `docs/rokla24.zip`.
- `docs/` — demo page (GitHub Pages): real WordPress in the browser via WordPress Playground, installs `rokla24.zip`. `?lang=ru` (or `?page=/ru/`) opens the Russian version.
- `tools/` — helpers used to cut pictures from the client's mockups.

Install on a real site: WordPress → Appearance → Themes → Add → Upload → `rokla24.zip` → Activate.
All texts, links and pictures: Appearance → Customize → «ROKLA24: шапка, головна, підвал» (each text has UA and RU fields).
Home page blocks that read the catalog by themselves (since the client's edits of 02.12):
- «Асортимент складської техніки HELI» — every category; picture, «show on home» and order: Товари → Категорії → a category → tab «Картинка і головна».
- «Новинки техніки HELI» — products with «Показувати в Новинках» (product editor, block «Новинки…»: series, LI-ION / DIESEL mark); none marked → 6 newest.
- «Наші постійні клієнти» — Appearance → «Клієнти на головній» (logos, names UA / RU, order by dragging).
- Reviews: admin menu «Відгуки» (company, author UA / RU, date, text UA / RU, photo). Form enquiries: «Заявки».
- Picture ALT (UA and RU): Media Library, or the «ALT» button next to any picture picker; Customizer pictures have their own ALT fields.
Catalog mega menu: Customizer → «Меню і каталог у шапці» → «Каталог (мега-меню)» (lines without «-» = tiles, a line with «-» sub-items = a big block; 4th column = icon).
Demo for the 02.12 edits is added once by `inc/seed-0812.php` (also on an already installed site); pictures from the client's files — `tools/cut-0812.py`.

Category pages (one template for every category): Товари → Категорії → a category → box «Сторінка категорії» (banner, full-width blocks 1–3 with «after product №», SEO block and form, information blocks, FAQ, SEO fields, Russian address). Logos «Нам довіряють» are common: Товари → «Нам довіряють». A new category can copy all blocks from another one («Взяти блоки сторінки з категорії»).
Pictures of the demo category were cut from the client's mockup with `tools/cut-category.py`.
