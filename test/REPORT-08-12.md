# ROKLA24 — client edits of 02.12, report (08.12)

Source: `maket/pravki-02-12/список-правок.md` (9 points), client files in `maket/pravki-02-12/files/`. Client texts used word for word. Committed locally on `main` (121eda8 … 2d1e9b4); not pushed — the GitHub Pages demo shows the previous version until `git push`.

## Points (all 9 done)
1. Header + mega menu: 9 tiles, «Штабелери» / «Вилкові навантажувачі» big blocks, brands, «Весь каталог»; layouts 1200+, 1024–1199, 768–1023, ≤767 accordion. Pictures cut from the mockup (`tools/cut-0812.py`).
2. Banner slider: 5 client slides, UA/RU texts and buttons, alt field and link per slide.
3. HELI block: client 800×380 WebP, UA/RU alts, h3 titles, transparent white-frame buttons filling red on hover, 1 column on phones.
4. Category slider reads the catalogue (`rk_home_cats()`); category tab «Картинка і головна»; alt fallback «<категорія> HELI»; 1/3/5 per screen.
5. «Новинки техніки HELI»: products ticked «Показувати в Новинках» (else 6 newest); SVG icons, price, red «Купити» → order popup with the model; 3/2/1 per screen.
6. «Компанія в цифрах»: `<img>` with alt, 70 % shade, ~290 px, 6/3/1 columns, no lines.
7. «Чому ROKLA24» + clients: #F5F5F5, 8 points UA/RU, admin page «Зовнішній вигляд → Клієнти на головній», white plates, 5/3/1 carousel.
8. Reviews: client's 3 reviews (UA/RU, photos, alts), 3/2/1 with arrows and dashes, field «Автор (RU)».
9. One pagination style for all sliders; 0 images without alt on home (UA/RU), category, product pages.

## Checks
php -l on 13 touched PHP files; no PHP warnings; `./build.sh` → `docs/rokla24.zip` (theme 1.4.0, demo loads `?v=6`); fresh install creates all demo content; no sideways scroll 960–1440 px; popup gets the model name. Screenshots: `test/shots-08-12/` (home, mega menu, order popup; UA/RU; 1440/1100/900/390).

## Choices made (for the client to check)
1. Mega-menu mockups disagree (8 vs 9 tiles): followed the adaptive one with 9.
2. Menu pictures cut from the mockup PNG (replaceable in the Customizer).
3. HELI banner 2 title: «ROKLA24 — офіційний дилер HELI в Україні» / RU equivalent.
4. Slide 1 «Перейти до каталогу» → `/katalog/navantazhuvachi/` (catalogue root is next stage).
5. Theme's own catalogue, not WooCommerce.
6. Only 3 reviews: arrows work on tablet/phone or once a 4th is added.
7. «Новинки» prices taken from the mockup — client to confirm.
8. Russian author/company names derived by us — client to check.
9. No separate phone background for the numbers block (field exists).
10. RU demo link: `https://tjmermta.github.io/rokla24-wp/?lang=ru` (new) or `?page=/ru/`.
