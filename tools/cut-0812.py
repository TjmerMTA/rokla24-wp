"""Pictures for the client's edits of 02.12 (maket/pravki-02-12/files) → theme/rokla24/assets/img/.

- Slider, statistics band and review photos: the client's own WebP files, copied under their SEO names.
- Two banners of the HELI block: the client's photos cropped to 800×380 WebP (the first one loses ~2 % on every side
  to hide the white rounded corners baked into it).
- Mega menu pictures: cut out of the client's mockup «Мега-меню каталогу ROKLA24 українською (1).png»,
  near-white background turned pure white so the pictures sit on white / light-grey tiles without a box.
Usage: .venv/bin/python tools/cut-0812.py
"""
import os
import shutil

from PIL import Image

HERE = os.path.dirname(os.path.abspath(__file__))
SRC = os.path.join(HERE, '..', 'maket', 'pravki-02-12', 'files')
OUT = os.path.join(HERE, '..', 'theme', 'rokla24', 'assets', 'img')


def copy(folder, name):
    shutil.copyfile(os.path.join(SRC, folder, name), os.path.join(OUT, name))
    print('copy', name)


for f in ('skladska-tehnika-heli-top-rokla24.webp', 'elektronavantazhuvach-heli-li-ion-rokla24.webp',
          'postachalnyk-skladskoi-tehniky-heli-rokla24.webp', 'pozashlyahovyj-navantazhuvach-heli-4wd-rokla24.webp',
          'navantazhuvach-heli-g2-lizyng-rokla24.webp'):
    copy('Первый блок', f)
copy('Блок статистики', 'sklad-skladskoj-tehniki-rokla24.webp')
for f in ('elektroshtabeler-na-skladi-rokla24.webp', 'vylochnyj-navantazhuvach-hyster-rokla24.webp',
          'rychtrak-na-skladi-rokla24.webp'):
    copy('Блок Отзывы', f)


def banner(name, inset):
    im = Image.open(os.path.join(SRC, 'Комбинированный блок (видео + баннеры', name)).convert('RGB')
    dx, dy = round(im.width * inset), round(im.height * inset)
    im = im.crop((dx, dy, im.width - dx, im.height - dy))
    # Cover 800×380: cut the extra width or height in the middle, then scale.
    r = 800 / 380
    if im.width / im.height > r:
        w = round(im.height * r)
        im = im.crop(((im.width - w) // 2, 0, (im.width - w) // 2 + w, im.height))
    else:
        h = round(im.width / r)
        im = im.crop((0, (im.height - h) // 2, im.width, (im.height - h) // 2 + h))
    im = im.resize((800, 380), Image.LANCZOS)
    im.save(os.path.join(OUT, name), 'WEBP', quality=86, method=6)
    print('banner', name, im.size)


banner('logistychnyj-centr-rokla24-tehnika-heli.webp', 0.02)
banner('skladskyj-kompleks-navantazhuvachi-rokla24.webp', 0.0)

MENU = Image.open(os.path.join(SRC, 'Меню Шапка сайта', 'Мега-меню каталогу ROKLA24 українською (1).png')).convert('RGB')


def whiten(p, limit=222):
    # Light, almost colourless pixels (mockup background, JPEG noise) → white.
    px = p.load()
    for y in range(p.height):
        for x in range(p.width):
            r, g, b = px[x, y]
            if min(r, g, b) > limit and max(r, g, b) - min(r, g, b) < 18:
                px[x, y] = (255, 255, 255)
    return p


def menu(name, box, white=()):
    p = MENU.crop(box)
    for w in white:  # text of the mockup that touches the picture
        p.paste((255, 255, 255), w)
    whiten(p)
    p.save(os.path.join(OUT, name), 'WEBP', quality=88, method=6)
    print('menu', name, p.size)


# Tiles (picture part only). Boxes are mockup pixels (2126×740).
menu('mm-gidravlichni-vizky.webp', (36, 186, 122, 308))
menu('mm-elektrychni-vizky.webp', (260, 186, 354, 308))
menu('mm-dvokolisni-vizky.webp', (488, 180, 588, 322))
menu('mm-gidravlichni-stoly.webp', (36, 376, 134, 468))
menu('mm-pidiomnyky.webp', (264, 362, 348, 484))
menu('mm-vysokopidiomni-rokly.webp', (486, 380, 584, 474))
menu('mm-kolesa-i-roliky.webp', (42, 530, 168, 620))
menu('mm-platformni-vizky.webp', (380, 514, 506, 634))
# Two big blocks: stacker and forklift.
menu('mm-shtabelery.webp', (762, 276, 1020, 624), white=[(170, 0, 258, 284)])
menu('mm-navantazhuvachi.webp', (1192, 330, 1470, 604))
