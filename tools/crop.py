"""Cut pictures out of the client's mockups.

Coordinates are given in the 1600px-tall preview frame (maket/prev/*.png) and scaled to the full-size mockup.
Usage: python crop.py <out_dir>
"""
import os
import sys

from PIL import Image, ImageFilter

ROOT = os.path.join(os.path.dirname(__file__), '..', 'maket')
OUT = sys.argv[1]
os.makedirs(OUT, exist_ok=True)

SRC = {}


def src(name):
    if name not in SRC:
        im = Image.open(os.path.join(ROOT, name + '.png')).convert('RGB')
        SRC[name] = (im, im.height / 1600.0)
    return SRC[name]


def cut(name, box, out, width=None, blur=None, q=84):
    im, f = src(name)
    x0, y0, x1, y1 = [int(round(v * f)) for v in box]
    c = im.crop((x0, y0, x1, y1))
    if blur:
        for bx in blur:  # boxes relative to the crop, in preview units
            bx = [int(round(v * f)) for v in bx]
            region = c.crop(bx).filter(ImageFilter.GaussianBlur(int(18 * f)))
            c.paste(region, bx[:2])
    if width and c.width > width:
        c = c.resize((width, int(c.height * width / c.width)), Image.LANCZOS)
    c.save(os.path.join(OUT, out), quality=q, optimize=True)
    return c.size


JOBS = [
    # name, preview box, file, max width, blur boxes (relative, preview units)
    ('main1', (101, 68, 686, 271), 'hero1.jpg', 1920, [(50, 30, 335, 175)]),
    ('main1', (165, 443, 400, 572), 'video.jpg', 900, None),
    ('main1', (420, 443, 635, 571), 'heli-1.jpg', 900, None),
    ('main1', (420, 576, 635, 706), 'heli-2.jpg', 900, None),
    ('main1', (157, 793, 248, 866), 'as1.jpg', 400, None),
    ('main1', (254, 793, 345, 866), 'as2.jpg', 400, None),
    ('main1', (350, 793, 441, 866), 'as3.jpg', 400, None),
    ('main1', (445, 793, 536, 866), 'as4.jpg', 400, None),
    ('main1', (540, 793, 631, 866), 'as5.jpg', 400, None),
    ('main1', (160, 966, 378, 1058), 'cat-big1.jpg', 900, None),
    ('main1', (414, 966, 631, 1058), 'cat-big2.jpg', 900, None),
    ('main1', (159, 1128, 291, 1213), 'cat-s1.jpg', 600, None),
    ('main1', (328, 1128, 460, 1213), 'cat-s2.jpg', 600, None),
    ('main1', (497, 1128, 629, 1213), 'cat-s3.jpg', 600, None),
    ('main1', (159, 1320, 270, 1415), 'prod-g.jpg', 500, None),
    ('main1', (518, 1320, 629, 1415), 'prod-stacker.jpg', 500, None),
    ('main2', (50, 50, 157, 135), 'prod-85.jpg', 500, None),
    ('main2', (80, 893, 283, 955), 'service.jpg', 1000, None),
    ('main2', (452, 1345, 550, 1420), 'brands.jpg', 600, None),
]

for j in JOBS:
    print(j[2], cut(j[0], j[1], j[2], j[3], j[4]))
