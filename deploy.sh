#!/bin/zsh
# Deploys the committed state of this repository over SSH, using your own SSH key.
# Run from your Mac: ./deploy.sh staging   or   ./deploy.sh production
#
# Frontend assets are built locally and committed (npm run build). The server's .env, storage,
# caches and the SQLite database are never overwritten or deleted; migrations run on the server
# after the upload. public/.htaccess comes from the repository, but the lines a host's control
# panel puts above its own marker (Hostpoint: `Use php-fpm …` above `#@__HCP_END__@#`) are kept.
set -euo pipefail
cd "$(dirname "$0")"

# Plesk server «jona» (46.231.204.167), SSH on port 2121 as immolaria.ch. The SSH login is chrooted to the
# subscription, so the sites sit at /staging.immolaria.ch and /production.immolaria.ch, each with public/ as document root.
TARGET=${1:-}
case $TARGET in
	staging) DEFAULT_DEST=/staging.immolaria.ch ;;
	production) DEFAULT_DEST=/production.immolaria.ch ;;
	*) echo "Usage: ./deploy.sh staging|production"; exit 1 ;;
esac
HOST=${DEPLOY_HOST:-immolaria.ch@46.231.204.167}
PORT=${DEPLOY_PORT:-2121}
DEST=${DEPLOY_PATH:-$DEFAULT_DEST}
# PHP binary on the server: the default `php` over SSH is Plesk's 8.4 (composer.json needs ^8.3). Override with DEPLOY_PHP.
REMOTE_PHP=${DEPLOY_PHP:-php}

if [[ -z $HOST || -z $DEST ]]; then
	echo "Set HOST and DEST in deploy.sh (or DEPLOY_HOST / DEPLOY_PATH) first."
	exit 1
fi
if [[ $TARGET == production ]]; then
	read -q "?Deploy $(git rev-parse --short HEAD) to PRODUCTION? [y/N] " || { echo; exit 1; }
	echo
fi
if [[ -n $(git status --porcelain) ]]; then
	echo "You have uncommitted changes. Commit them first; only committed code is deployed."
	exit 1
fi
if [[ ! -f public/build/manifest.json ]]; then
	echo "public/build is missing. Run 'npm run build' and commit the result."
	exit 1
fi

echo "Running tests…"
php artisan test

STAGE=$(mktemp -d)
trap 'rm -rf "$STAGE"' EXIT
# mktemp creates the folder as 700; rsync would copy that onto the site folder and lock out the web server.
chmod 755 "$STAGE"

echo "Preparing $(git rev-parse --short HEAD)…"
git archive HEAD | tar -x -C "$STAGE"
composer install --working-dir="$STAGE" --no-interaction --no-progress --no-dev --optimize-autoloader --quiet

# Hostpoint picks the PHP version with a `Use php-fpm …` line at the top of .htaccess; save it before the upload replaces the file.
HOSTER_LINES=$(ssh -p "$PORT" "$HOST" "[ -f '$DEST/public/.htaccess' ] && sed -n '/^#@__HCP_END__@#/q;/^Use /p' '$DEST/public/.htaccess'" || true)

echo "Uploading…"
rsync -az --delete -e "ssh -p $PORT" \
	--exclude '/.github' --exclude '/node_modules' --exclude '/tests' --exclude '/artwork' --exclude '/scripts' \
	--exclude '/.env' --exclude '/public/hot' --exclude '/deploy.sh' \
	--filter 'protect /storage/**' \
	--filter 'protect /bootstrap/cache/*.php' \
	--filter 'protect /database/database.sqlite' \
	--filter 'protect /public/.well-known/' \
	"$STAGE/" "$HOST:$DEST/"

if [[ -n $HOSTER_LINES ]]; then
	echo "Restoring the host's .htaccess lines…"
	printf '%s\n#@__HCP_END__@#\n# Anything after the comment above is left alone\n\n' "$HOSTER_LINES" \
		| ssh -p "$PORT" "$HOST" "cd '$DEST/public' && cat - .htaccess > .htaccess.new && mv .htaccess.new .htaccess"
fi

# Caches are cleared, not rebuilt: an edit to the server's .env applies at once (a cached config would
# keep the old values until the next `artisan optimize`).
echo "Migrating and clearing caches…"
ssh -p "$PORT" "$HOST" "cd '$DEST' && touch database/database.sqlite && $REMOTE_PHP artisan migrate --force >/dev/null && $REMOTE_PHP artisan optimize:clear >/dev/null"

echo "Deployed $(git rev-parse --short HEAD) to $TARGET ($HOST:$DEST)"
