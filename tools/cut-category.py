"""Cut the pictures of the category page out of the client's mockup «Раздел Штабелеры» (maket/category-shtabelery.png).

Coordinates are full-size mockup pixels. Pictures go to theme/rokla24/assets/img/ as st-*.jpg / st-*.png.
Usage: .venv/bin/python tools/cut-category.py
"""
import os

from PIL import Image, ImageDraw

Image.MAX_IMAGE_PIXELS = None
HERE = os.path.dirname(os.path.abspath(__file__))
SRC = os.path.join(HERE, '..', 'maket', 'category-shtabelery.png')
OUT = os.path.join(HERE, '..', 'theme', 'rokla24', 'assets', 'img')
im = Image.open(SRC).convert('RGB')


def save(name, box, width=None, white=(), fmt='JPEG', clean=False, inset=0):
    # inset: cut this many pixels off every side — removes the rounded corners of the mockup photos
    # (the site has no rounded corners, client remarks 30.11).
    box = (box[0] + inset, box[1] + inset, box[2] - inset, box[3] - inset)
    p = im.crop(box)
    if white:
        d = ImageDraw.Draw(p)
        for w in white:
            d.rectangle(w, fill=(255, 255, 255))
    if width and p.width > width:
        p = p.resize((width, round(p.height * width / p.width)), Image.LANCZOS)
    if clean:
        # Near-white background of the mockup (JPEG noise, grey frames) → pure white, so no box shows on a white card.
        p = p.point(lambda v: 255 if v > 226 else v)
    path = os.path.join(OUT, name)
    if fmt == 'JPEG':
        p.save(path, 'JPEG', quality=84, optimize=True, progressive=True)
    else:
        p.save(path, fmt, optimize=True)
    print(name, p.size)


# Product photos (white background) — badges painted out.
save('st-p1.jpg', (200, 945, 560, 1300), white=[(0, 0, 150, 85)], clean=True)
save('st-p2.jpg', (690, 945, 1050, 1300), white=[(0, 0, 135, 85)], clean=True)
save('st-p3.jpg', (1200, 945, 1560, 1300), white=[(0, 0, 118, 85)], clean=True)

# Block 1 (advantages): warehouse photo on the left.
save('st-b1.jpg', (2, 2462, 452, 2745), width=700, inset=10)
# Block 2 (service): technician photo.
save('st-b2.jpg', (2, 4392, 396, 4690), width=700, inset=10)
# Block 3 («Дивіться також»): photo on the left + category pictures.
save('st-b3.jpg', (2272, 1845, 2612, 2160), width=700, inset=10)
save('st-c1.jpg', (2760, 1918, 3115, 2065), clean=True)
save('st-c2.jpg', (3240, 1918, 3560, 2065), clean=True)
save('st-c3.jpg', (3740, 1916, 4070, 2065), clean=True)
# Block 4 (commercial SEO block): photo without the text (the text is HTML now).
save('st-b4.jpg', (2830, 2385, 3195, 2630), width=900, inset=10)
# Facts blocks.
save('st-f1.jpg', (3184, 3517, 3870, 3835), width=1000, inset=10)
save('st-f2.jpg', (2495, 3870, 3178, 4158), width=1000, inset=10)
save('st-f3.jpg', (3207, 4192, 3870, 4433), width=1000, inset=10)
save('st-f4.jpg', (2494, 4467, 3098, 4922), width=1000, inset=10)
# FAQ stacker.
save('st-faq.jpg', (2570, 5052, 2915, 5312), clean=True)

# Hero background comes from zeus-heli.com.ua (bg-4.jpg) — the same picture as in the mockup, without text.

# Client logos: background turned white (shown with mix-blend-mode:multiply on the grey page).
logos = [('st-l1.png', (2420, 3150, 2742, 3250)), ('st-l2.png', (2778, 3150, 3012, 3250)),
         ('st-l3.png', (3040, 3150, 3322, 3250)), ('st-l4.png', (3350, 3150, 3608, 3250)),
         ('st-l5.png', (3640, 3140, 3945, 3255))]
for name, box in logos:
    p = im.crop(box)
    px = p.load()
    for y in range(p.height):
        for x in range(p.width):
            r, g, b = px[x, y]
            if r > 222 and g > 222 and b > 222 and max(r, g, b) - min(r, g, b) < 14:
                px[x, y] = (255, 255, 255)
    p.save(os.path.join(OUT, name), 'PNG', optimize=True)
    print(name, p.size)
