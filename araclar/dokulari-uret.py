#!/usr/bin/env python3
"""
Yücel Ayten teması — dikişsiz doku üretici (Revizyon 4, bölüm 2).

Saf Python; ek kütüphane gerekmez. Periyodik (karo yapılabilir) değer gürültüsü
ile deri, parşömen, ceviz ve ebru dokuları üretir, BMP yazar ve macOS `sips`
ile JPEG'e çevirir.

Kullanım:
    python3 araclar/dokulari-uret.py [hedef_klasör] [boyut]
Varsayılan: tema/yucel-ayten/assets/images/doku  1024
"""
import math
import os
import random
import struct
import subprocess
import sys

HEDEF = sys.argv[1] if len(sys.argv) > 1 else os.path.join(
    os.path.dirname(__file__), '..', 'tema', 'yucel-ayten', 'assets', 'images', 'doku')
N = int(sys.argv[2]) if len(sys.argv) > 2 else 1024


# ---------------------------------------------------------------- gürültü
def kafes(px, py, tohum):
    r = random.Random(tohum)
    return [[r.random() for _ in range(px)] for _ in range(py)]


def yumusak(t):
    return t * t * (3 - 2 * t)


def gurultu(px, py, tohum):
    """N×N periyodik değer gürültüsü; x yönünde px, y yönünde py hücre."""
    k = kafes(px, py, tohum)
    xi0, xi1, xf = [], [], []
    for x in range(N):
        u = x * px / N
        i = int(u)
        xi0.append(i % px); xi1.append((i + 1) % px); xf.append(yumusak(u - i))
    cikti = [0.0] * (N * N)
    for y in range(N):
        v = y * py / N
        j = int(v)
        fy = yumusak(v - j)
        a = k[j % py]; b = k[(j + 1) % py]
        o = y * N
        for x in range(N):
            f = xf[x]
            i0 = xi0[x]; i1 = xi1[x]
            ust = a[i0] + (a[i1] - a[i0]) * f
            alt = b[i0] + (b[i1] - b[i0]) * f
            cikti[o + x] = ust + (alt - ust) * fy
    return cikti


def fbm(periyotlar, tohum, kazanc=0.55, anizo=1):
    """Fraktal toplam. anizo>1: y yönünde daha sık (lif/damar için)."""
    toplam = [0.0] * (N * N)
    gen = 1.0
    norm = 0.0
    for i, p in enumerate(periyotlar):
        g = gurultu(p, p * anizo, tohum + i * 101)
        for n in range(N * N):
            toplam[n] += g[n] * gen
        norm += gen
        gen *= kazanc
    return [t / norm for t in toplam]


def sirtli(alan):
    """Sırtlı gürültü (kırışık için): 0.5 civarı tepe."""
    return [1 - abs(2 * a - 1) for a in alan]


def ornek(k, px, py, u, v):
    """Kafesten tek nokta (alan bükme için). u,v hücre biriminde."""
    i = math.floor(u); j = math.floor(v)
    fx = yumusak(u - i); fy = yumusak(v - j)
    i0 = i % px; i1 = (i + 1) % px
    a = k[j % py]; b = k[(j + 1) % py]
    ust = a[i0] + (a[i1] - a[i0]) * fx
    alt = b[i0] + (b[i1] - b[i0]) * fx
    return ust + (alt - ust) * fy


def worley(hucre, tohum, bukme=None, bukme_gucu=0.0):
    """Periyodik hücre gürültüsü. (d1, d2-d1) listeleri döndürür (hücre biriminde).
    d2-d1 küçük olan yerler hücre sınırı: çatlak / ebru damarı."""
    r = random.Random(tohum)
    noktalar = [[(r.random(), r.random()) for _ in range(hucre)] for _ in range(hucre)]
    d1l = [0.0] * (N * N); farkl = [0.0] * (N * N)
    for y in range(N):
        for x in range(N):
            n = y * N + x
            u = x * hucre / N; v = y * hucre / N
            if bukme:
                u += (bukme[0][n] - 0.5) * bukme_gucu
                v += (bukme[1][n] - 0.5) * bukme_gucu
            ci = math.floor(u); cj = math.floor(v)
            d1 = d2 = 9.0
            for dj in (-1, 0, 1):
                row = noktalar[(cj + dj) % hucre]
                for di in (-1, 0, 1):
                    px_, py_ = row[(ci + di) % hucre]
                    dx = ci + di + px_ - u; dy = cj + dj + py_ - v
                    d = dx * dx + dy * dy
                    if d < d1:
                        d2 = d1; d1 = d
                    elif d < d2:
                        d2 = d
            d1 = math.sqrt(d1); d2 = math.sqrt(d2)
            d1l[n] = d1; farkl[n] = d2 - d1
    return d1l, farkl


# ---------------------------------------------------------------- yardımcı
def kis(v, a=0.0, b=1.0):
    return a if v < a else b if v > b else v


