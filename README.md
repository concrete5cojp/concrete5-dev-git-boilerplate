# concrete5 Git Boilerplate for client work

A Git repository template for Concrete CMS 9.5 site development. Concrete CMS core is installed through Composer, and a Docker Compose environment (PHP 8.3, nginx, MySQL 8.4) runs the site locally.

## Requirements

- Git
- Docker with Compose v2 (`docker compose`)

The commands below run PHP, Composer and MySQL inside containers, so PHP does not need to be installed on the host.

## What this repository contains

| Path | Purpose |
| --- | --- |
| `composer.json`, `composer.lock` | Concrete CMS core, its dependency patches and development tools. Commit both files. |
| `concrete/` | Concrete CMS core, installed by Composer. Not committed. |
| `vendor/` | Composer dependencies. Not committed. |
| `application/bootstrap/autoload.php` | Loads `vendor/autoload.php` and the `.env` file. |
| `application/config/live.database.php` | Database connection, read from environment variables. Used when `CONCRETE5_ENV=live`. |
| `application/config/concrete.php` | Concrete CMS overrides. |
| `.env.example` | Template for the `.env` file. |
| `compose.yaml`, `docker/` | Docker Compose services, PHP image and nginx configuration. |
| `.php-cs-fixer.dist.php`, `phpunit.xml.dist`, `tests/` | Coding style and test configuration. |
| `.github/` | Continuous integration workflow and Dependabot configuration. |

Concrete CMS core is not stored in Git. Composer creates `concrete/` from `concrete5/core`.

## Quick start

1. Clone the repository and create your environment file:

   ```sh
   git clone git@github.com:concrete5cojp/concrete5-dev-git-boilerplate.git my-site
   cd my-site
   cp .env.example .env
   ```

2. Edit `.env` and replace every `change-me` value with a unique password. `ADMIN_PASSWORD` is the password for the Concrete CMS `admin` account created in step 5.

3. Install the Composer dependencies:

   ```sh
   docker compose run --rm php composer install --no-interaction --no-progress
   ```

4. Start the containers and wait until they are healthy:

   ```sh
   docker compose up -d --wait
   ```

5. Install Concrete CMS into the empty database. This reads `ADMIN_PASSWORD` from `.env`:

   ```sh
   set -a; . ./.env; set +a
   docker compose exec -T -u www-data -e CONCRETE5_INSTALLED=false php \
     php concrete/bin/concrete c5:install \
       --db-server=db \
       --db-database="$DB_DATABASE" \
       --db-username="$DB_USERNAME" \
       --db-password="$DB_PASSWORD" \
       --site="My Site" \
       --canonical-url="http://localhost:${HTTP_PORT}/" \
       --starting-point=atomik_blank \
       --admin-email=admin@example.com \
       --admin-password="$ADMIN_PASSWORD" \
       --language=en_US \
       --site-locale=en_US \
       --no-interaction
   ```

6. Open `http://localhost:8080/` (or the port set by `HTTP_PORT`) and sign in at `/index.php/login` with `admin` and the password you set.

The `--canonical-url` value must end with a slash, or the installer's precondition check fails.

To stop the containers and keep the database: `docker compose down`. To stop them and delete the database: `docker compose down -v`.

## Configuration

Settings are read from `.env`. Variables already set in the shell take precedence over values in the file.

| Variable | Default | Description |
| --- | --- | --- |
| `DB_DATABASE` | `concrete` | Database name. Also used as the database created by the MySQL container. |
| `DB_USERNAME` | `concrete` | Database user. Also created by the MySQL container. |
| `DB_PASSWORD` | none | Database password. Required. |
| `MYSQL_ROOT_PASSWORD` | none | Root password for the MySQL container. Required. |
| `ADMIN_PASSWORD` | none | Password for the `admin` account created by `c5:install`. |
| `HTTP_PORT` | `8080` | Host port for the website. |

`CONCRETE5_ENV=live` is set in `compose.yaml`, and the PHP container gets `DB_SERVER=db`.

Docker Compose stops with an error if `DB_PASSWORD` or `MYSQL_ROOT_PASSWORD` is not set.

The installer writes `application/config/database.php`, which contains the database password. That file, `.env`, and the installer files `application/config/site_install*.php` are listed in `.gitignore` and must not be committed.

## Development

Run Composer commands in the PHP container:

```sh
docker compose run --rm php composer test          # PHPUnit
docker compose run --rm php composer cs:check      # coding style (dry run)
docker compose run --rm php composer cs:fix        # apply coding style fixes
docker compose run --rm php composer audit --locked  # security advisories
```

Put site code in `application/`, `packages/` and `application/themes/`, as in a standard Concrete CMS installation. Put tests in `tests/`.

## Upgrading Concrete CMS

Change the version constraint for `concrete5/core` in `composer.json`, then run:

```sh
docker compose run --rm php composer update concrete5/core --with-all-dependencies
```

Review the [Concrete CMS release notes](https://documentation.concretecms.org/developers/introduction/version-history) before upgrading. Commit the updated `composer.lock` with the change.

## Security and dependency updates

- `composer audit --locked` runs in CI on every pull request and weekly.
- Dependabot opens pull requests weekly for Composer, GitHub Actions, and Docker images. It does not merge them automatically.
- `composer.json` ignores advisory `PKSA-w9tt-7782-78jx` (league/flysystem 1.x, CVE-2026-102601). Concrete CMS 9.5.7 depends on league/flysystem 1.x. `concretecms/dependency-patches` patches the affected code when Composer installs the dependencies. Remove the ignore entry once league/flysystem is upgraded beyond the affected versions.

## Continuous integration

The workflow in `.github/workflows/ci.yml` runs two jobs:

- **Composer**, on PHP 8.2: `composer validate --strict`, `composer install`, `composer audit --locked`, `composer check-platform-reqs`, `composer cs:check` and `composer test`.
- **Docker**: validates `compose.yaml`, builds the stack, installs Concrete CMS and checks the front page, the login page and that internal paths return 404.

## Troubleshooting

- **Port already in use:** set `HTTP_PORT` in `.env` to a free port, then run `docker compose up -d --wait` again.
- **Permission errors on Linux:** the PHP container runs as `www-data` (uid 33). If Concrete CMS cannot write to its directories, run `sudo chown -R 33:33 application/config application/files packages updates`. This has not been tested on Linux.
- **Installer precondition failed:** check the message. The most common cause is a canonical URL without a trailing slash.
- **Changes to `.env` not applied:** containers read their environment at start. Run `docker compose up -d --wait` again after editing `.env`.

## Changes from the previous version of this template

- PHP 8.2 or later is required. PHP 7.x is no longer supported.
- Concrete CMS core is installed by Composer into `concrete/` instead of being copied into the repository.
- The Composer `vendor/` directory is at the project root.
- Database settings are read from environment variables (`live.database.php`).
- Coding style uses PHP-CS-Fixer 3 (`.php-cs-fixer.dist.php`) instead of `.php_cs.dist`.

## History

- 2020.8.24 Keep `/composer.json` and add `vendor` to `.gitignore`
- 2020.4.17 Added Panic's Nova project files to `.gitignore`
- 2019.2.20 Initial commit based on 8.4.4 & 8.5.0RC1

## License

MIT License. See [LICENSE.TXT](LICENSE.TXT).

## Contributors

- Katz Ueno
- Furuya
- aye
- Phoo Pwint Wai
- phoopw
