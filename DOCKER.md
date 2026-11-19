# Docker Setup

This project includes a working Docker setup for:

- PHP 8.2 + Apache
- ionCube Loader
- MySQL 8.0
- phpMyAdmin
- automatic ordered import of all application SQL dumps on first startup

## Included Files

- `docker-compose.yml`
- `docker/php/Dockerfile`
- `docker/php/entrypoint.sh`
- `docker/php/php.ini`
- `docker/php/vhost.conf`
- `docker/mysql/my.cnf`
- `docker/mysql-init/01-create-databases.sql`
- `docker/mysql-init/02-import-dumps.sh`
- `.env.docker.example`

## Why PHP 8.2

The project contains ionCube-encoded files such as:

- `app/Libraries/Appset.php`
- `app/Controllers/SimrsController.php`

The committed Composer dependencies require PHP 8.2 or newer. The ionCube-encoded files are also compatible with PHP 8.2, and this setup uses the bundled loader:

- `ic_ext/ic_ext_linux_64/ioncube_loader_lin_8.2.so`

## App Links

- App: [http://localhost:8080/](http://localhost:8080/)
- phpMyAdmin: [http://localhost:8081/](http://localhost:8081/)
- MySQL from host: `127.0.0.1:3307`

Default DB login:

- Server: `db` from containers, or `127.0.0.1` from host
- User: `simrs`
- Password: `simrs`
- Root password: `root`

## First Run

1. Copy the Docker env file:

```bash
cp .env.docker.example .env.docker
```

2. Adjust host UID/GID if needed:

```bash
id -u
id -g
```

Then update `HOST_UID` and `HOST_GID` in `.env.docker`.

3. Pull only the public images:

```bash
docker compose --env-file .env.docker pull
```

4. Build and start all services:

```bash
docker compose --env-file .env.docker build --no-cache app
docker compose --env-file .env.docker up -d --force-recreate
```

The first command intentionally avoids Docker's previous PHP 8.1 image cache. Subsequent starts only need `docker compose --env-file .env.docker up -d`.

5. Watch the first startup:

```bash
docker compose --env-file .env.docker logs -f db app
```

## Important First-Start Note

On the first MySQL startup, Docker automatically creates all 4 databases and runs a two-phase import to handle circular cross-database dependencies.

Phase 1 imports tables and data from:

1. `esirs_rshasta202607291157.sql`
2. `esirs_rshasta_farmasi202607291157.sql`
3. `esirs_rshasta_antrian202607291157.sql`
4. `esirs_rshasta_genlogs202607291157.sql`

Phase 2 creates all deferred views after every database table exists. This is required because the main database has views that reference `esirs_rshasta_farmasi`, while farmasi also has views that reference `esirs_rshasta`.

The import uses `max_allowed_packet=512M`, `ROW_FORMAT=DYNAMIC`, and a relaxed InnoDB strict mode for the legacy schema. It can take a long time because the main dump is large.

## Re-import All Databases

The init scripts run only when the MySQL volume is empty. To import everything again from the beginning:

```bash
docker compose --env-file .env.docker down -v
docker compose --env-file .env.docker up -d --build
```

Wait until the import completes:

```bash
docker compose --env-file .env.docker logs -f db
```

Do not interrupt the DB container during the main dump import. If the process is interrupted, run `down -v` again and restart so MySQL starts with a clean volume.

## Save Database State

The `db_data` Docker volume persists database changes across container restarts. Do not use `down -v` unless you want to delete the database.

Check progress from another terminal:

```bash
docker compose --env-file .env.docker exec db mysql -uroot -proot -e "SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA='esirs_rshasta';"
```

Or watch the DB logs:

```bash
docker compose --env-file .env.docker logs -f db
```

If you want to save the current state of the database (after manual changes or after a successful large import), create a Docker volume backup or export via phpMyAdmin:

- [http://localhost:8081/](http://localhost:8081/)

## Stop / Restart

Stop:

```bash
docker compose --env-file .env.docker down
```

Stop and remove database data (WARNING: deletes all DB content):

```bash
docker compose --env-file .env.docker down -v
```

Restart:

```bash
docker compose --env-file .env.docker restart
```

## Rebuild App Image

When you change:

- `docker/php/Dockerfile`
- `docker/php/php.ini`
- `docker/php/vhost.conf`
- ionCube loader setup

Rebuild the app image:

```bash
docker compose --env-file .env.docker build app
docker compose --env-file .env.docker up -d
```

## Custom Configuration

### PHP

File: `docker/php/php.ini`

Custom values:

- `display_errors=On`
- `max_execution_time=300`
- `max_input_time=300`
- `max_input_vars=10000`
- `memory_limit=1024M`
- `upload_max_filesize=128M`
- `post_max_size=128M`
- `session.gc_maxlifetime=7200`
- `date.timezone=Asia/Jakarta`
- `variables_order=EGPCS`
- `opcache.memory_consumption=256`
- `opcache.validate_timestamps=1`
- `opcache.save_comments=1`

### Apache

File: `docker/php/vhost.conf`

Custom behavior:

- root `index.php` is used as the front controller
- `.htaccess` is enabled
- `mod_rewrite` is enabled
- internal directories are blocked from direct access
- sensitive files such as `.env`, `.sql`, `licence.xml`, `composer.json` are blocked

### MySQL

File: `docker/mysql/my.cnf`

Custom behavior:

- server charset: `utf8mb4`
- collation: `utf8mb4_unicode_ci`
- `max_allowed_packet=512M`
- relaxed `sql_mode` for legacy queries
- `mysql_native_password` authentication
- `log_bin_trust_function_creators=1`

## phpMyAdmin

Open:

- [http://localhost:8081/](http://localhost:8081/)

Login with:

- Server: `db`
- Username: `simrs` or `root`
- Password: value from `.env.docker`

## Health Checks

Useful commands:

```bash
docker compose --env-file .env.docker ps
docker compose --env-file .env.docker logs app --tail=100
docker compose --env-file .env.docker logs db --tail=100
docker compose --env-file .env.docker exec app php -v
docker compose --env-file .env.docker exec app php -m | grep -i ioncube
docker compose --env-file .env.docker exec app php -r 'echo phpversion("ionCube Loader"), PHP_EOL;'
```

## Troubleshooting

### `permission denied while trying to connect to the docker API`

Your shell session does not currently have Docker daemon access.

Try:

```bash
newgrp docker
docker version
```

If that still fails, log out and log back in, then try again.

### `pull access denied for simrs-hastahusada`

That means Docker is trying to pull the app image from a registry.

This project app must be built locally from `docker/php/Dockerfile`, not pulled.

Use:

```bash
docker compose --env-file .env.docker pull
docker compose --env-file .env.docker up -d --build
```

### `Docker Compose requires buildx plugin to be installed`

Your Docker CLI is missing the `buildx` plugin used by Compose for local builds.

Check it with:

```bash
docker buildx version
```

Install the Docker `buildx` plugin, then run:

```bash
docker compose --env-file .env.docker up -d --build
```

### Database import does not run again

The import scripts only run when the MySQL data volume is empty.

To re-run the full initialization:

```bash
docker compose --env-file .env.docker down -v
docker compose --env-file .env.docker up -d
```

## Notes

- This setup keeps the source code bind-mounted for easy development.
- The application is served from the project root because this project uses root `index.php`, not `public/index.php`.
- The original root `php.ini` and `.user.ini` are host files from cPanel and are not used by the container.