def esik(a, b, x):
    t = kis((x - a) / (b - a))
    return t * t * (3 - 2 * t)


def bmp_yaz(yol, piksel):
    satir = N * 3
    dolgu = (4 - satir % 4) % 4
    boyut = 54 + (satir + dolgu) * N
    with open(yol, 'wb') as f:
        f.write(b'BM' + struct.pack('<IHHI', boyut, 0, 0, 54))
        f.write(struct.pack('<IiiHHIIiiII', 40, N, N, 1, 24, 0, boyut - 54, 2835, 2835, 0, 0))
        for y in range(N - 1, -1, -1):
            o = y * N
            rb = bytearray()
            for x in range(N):
                r, g, b = piksel[o + x]
                rb += bytes((b, g, r))
            f.write(rb + b'\0' * dolgu)


def kaydet(ad, piksel, kalite=86):
    os.makedirs(HEDEF, exist_ok=True)
    gecici = os.path.join(HEDEF, ad + '.bmp')
    bmp_yaz(gecici, piksel)
    subprocess.run(['sips', '-s', 'format', 'jpeg', '-s', 'formatOptions', str(kalite),
                    gecici, '--out', os.path.join(HEDEF, ad + '.jpg')], check=True, capture_output=True)
    os.remove(gecici)
    print('  yazıldı:', ad + '.jpg', flush=True)


def renk(c, carpan, ek=(0, 0, 0)):
    return tuple(int(kis(c[i] * carpan + ek[i], 0, 255)) for i in range(3))


# ---------------------------------------------------------------- deri
def deri(ad, taban, tohum):
    print(ad, flush=True)
    leke = fbm([3, 6, 12], tohum)                 # büyük lekelenme
    ton = fbm([24, 48, 96], tohum + 7)            # orta doku
    gozenek = gurultu(384, 384, tohum + 13)       # ince gözenek
    gozenek2 = gurultu(160, 160, tohum + 17)
    bk = (fbm([4, 8], tohum + 25), fbm([4, 8], tohum + 27))
    _, catlak = worley(22, tohum + 21, bk, 1.6)           # antika deri çatlak ağı
    tane_d, tane = worley(64, tohum + 29)                 # kabarık deri tanesi
    kiris = sirtli(fbm([12, 24], tohum + 31, 0.6))        # hafif kırışık
    asinma = fbm([5, 10, 40], tohum + 33)         # aşınmış, açık lekeler
    px = []
    for n in range(N * N):
        c = 0.84 + (leke[n] - 0.5) * 0.5 + (ton[n] - 0.5) * 0.14
        # gözenekler: küçük koyu noktalar
        if gozenek[n] < 0.14:
            c -= (0.14 - gozenek[n]) * 1.1
        c += (gozenek2[n] - 0.5) * 0.04
        # tane: hücre ortası hafif açık, sınırı hafif koyu
        c += (0.35 - tane_d[n]) * 0.07 - (1 - esik(0.0, 0.08, tane[n])) * 0.05
        # çatlak: ince, düzensiz, lekeli alanda daha belirgin
        c -= (1 - esik(0.0, 0.035, catlak[n])) * (0.10 + leke[n] * 0.12)
        # hafif kırışık
        c -= esik(0.93, 0.99, kiris[n]) * 0.06
        # aşınma: açık, hafif soluk
        w = esik(0.66, 0.82, asinma[n])
        cc = renk(taban, c)
        if w > 0:
            cc = tuple(int(cc[i] + (min(255, taban[i] * 1.4 + 18) - cc[i]) * w * 0.26) for i in range(3))
        px.append(cc)
    kaydet(ad, px)


# ---------------------------------------------------------------- parşömen
def parsomen(ad, tohum):
    print(ad, flush=True)
    taban = (238, 227, 203)
    leke = fbm([2, 4, 8], tohum)
    bulut = fbm([16, 32, 64], tohum + 5)
    lif = fbm([48, 96], tohum + 9, 0.6, anizo=6)   # yatay lif
    lif2 = gurultu(400, 400, tohum + 11)
    benek = fbm([20, 40], tohum + 19)              # foxing (pas benekleri)
    px = []
    for n in range(N * N):
        c = 1.0 - (leke[n] - 0.5) * 0.10 - (bulut[n] - 0.5) * 0.05
        c -= esik(0.62, 0.9, leke[n]) * 0.07
        c += (lif[n] - 0.5) * 0.06 + (lif2[n] - 0.5) * 0.025
        r, g, b = renk(taban, c)
        f = esik(0.77, 0.88, benek[n]) * 0.24
        r = int(r - 18 * f); g = int(g - 34 * f); b = int(b - 52 * f)
        # hafif sarı/kahve kayması
        s = esik(0.55, 0.95, leke[n]) * 0.6
        px.append((int(r - 4 * s), int(g - 10 * s), int(b - 22 * s)))
    kaydet(ad, px, 88)


