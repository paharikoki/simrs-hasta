#!/bin/bash
set -e

# ---------------------------------------------------------------------------
# Match www-data UID/GID with the host user so bind-mounted paths remain
# writable without using chmod 777.
# ---------------------------------------------------------------------------
HOST_UID="${HOST_UID:-33}"
HOST_GID="${HOST_GID:-33}"

if [ "$HOST_GID" != "$(id -g www-data)" ]; then
    groupmod -o -g "$HOST_GID" www-data
fi
if [ "$HOST_UID" != "$(id -u www-data)" ]; then
    usermod -o -u "$HOST_UID" www-data
fi

# ---------------------------------------------------------------------------
# Writable directories required by CodeIgniter 4
# ---------------------------------------------------------------------------
for dir in writable/cache writable/logs writable/session writable/uploads writable/debugbar \
           public/uploads/images public/uploads/files public/thumbs \
           filemanager/source filemanager/thumbs; do
    mkdir -p "/var/www/html/${dir}"
done

chown -R www-data:www-data /var/www/html/writable /var/www/html/public/uploads \
                           /var/www/html/public/thumbs /var/www/html/filemanager 2>/dev/null || true
chmod -R u+rwX,g+rwX /var/www/html/writable 2>/dev/null || true

# ---------------------------------------------------------------------------
# Verify ionCube Loader early. This project contains encoded PHP files
# (for example Appset.php and SimrsController.php) and will fail hard without it.
# ---------------------------------------------------------------------------
if ! php -m | grep -qi 'ionCube'; then
    echo "FATAL: ionCube Loader is not active. Encoded PHP files cannot run." >&2
    php -v >&2
    exit 1
fi

# Compose's depends_on: service_healthy already guarantees that MySQL is
# accepting connections before this container starts. Do not perform a second
# application-user ping here: during first-run dump initialization that user
# may not be available until the initialization scripts finish.

echo "ionCube: $(php -r 'echo phpversion("ionCube Loader") ?: "loaded";')"
echo "PHP    : $(php -r 'echo PHP_VERSION;')"

exec "$@"
