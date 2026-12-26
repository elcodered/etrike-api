#!/bin/sh
set -eu

cd "$(dirname "$0")/.."

# The locked framework's session handlers are incompatible with PHP 8.6.
supports_runtime() {
    "$1" -r 'exit(PHP_VERSION_ID >= 80200 && PHP_VERSION_ID < 80600 ? 0 : 1);' 2>/dev/null
}

if [ -n "${PHP_BIN:-}" ]; then
    if ! supports_runtime "$PHP_BIN"; then
        echo "PHP_BIN must point to PHP 8.2–8.5 (PHP 8.3 recommended)." >&2
        exit 1
    fi
else
    PHP_BIN=""
    for candidate in php php8.3 php83 /opt/homebrew/opt/php@8.3/bin/php /usr/local/opt/php@8.3/bin/php; do
        if command -v "$candidate" >/dev/null 2>&1 && supports_runtime "$candidate"; then
            PHP_BIN="$candidate"
            break
        fi
    done
    if [ -z "$PHP_BIN" ]; then
        echo "Install PHP 8.3 or set PHP_BIN to a PHP 8.2–8.5 executable." >&2
        exit 1
    fi
fi

# Symfony honors PHP_BINARY when spawning the server; pin it to our selection.
PHP_BINARY=$("$PHP_BIN" -r 'echo PHP_BINARY;')
export PHP_BINARY

exec "$PHP_BIN" artisan serve --host=127.0.0.1 --port=8017 "$@"
