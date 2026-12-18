#!/bin/zsh
# Tema görsellerinden duyarlı varyantlar ve WebP kopyaları üretir.
#   ad.jpg  →  ad-800.jpg, ad-1600.jpg  (macOS sips)
#   her jpg →  .webp                    (cwebp gerekir: brew install webp)
# Tema bu dosyaları kendiliğinden srcset/<picture> içinde kullanır.
#
# Kullanım:  zsh araclar/gorselleri-hazirla.sh
set -e
cd "$(dirname "$0")/../tema/yucel-ayten/assets/images"

for f in *.jpg; do
  case "$f" in *-800.jpg|*-1600.jpg|paylasim-*) continue ;; esac
  w=$(sips -g pixelWidth "$f" | awk '/pixelWidth/{print $2}')
  b="${f%.jpg}"
  for g in 800 1600; do
    if [ "$w" -gt "$g" ] && [ ! -f "$b-$g.jpg" ]; then
      sips -Z "$g" -s formatOptions 82 "$f" --out "$b-$g.jpg" >/dev/null && echo "boyut: $b-$g.jpg"
    fi
  done
done

if command -v cwebp >/dev/null 2>&1; then
  for f in *.jpg doku/*.jpg; do
    [ -f "${f%.jpg}.webp" ] || { cwebp -quiet -q 80 "$f" -o "${f%.jpg}.webp" && echo "webp: ${f%.jpg}.webp"; }
  done
else
  echo "UYARI: cwebp bulunamadı; WebP kopyaları üretilmedi (brew install webp)."
fi