# ---------------------------------------------------------------- ceviz
def ceviz(ad, tohum):
    print(ad, flush=True)
    koyu = (48, 31, 22); acik = (112, 74, 47)
    PX, PY = 4, 16
    k1 = kafes(PX, PY, tohum); k2 = kafes(PX * 2, PY * 2, tohum + 3)
    gozenek = fbm([128, 256], tohum + 7, 0.6, anizo=1)
    ince = fbm([32, 64], tohum + 9, 0.5, anizo=8)   # uzun ince damar (x yönünde uzar)
    px = []
    for y in range(N):
        v = y / N
        for x in range(N):
            u = x / N
            n = y * N + x
            w = ornek(k1, PX, PY, u * PX, v * PY) * 0.9 + ornek(k2, PX * 2, PY * 2, u * PX * 2, v * PY * 2) * 0.35
            halka = 0.5 + 0.5 * math.sin(2 * math.pi * (v * 22 + w * 2.4))
            halka = halka ** 2.2
            t = 0.35 + halka * 0.45 + (ince[n] - 0.5) * 0.5 + (gozenek[n] - 0.5) * 0.12
            t = kis(t)
            px.append(tuple(int(koyu[i] + (acik[i] - koyu[i]) * t) for i in range(3)))
    kaydet(ad, px)


# ---------------------------------------------------------------- ebru
def ebru(ad, tohum):
    """Battal ebru: düzensiz 'taşlar', aralarında ince damarlar; soluk renkler."""
    print(ad, flush=True)
    palet = [(222, 214, 196), (184, 194, 196), (212, 196, 160), (198, 178, 166), (170, 182, 186), (226, 220, 204)]
    damar = (128, 122, 112)
    bk = (fbm([5, 10, 20], tohum + 3, 0.5), fbm([5, 10, 20], tohum + 5, 0.5))
    hucre = 7
    BUK = 0.75
    r = random.Random(tohum + 7)
    renkler = [[palet[r.randrange(len(palet))] for _ in range(hucre)] for _ in range(hucre)]
    # renk için en yakın hücre gerekiyor: worley'i burada sade biçimde tekrar et
    _, fark = worley(hucre, tohum + 11, bk, BUK)
    rr = random.Random(tohum + 11)
    noktalar = [[(rr.random(), rr.random()) for _ in range(hucre)] for _ in range(hucre)]
    ic = fbm([20, 40], tohum + 13)       # taşların içindeki benekli doku
    lif = fbm([96, 192], tohum + 17)
    px = []
    for y in range(N):
        for x in range(N):
            n = y * N + x
            u = x * hucre / N + (bk[0][n] - 0.5) * BUK
            v = y * hucre / N + (bk[1][n] - 0.5) * BUK
            ci = math.floor(u); cj = math.floor(v)
            en = 9.0; sec = (0, 0)
            for dj in (-1, 0, 1):
                for di in (-1, 0, 1):
                    a = (ci + di) % hucre; b = (cj + dj) % hucre
                    p = noktalar[b][a]
                    dx = ci + di + p[0] - u; dy = cj + dj + p[1] - v
                    d = dx * dx + dy * dy
                    if d < en:
                        en = d; sec = (a, b)
            c = renkler[sec[1]][sec[0]]
            t = (ic[n] - 0.5) * 22
            c = [c[i] + t for i in range(3)]
            # taşın içinde kenara paralel renk halkası (battal ebrunun "hare"si)
            k = 1 - esik(0.0, 0.3, fark[n])
            halka = esik(0.05, 0.1, fark[n]) * (1 - esik(0.12, 0.2, fark[n]))
            c = [c[i] - k * 14 - halka * 12 for i in range(3)]
            dm = 1 - esik(0.0, 0.022, fark[n])
            c = [c[i] + (damar[i] - c[i]) * dm * 0.7 for i in range(3)]
            l = (lif[n] - 0.5) * 8
            px.append(tuple(int(kis(c[i] + l, 0, 255)) for i in range(3)))
    kaydet(ad, px, 88)


if __name__ == '__main__':
    secim = os.environ.get('DOKU')  # tek doku denemek için: DOKU=deri-bordo
    isler = [
        ('deri-bordo', lambda: deri('deri-bordo', (112, 38, 36), 11)),
        ('deri-kahve', lambda: deri('deri-kahve', (98, 60, 36), 23)),
        ('deri-lacivert', lambda: deri('deri-lacivert', (38, 50, 70), 37)),
        ('deri-yesil', lambda: deri('deri-yesil', (46, 66, 50), 41)),
        ('deri-taba', lambda: deri('deri-taba', (150, 98, 56), 53)),
        ('kagit-parsomen', lambda: parsomen('kagit-parsomen', 61)),
        ('ahsap-ceviz', lambda: ceviz('ahsap-ceviz', 71)),
        ('ebru', lambda: ebru('ebru', 83)),
    ]
    for ad, fn in isler:
        if not secim or secim == ad:
            fn()
    print('bitti')
