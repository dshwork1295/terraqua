#!/usr/bin/env bash
#
# Hostinger deploy poller for terraqua.id.
#
# Runs from cron, pulls origin/main, installs Composer dependencies only when
# composer.lock changed, then runs migrations and rebuilds every Laravel cache.
# Assets are built by .github/workflows/deploy.yml and committed to public/build,
# because this host has no Node.js binary available to cron.
#
# The wrapper at storage/deploy.sh copies this file to /tmp before running it,
# so `git reset --hard` cannot change the script while it is executing.

set -uo pipefail

APP_DIR="${TERRAQUA_APP_DIR:-$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)}"
PHP="${TERRAQUA_PHP:-/opt/alt/php84/usr/bin/php}"
COMPOSER="$APP_DIR/storage/composer.phar"
LOG="$APP_DIR/storage/logs/deploy.log"
MARKER="$APP_DIR/storage/app/deployed_commit"
LOCK_HASH_FILE="$APP_DIR/storage/app/composer_lock_hash"
LOCK_DIR="$APP_DIR/storage/app/deploy.lock"

mkdir -p "$(dirname "$LOG")"

if ! mkdir "$LOCK_DIR" 2>/dev/null; then
    LOCK_PID="$(cat "$LOCK_DIR/pid" 2>/dev/null || true)"

    if [ -n "$LOCK_PID" ] && kill -0 "$LOCK_PID" 2>/dev/null; then
        exit 0
    fi

    rm -rf "$LOCK_DIR"
    mkdir "$LOCK_DIR" || exit 0
fi

echo "$$" > "$LOCK_DIR/pid"
trap 'rm -rf "$LOCK_DIR"' EXIT

cd "$APP_DIR" || exit 1

exec >> "$LOG" 2>&1

echo "=== $(date -u '+%Y-%m-%dT%H:%M:%SZ') deploy start ==="

# Hostinger injects DB_* and MAIL_* variables into the PHP environment. They
# override .env, so remove them before Laravel reads the configuration.
unset DB_HOST DB_PASSWORD
unset MAIL_MAILER MAIL_HOST MAIL_PORT MAIL_USERNAME MAIL_PASSWORD MAIL_SCHEME
unset MAIL_FROM_ADDRESS MAIL_FROM_NAME MAIL_URL MAIL_EHLO_DOMAIN MAIL_SENDMAIL_PATH MAIL_LOG_CHANNEL

if ! git fetch --quiet origin main; then
    echo "git fetch failed"
    exit 1
fi

REMOTE="$(git rev-parse origin/main)"
DEPLOYED="$(cat "$MARKER" 2>/dev/null || true)"

if [ "$REMOTE" = "$DEPLOYED" ]; then
    echo "already deployed $REMOTE"
    exit 0
fi

PREVIOUS="$(git rev-parse HEAD)"
echo "deploying $REMOTE (previous $PREVIOUS)"

if ! git reset --hard "$REMOTE"; then
    echo "git reset failed"
    exit 1
fi

LOCK_HASH="$(git hash-object composer.lock)"
SAVED_LOCK_HASH="$(cat "$LOCK_HASH_FILE" 2>/dev/null || true)"

if [ -f "$COMPOSER" ] && [ "$LOCK_HASH" != "$SAVED_LOCK_HASH" ]; then
    echo "composer install"

    if ! "$PHP" "$COMPOSER" install --no-dev --optimize-autoloader --no-interaction --no-progress; then
        echo "composer failed; rolling back to $PREVIOUS"
        git reset --hard "$PREVIOUS"
        exit 1
    fi

    echo "$LOCK_HASH" > "$LOCK_HASH_FILE"
else
    echo "composer skipped (lock unchanged or composer.phar missing)"
fi

if ! "$PHP" artisan migrate --force; then
    echo "migrate failed"
    exit 1
fi

"$PHP" artisan filament:upgrade
"$PHP" artisan config:cache
"$PHP" artisan route:cache
"$PHP" artisan view:cache
"$PHP" artisan filament:cache-components
"$PHP" artisan queue:restart

echo "$REMOTE" > "$MARKER"
echo "=== $(date -u '+%Y-%m-%dT%H:%M:%SZ') deploy done $REMOTE ==="
