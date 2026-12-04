#!/usr/bin/env bash
# Update the live MASI app from GitHub. Run on the server:  bash ~/masi/deploy.sh
# Never edit files directly on the server: make changes locally, commit, push, then run this.
set -e

APP_DIR="$(cd "$(dirname "$0")" && pwd)"
# Find a PHP that is 8.3+ AND has the extensions Laravel and Composer need.
# (A PHP can be installed without them, e.g. an unused alt-php84 on CloudLinux, so check, don't assume.)
php_ok() {
  [ -x "$(command -v "$1")" ] || return 1
  "$1" -r 'foreach (["phar","dom","mbstring","pdo_mysql","openssl","tokenizer","xml","fileinfo"] as $e) { if (!extension_loaded($e)) exit(1); } exit(version_compare(PHP_VERSION, "8.3.0", ">=") ? 0 : 1);' 2>/dev/null
}
if [ -z "$PHP" ]; then
  # The version chosen in cPanel "Select PHP Version" first, then known install paths.
  for p in php /opt/alt/php83/usr/bin/php /opt/cpanel/ea-php83/root/usr/bin/php \
           /opt/alt/php84/usr/bin/php /opt/cpanel/ea-php84/root/usr/bin/php; do
    if php_ok "$p"; then PHP="$p"; break; fi
  done
fi
if [ -z "$PHP" ] || ! php_ok "$PHP"; then
  echo "No suitable PHP found. Need PHP 8.3+ with phar, dom, mbstring, pdo_mysql, openssl, tokenizer, xml, fileinfo." >&2
  echo "Pick PHP 8.3 in cPanel (Select PHP Version) or run: PHP=/opt/alt/php83/usr/bin/php bash deploy.sh" >&2
  exit 1
fi
COMPOSER="$(command -v composer || echo "$APP_DIR/composer.phar")"

cd "$APP_DIR"
echo "==> Using $($PHP -r 'echo PHP_VERSION;')"

$PHP artisan down --retry=30 || true
trap '$PHP artisan up' EXIT

echo "==> Pulling latest code"
git pull --ff-only origin master

echo "==> Installing PHP packages"
# allow_url_fopen is off on this host; Composer needs it, so switch it on for Composer only.
$PHP -d allow_url_fopen=On -d memory_limit=-1 "$COMPOSER" install --no-dev --optimize-autoloader --no-interaction

echo "==> Database changes"
$PHP artisan migrate --force

echo "==> Refreshing caches"
$PHP artisan optimize:clear
$PHP artisan optimize

echo "==> Done. Site is back up."
