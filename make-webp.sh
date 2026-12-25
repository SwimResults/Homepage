#!/bin/sh
# Writes a smaller WebP copy next to each PNG and JPG in src/images (photo.jpg -> photo.jpg.webp). Apache sends the copy
# instead of the original if the browser supports it (src/.htaccess), so pages and blog posts keep the original address.
# Run it after adding or changing an image, and commit the copies. Needs cwebp: apt install webp
set -e
cd "$(dirname "$0")/src/images"
find . -type f \( -iname '*.png' -o -iname '*.jpg' -o -iname '*.jpeg' \) -size +30k ! -path './favicon/*' | while read -r f; do
    if [ -f "$f.webp" ] && [ "$f.webp" -nt "$f" ]; then continue; fi
    width=$(cwebp -q 82 -m 6 -metadata icc "$f" -o "$f.webp" 2>&1 | sed -n 's/^Dimension: *\([0-9]*\) x.*/\1/p')
    if [ "${width:-0}" -gt 1920 ]; then cwebp -quiet -q 82 -m 6 -metadata icc -resize 1920 0 "$f" -o "$f.webp"; fi
    # no gain: keep only the original
    if [ "$(stat -c %s "$f.webp")" -ge "$(stat -c %s "$f")" ]; then rm "$f.webp"; fi
done
