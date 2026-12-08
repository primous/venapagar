"""Build 6 persuasive 1200x1200 gallery images per product from the supplier originals."""
import os
import sys

from PIL import Image, ImageChops, ImageDraw, ImageEnhance, ImageFilter, ImageFont, ImageOps

ROOT = os.path.dirname(os.path.abspath(__file__))
ORIG = os.path.join(ROOT, 'orig')
SITE = 'C:/xampp/htdocs/venapagar/public/images/products'
OUT = sys.argv[1] if len(sys.argv) > 1 else os.path.join(ROOT, 'out')
FONT = 'C:/xampp/htdocs/venapagar/node_modules/@fontsource-variable/montserrat/files/montserrat-latin-wght-normal.woff2'
os.makedirs(OUT, exist_ok=True)

S = 1200
INK = (18, 12, 9)
PRIMARY = (194, 73, 3)
SECOND = (241, 174, 53)
CREAM = (250, 246, 239)
SAND = (236, 224, 205)
WHITE = (255, 255, 255)


def font(size, weight=700):
    f = ImageFont.truetype(FONT, size)
    f.set_variation_by_axes([weight])
    return f


def load(name):
    im = Image.open(os.path.join(ORIG, name))
    if im.mode in ('RGBA', 'LA', 'P'):
        im = im.convert('RGBA')
        bg = Image.new('RGBA', im.size, (255, 255, 255, 255))
        bg.alpha_composite(im)
        im = bg.convert('RGB')
    im = im.convert('RGB')
    if max(im.size) < 700:  # small supplier shots: upscale cleanly before compositing
        f = 1100 / max(im.size)
        im = im.resize((int(im.width * f), int(im.height * f)), Image.LANCZOS).filter(ImageFilter.UnsharpMask(2, 70, 2))
    return im


def cover(im, w, h, focus=(0.5, 0.5)):
    r = max(w / im.width, h / im.height)
    im = im.resize((round(im.width * r), round(im.height * r)), Image.LANCZOS)
    x = int((im.width - w) * focus[0])
    y = int((im.height - h) * focus[1])
    return im.crop((x, y, x + w, y + h))


def contain(im, w, h):
    r = min(w / im.width, h / im.height)
    return im.resize((max(1, round(im.width * r)), max(1, round(im.height * r))), Image.LANCZOS)


