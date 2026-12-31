#!/usr/bin/env bash
# Menyiapkan isi folder htdocs untuk hosting tanpa terminal (misalnya InfinityFree).
# Pemakaian: bash hosting/siapkan.sh <folder-tujuan>
set -euo pipefail
sumber="$(cd "$(dirname "$0")/.." && pwd)"
tujuan="${1:?Sebutkan folder tujuan}"

mkdir -p "$tujuan"
git -C "$sumber" archive HEAD | tar -x -C "$tujuan"
cd "$tujuan"

# Tanpa optimize-autoloader, karena hosting gratis membatasi ukuran file PHP.
cp composer.json composer.json.asli
sed -i 's/"optimize-autoloader": true/"optimize-autoloader": false/' composer.json
composer install --no-dev --no-interaction --no-progress --no-scripts
mv composer.json.asli composer.json
cp hosting/htaccess .htaccess

# Buang yang tidak dipakai di server, supaya filenya lebih sedikit.
rm -rf tests docs hosting .github deploy.sh phpunit.xml package.json package-lock.json vite.config.js \
    .editorconfig .gitattributes .npmrc resources/js resources/css
find vendor -type d \( -iname tests -o -iname test -o -name docs -o -name .github \) -prune -exec rm -rf {} +
find vendor -type f \( -iname '*.md' -o -name 'phpunit*' -o -name '*.dist' -o -name '.git*' -o -name '.editorconfig' \) -delete
find vendor/nesbot/carbon/src/Carbon/Lang -type f ! -name 'id*.php' ! -name 'en*.php' -delete

echo "Siap: $(find . -type f | wc -l) file."
