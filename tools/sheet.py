"""Contact sheet of images in a folder: python sheet.py <dir> <out.jpg>"""
import glob
import os
import sys

from PIL import Image, ImageDraw

d, out = sys.argv[1], sys.argv[2]
fs = sorted(f for f in glob.glob(os.path.join(d, '*')) if f.lower().endswith(('.jpg', '.png', '.webp')))
W, cols, th = 1600, 6, 200
sheet = Image.new('RGB', (W, ((len(fs) + cols - 1) // cols) * (th + 20)), 'white')
dr = ImageDraw.Draw(sheet)
for i, f in enumerate(fs):
    im = Image.open(f).convert('RGB')
    im.thumbnail((W // cols - 10, th))
    x, y = (i % cols) * (W // cols), (i // cols) * (th + 20)
    sheet.paste(im, (x, y))
    dr.text((x, y + th + 2), os.path.basename(f), fill='black')
sheet.save(out, quality=85)