def cutout(im):
    """RGBA cut-out of a product shot on a white background (flood fill from the borders)."""
    key = (255, 0, 255)
    work = im.copy()
    step = max(8, im.width // 40)
    for x in list(range(0, im.width, step)) + [im.width - 1]:
        for y in (0, im.height - 1):
            if min(work.getpixel((x, y))) > 225:
                ImageDraw.floodfill(work, (x, y), key, thresh=28)
    for y in range(0, im.height, step):
        for x in (0, im.width - 1):
            if min(work.getpixel((x, y))) > 225:
                ImageDraw.floodfill(work, (x, y), key, thresh=28)
    r, g, b = work.split()
    bgmask = ImageChops.multiply(ImageChops.multiply(r.point(lambda v: 255 if v == 255 else 0), g.point(lambda v: 255 if v == 0 else 0)), b.point(lambda v: 255 if v == 255 else 0))
    alpha = ImageOps.invert(bgmask).filter(ImageFilter.MinFilter(3)).filter(ImageFilter.GaussianBlur(1.2))
    out = im.convert('RGBA')
    out.putalpha(alpha)
    return out.crop(alpha.getbbox() or (0, 0, im.width, im.height))


def paste_product(canvas, im, box, shadow_on=True, radius=28):
    """Fit a product photo into box=(x, y, w, h): cut-out if white background, rounded otherwise."""
    x0, y0, bw, bh = box
    if has_white_bg(im):
        co = cutout(im)
        co = contain(co, bw, bh)
        x, y = x0 + (bw - co.width) // 2, y0 + (bh - co.height) // 2
        if shadow_on:
            shadow(canvas, (x + co.width * 0.12, y + co.height - 30, x + co.width * 0.88, y + co.height + 30), blur=30, opacity=120)
        canvas.paste(co, (x, y), co)
    else:
        ph = contain(im, bw, bh)
        x, y = x0 + (bw - ph.width) // 2, y0 + (bh - ph.height) // 2
        if shadow_on:
            shadow(canvas, (x + 40, y + ph.height - 30, x + ph.width - 40, y + ph.height + 40), blur=40, opacity=90)
        rp = rounded(ph, radius)
        canvas.paste(rp, (x, y), rp)


def fit_font(d, text, size, weight, maxw, minsize=22):
    while size > minsize and d.textlength(text, font=font(size, weight)) > maxw:
        size -= 2
    return font(size, weight)


def warm(im, sat=1.15, con=1.08, bri=1.03):
    im = ImageEnhance.Color(im).enhance(sat)
    im = ImageEnhance.Contrast(im).enhance(con)
    im = ImageEnhance.Brightness(im).enhance(bri)
    r, g, b = im.split()
    r = r.point(lambda v: min(255, int(v * 1.04)))
    b = b.point(lambda v: int(v * 0.95))
    return Image.merge('RGB', (r, g, b)).filter(ImageFilter.UnsharpMask(2, 60, 2))


def gradient(w, h, c1, c2, radial=True):
    base = Image.new('RGB', (w, h), c2)
    mask = Image.new('L', (w, h), 0)
    d = ImageDraw.Draw(mask)
    steps = 60
    for i in range(steps):
        t = i / steps
        if radial:
            rx, ry = w * (0.85 - 0.6 * t), h * (0.85 - 0.6 * t)
            d.ellipse((w / 2 - rx, h * 0.45 - ry, w / 2 + rx, h * 0.45 + ry), fill=int(255 * t))
        else:
            d.rectangle((0, int(h * t), w, h), fill=int(255 * (1 - t)))
    mask = mask.filter(ImageFilter.GaussianBlur(60))
    return Image.composite(Image.new('RGB', (w, h), c1), base, mask)


def has_white_bg(im):
    px = [im.getpixel((x, y)) for x, y in [(3, 3), (im.width - 4, 3), (3, im.height - 4), (im.width - 4, im.height - 4)]]
    return all(min(p) > 235 for p in px)


def place_on_studio(im, box_w, box_h, bg):
    """Put a photo on the studio background: white backgrounds melt in via multiply."""
    ph = contain(im, box_w, box_h)
    if has_white_bg(im):
        region = bg.crop((0, 0, ph.width, ph.height))
        return ph, ImageChops.multiply(region, ph), True
    return ph, ph, False


def shadow(canvas, box, blur=40, opacity=110):
    sh = Image.new('L', canvas.size, 0)
    ImageDraw.Draw(sh).ellipse(box, fill=opacity)
    sh = sh.filter(ImageFilter.GaussianBlur(blur))
    canvas.paste(Image.new('RGB', canvas.size, (60, 40, 25)), (0, 0), sh)


def rounded(im, r):
    m = Image.new('L', im.size, 0)
    ImageDraw.Draw(m).rounded_rectangle((0, 0, im.width - 1, im.height - 1), r, fill=255)
    out = Image.new('RGBA', im.size)
    out.paste(im, (0, 0), m)
    return out


def pill(d, xy, text, f, fg=WHITE, bg=PRIMARY, pad=(26, 14), anchor='l'):
    x, y = xy
    l, t, r, b = d.textbbox((0, 0), text, font=f)
    w, h = r - l + pad[0] * 2, b - t + pad[1] * 2
    if anchor == 'r':
        x -= w
    elif anchor == 'c':
        x -= w // 2
    d.rounded_rectangle((x, y, x + w, y + h), h // 2, fill=bg)
    d.text((x + pad[0] - l, y + pad[1] - t), text, font=f, fill=fg)
    return w, h


def wrap(d, text, f, width):
    words, lines, cur = text.split(), [], ''
    for w in words:
        test = (cur + ' ' + w).strip()
        if d.textlength(test, font=f) <= width:
            cur = test
        else:
            lines.append(cur)
            cur = w
    lines.append(cur)
    return lines


def icon(d, kind, cx, cy, r, color):
    if kind == 'flame':
        d.polygon([(cx, cy - r), (cx + r * 0.75, cy + r * 0.2), (cx + r * 0.55, cy + r * 0.8), (cx, cy + r), (cx - r * 0.55, cy + r * 0.8), (cx - r * 0.75, cy + r * 0.2)], fill=color)
        d.ellipse((cx - r * 0.35, cy + r * 0.1, cx + r * 0.35, cy + r * 0.85), fill=WHITE)
    elif kind == 'drop':
        d.polygon([(cx, cy - r), (cx + r * 0.7, cy + r * 0.25), (cx - r * 0.7, cy + r * 0.25)], fill=color)
        d.ellipse((cx - r * 0.7, cy - r * 0.15, cx + r * 0.7, cy + r * 1.0), fill=color)
    elif kind == 'truck':
        d.rectangle((cx - r, cy - r * 0.55, cx + r * 0.25, cy + r * 0.45), fill=color)
        d.polygon([(cx + r * 0.3, cy - r * 0.25), (cx + r * 0.75, cy - r * 0.25), (cx + r, cy + r * 0.1), (cx + r, cy + r * 0.45), (cx + r * 0.3, cy + r * 0.45)], fill=color)
        for wx in (cx - r * 0.55, cx + r * 0.6):
            d.ellipse((wx - r * 0.25, cy + r * 0.3, wx + r * 0.25, cy + r * 0.8), fill=color)
            d.ellipse((wx - r * 0.1, cy + r * 0.45, wx + r * 0.1, cy + r * 0.65), fill=WHITE)
    elif kind == 'leaf':
        d.ellipse((cx - r * 0.55, cy - r, cx + r * 0.55, cy + r * 0.75), fill=color)
        d.line((cx, cy - r * 0.6, cx, cy + r), fill=WHITE, width=max(3, int(r * 0.12)))
    elif kind == 'ruler':
        d.rectangle((cx - r, cy - r * 0.35, cx + r, cy + r * 0.35), fill=color)
        for i in range(7):
            x = cx - r + r * 2 * i / 6
            d.line((x, cy - r * 0.35, x, cy - r * 0.35 + (r * 0.4 if i % 2 == 0 else r * 0.22)), fill=WHITE, width=4)
    elif kind == 'box':
        d.polygon([(cx, cy - r), (cx + r, cy - r * 0.5), (cx, cy), (cx - r, cy - r * 0.5)], fill=color)
        d.polygon([(cx - r, cy - r * 0.5), (cx, cy), (cx, cy + r), (cx - r, cy + r * 0.5)], fill=tuple(int(c * 0.8) for c in color))
        d.polygon([(cx + r, cy - r * 0.5), (cx, cy), (cx, cy + r), (cx + r, cy + r * 0.5)], fill=tuple(int(c * 0.65) for c in color))
    else:  # check
        d.ellipse((cx - r, cy - r, cx + r, cy + r), fill=color)
        d.line((cx - r * 0.45, cy, cx - r * 0.1, cy + r * 0.35, cx + r * 0.5, cy - r * 0.35), fill=WHITE, width=max(4, int(r * 0.2)), joint='curve')


def save(im, slug, n):
    path = os.path.join(OUT, f'real-{slug}-{n:02d}.jpg')
    im.convert('RGB').save(path, quality=86, optimize=True, progressive=True)
    return path


# ---------- templates ----------

def t_hero(p, src):
    bg = gradient(S, S, CREAM, SAND)
    im = warm(load(src), 1.08, 1.05, 1.02)
    paste_product(bg, im, (120, 160, 960, 880))
    d = ImageDraw.Draw(bg)
    pill(d, (70, 70), p['tag'], font(34, 800), INK, SECOND)
    pill(d, (S - 70, 70), '-25 %', font(40, 900), WHITE, PRIMARY, anchor='r')
    pill(d, (S // 2, S - 120), p.get('ship_note', 'Envío gratis a domicilio · Península'), font(30, 700), WHITE, INK, anchor='c')
    return bg


def t_detail(p, src):
    im = warm(load(src), 1.25, 1.15, 1.04)
    fx, fy, z = p.get('zoom', (0.5, 0.5, 1.9))
    w = h = int(min(im.width, im.height) / z)
    x = max(0, min(im.width - w, int(im.width * fx - w / 2)))
    y = max(0, min(im.height - h, int(im.height * fy - h / 2)))
    crop = im.crop((x, y, x + w, y + h)).resize((S, S), Image.LANCZOS).filter(ImageFilter.UnsharpMask(3, 90, 2))
    grad = Image.new('L', (S, S), 0)
    gd = ImageDraw.Draw(grad)
    for i in range(380):
        gd.line((0, S - 380 + i, S, S - 380 + i), fill=int(220 * i / 380))
    crop.paste(Image.new('RGB', (S, S), INK), (0, 0), grad)
    d = ImageDraw.Draw(crop)
    pill(d, (70, 70), p.get('detail_tag', 'Detalle real de la madera'), font(30, 700), INK, SECOND)
    d.text((70, S - 250), p['detail_title'], font=fit_font(d, p['detail_title'], 58, 800, S - 140), fill=WHITE)
    d.text((70, S - 165), p['detail_sub'], font=fit_font(d, p['detail_sub'], 32, 500, S - 140), fill=(235, 225, 210))
    return crop


def t_specs(p, src):
    c = Image.new('RGB', (S, S), INK)
    photo = warm(load(src))
    if has_white_bg(photo):
        ph = gradient(520, 1060, CREAM, SAND)
        paste_product(ph, photo, (20, 60, 480, 940))
    else:
        ph = cover(photo, 520, 1060, p.get('specs_focus', (0.5, 0.5)))
    c.paste(rounded(ph, 30), (S - 590, 70), rounded(ph, 30))
    d = ImageDraw.Draw(c)
    d.text((70, 80), 'Ficha técnica', font=font(30, 700), fill=SECOND)
    y = 130
    for line in wrap(d, p['short_name'], font(52, 800), 520):
        d.text((70, y), line, font=font(52, 800), fill=WHITE)
        y += 64
    y += 30
    for label, value in p['specs']:
        d.rounded_rectangle((70, y, 590, y + 118), 18, fill=(38, 28, 22))
        d.text((100, y + 18), label.upper(), font=font(22, 700), fill=(190, 170, 150))
        d.text((100, y + 52), value, font=fit_font(d, value, 36, 800, 460), fill=WHITE)
        y += 134
    return c


def t_measure(p, src):
    c = gradient(S, S, WHITE, CREAM, radial=False)
    d = ImageDraw.Draw(c)
    d.text((S // 2, 110), p['measure_title'], font=font(56, 800), fill=INK, anchor='mm')
    d.text((S // 2, 180), p['measure_sub'], font=font(30, 500), fill=(110, 110, 110), anchor='mm')
    # photo strip
    src_im = warm(load(src))
    if has_white_bg(src_im):  # packshot: show the whole product, never crop it
        paste_product(c, src_im, (120, 225, 960, 540))
    else:
        strip = cover(src_im, 1060, 470, p.get('measure_focus', (0.5, 0.5)))
        c.paste(rounded(strip, 30), (70, 240), rounded(strip, 30))
    # measurement band
    y = 790
    d.rounded_rectangle((70, y, S - 70, y + 330), 30, fill=WHITE, outline=(225, 215, 200), width=3)
    cols = p['measures']
    cw = (S - 140) // len(cols)
    for i, (kind, big, small) in enumerate(cols):
        cx = 70 + cw * i + cw // 2
        icon(d, kind, cx, y + 85, 42, PRIMARY)
        d.text((cx, y + 185), big, font=font(46, 900), fill=INK, anchor='mm')
        d.text((cx, y + 245), small, font=font(26, 600), fill=(110, 110, 110), anchor='mm')
        if i:
            d.line((70 + cw * i, y + 50, 70 + cw * i, y + 280), fill=(230, 222, 210), width=3)
    return c


def t_benefits(p, src):
    base = cover(warm(load(src), 1.1, 1.0, 0.9), S, S).filter(ImageFilter.GaussianBlur(14))
    base = Image.blend(base, Image.new('RGB', (S, S), INK), 0.62)
    d = ImageDraw.Draw(base)
    d.text((S // 2, 120), p.get('why', '¿Por qué elegir esta leña?'), font=font(54, 800), fill=WHITE, anchor='mm')
    d.text((S // 2, 185), p['short_name'], font=font(30, 600), fill=SECOND, anchor='mm')
    tw, th, gap = 500, 400, 40
    for i, (kind, title, text) in enumerate(p['benefits'][:4]):
        x = 70 + (i % 2) * (tw + gap)
        y = 260 + (i // 2) * (th + gap)
        d.rounded_rectangle((x, y, x + tw, y + th), 28, fill=(255, 250, 243))
        d.ellipse((x + 40, y + 40, x + 140, y + 140), fill=(253, 236, 220))
        icon(d, kind, x + 90, y + 90, 34, PRIMARY)
        d.text((x + 40, y + 175), title, font=font(36, 800), fill=INK)
        ty = y + 230
        for line in wrap(d, text, font(26, 500), tw - 80):
            d.text((x + 40, ty), line, font=font(26, 500), fill=(90, 80, 72))
            ty += 36
    return base


def t_lifestyle(p, src):
    scene = warm(Image.open(os.path.join(SITE, p['scene'])).convert('RGB'), 1.1, 1.05, 0.95)
    c = cover(scene, S, S, p.get('scene_focus', (0.5, 0.5)))
    shade = Image.new('L', (S, S), 0)
    sd = ImageDraw.Draw(shade)
    for i in range(520):
        sd.line((0, i, S, i), fill=int(210 * (1 - i / 520)))
    c.paste(Image.new('RGB', (S, S), INK), (0, 0), shade)
    d = ImageDraw.Draw(c)
    y = 80
    for line in wrap(d, p['life_title'], font(60, 800), 1000):
        d.text((80, y), line, font=font(60, 800), fill=WHITE)
        y += 74
    d.text((80, y + 14), p['life_sub'], font=font(32, 500), fill=(245, 230, 210))
    # product inset card
    card = Image.new('RGB', (420, 420), WHITE)
    prod = warm(load(src))
    if has_white_bg(prod):
        paste_product(card, prod, (20, 20, 380, 380), shadow_on=False)
    else:
        card = cover(prod, 420, 420)
    card = ImageOps.expand(card, 10, WHITE)
    c.paste(rounded(card, 30), (S - 510, S - 510), rounded(card, 30))
    pill(d, (S - 300, S - 560), p['price_tag'], font(34, 900), WHITE, PRIMARY, anchor='c')
    return c


TEMPLATES = [t_hero, t_specs, t_detail, t_measure, t_benefits, t_lifestyle]


def build(p):
    srcs = p['srcs']
    paths = []
    for i, t in enumerate(TEMPLATES):
        key = t.__name__[2:]
        src = p.get('img', {}).get(key, srcs[0])
        paths.append(save(t(p, src), p['slug'], i + 1))
    # extra pure-product shots from additional originals (enhanced, squared)
    for j, src in enumerate(p.get('extra', [])):
        bg = gradient(S, S, CREAM, SAND)
        paste_product(bg, warm(load(src)), (80, 80, 1040, 1040))
        paths.append(save(bg, p['slug'], len(TEMPLATES) + j + 1))
    return paths


if __name__ == '__main__':
    import json
    products = json.load(open(os.path.join(ROOT, 'products.json'), encoding='utf-8'))
    only = sys.argv[2:] if len(sys.argv) > 2 else None
    for p in products:
        if only and p['slug'] not in only:
            continue
        for path in build(p):
            print(path)
