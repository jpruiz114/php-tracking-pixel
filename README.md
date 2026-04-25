# php-tracking-pixel — educational demo only

**php-tracking-pixel** is a small repository that shows how a minimal “tracking pixel” request flow works. It is not a security product, not a privacy-preserving analytics stack, and not something you should copy into production without serious changes and legal review.

## What you can learn here

- How an HTTP request to a tiny image (or a bare endpoint) can trigger server-side logic.
- How a PHP app might read `REMOTE_ADDR` versus proxy headers (`HTTP_CLIENT_IP`, `HTTP_X_FORWARDED_FOR`) — and why trusting forwarded headers is subtle and often unsafe without a controlled reverse proxy.
- A minimal pattern: log something (here: a client IP) to a database on each hit.
- Modern PHP **8.5+** only: `declare(strict_types=1)`, PDO with **parameterized** inserts, PSR-4 autoloading, and small language demos such as `array_first()` (first `X-Forwarded-For` hop) and the **pipe** operator (`|>`) when resolving the request IP.

## What this is **not**

- **Not** guidance on lawful tracking: IP addresses are often considered personal data. Collecting them usually requires a lawful basis, transparency, retention limits, and sometimes consent, depending on jurisdiction and use case.
- **Not** production-ready: even with prepared statements, this remains a tiny demo — no authentication, no rate limiting, no abuse controls, no retention policy in code, and no hardened proxy header policy.
- **Not** endorsed for embedding on third-party sites or in email campaigns without explicit consent and a clear privacy policy.

If you deploy something like this in the real world, you are responsible for compliance, security, and misuse.

## How the demo is wired

| Path | Behavior |
|------|------------|
| `web/index.php` | Includes the logger; responds after logging (via rewrite from `.htaccess`). |
| `web/image.php` | Logs, then returns a PNG (`assets/horizontal-bar-v1.png`) with **`Cache-Control: no-store`** so each request hits PHP (long browser cache would skip logging on repeat views). |
| `web/includes/store-ip-in-db.php` | Loads Composer autoload, calls `PhpTrackingPixel\IpLogWriter`, catches errors to `error_log` (prefix `php-tracking-pixel`). |
| `src/ClientIpResolver.php` | `PhpTrackingPixel\ClientIpResolver` — derives one validated IP from `$_SERVER` (see code for header precedence). |
| `src/IpLogWriter.php` | `PhpTrackingPixel\IpLogWriter` — opens PDO from env vars and runs `INSERT INTO IpLogs (Ip) VALUES (:ip)`. |

**Prerequisites:** PHP **8.5 or newer** and [Composer](https://getcomposer.org/). From the repository root run:

```bash
composer install
```

Environment variables: `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`.

Example table (illustrative — adjust types/indexes for your own experiments):

```sql
CREATE TABLE IpLogs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  Ip VARCHAR(45) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

## Running it

This sample targets Apache-style hosting (see `web/.htaccess` and `Procfile`). Ensure `vendor/` exists (`composer install`) so `web/includes/store-ip-in-db.php` can load the PSR-4 classes. Use any PHP 8.5 + MySQL setup you are comfortable with for local experiments; treat routing and headers as part of the lesson.

### Docker (no local PHP required)

From the repository root, with [Docker](https://docs.docker.com/get-docker/) installed:

```bash
docker compose up --build
```

- **App:** [http://localhost:8081/image.php](http://localhost:8081/image.php) (tracking pixel) or [http://localhost:8081/](http://localhost:8081/) (rewrite to `index.php`).
- **MySQL:** `localhost:3306`, database `iplogs`, user `iplogs` / password `iplogs` (see `docker-compose.yml`; change defaults before any non-local use).

The **php-tracking-pixel** `web` image runs **PHP 8.5 + Apache**, enables **PDO MySQL** and **`mod_rewrite`**, and the entrypoint runs **`composer install`** on each start so a bind-mounted tree always gets `vendor/`.

After the stack is up, run Composer or `php -l` inside the **web** container (avoids installing PHP on the host):

```bash
docker compose exec web composer install
docker compose exec web php -l src/IpLogWriter.php
```

To run a one-off command without using the custom entrypoint (faster when the stack is not running):

```bash
docker compose run --rm --entrypoint composer web install --no-interaction --no-ansi --prefer-dist
docker compose run --rm --entrypoint php web -l src/IpLogWriter.php
```

#### Verifying loads (query `IpLogs`)

Each successful log write inserts a row into **`IpLogs`** (`Ip`, plus `id` and `created_at` from the Docker init script). Generate traffic first, for example by opening [http://localhost:8081/image.php](http://localhost:8081/image.php) or [http://localhost:8081/](http://localhost:8081/) in a browser.

**From the DB container** (no local MySQL client required), from the repository root:

```bash
docker compose exec db mysql -uiplogs -piplogs iplogs -e "SELECT id, Ip, created_at FROM IpLogs ORDER BY id DESC LIMIT 20;"
```

**Interactive MySQL shell** inside the container:

```bash
docker compose exec db mysql -uiplogs -piplogs iplogs
```

Then run SQL such as:

```sql
SELECT id, Ip, created_at FROM IpLogs ORDER BY id DESC LIMIT 20;
```

**From your host** (if you have the `mysql` client installed and nothing else is bound to host port `3306`):

```bash
mysql -h 127.0.0.1 -P 3306 -u iplogs -piplogs iplogs -e "SELECT id, Ip, created_at FROM IpLogs ORDER BY id DESC LIMIT 20;"
```

Credentials and database name match **`docker-compose.yml`** (`iplogs` / `iplogs` / `iplogs`). If inserts never appear, check **`docker compose ps`**, hit **`/image.php`** again, and inspect **`docker compose logs web`** for lines prefixed with **`[php-tracking-pixel]`**. The `iplogs` database and table are created on **first** MySQL volume initialization; if you changed init SQL after data already existed, use a fresh volume (**`docker compose down -v`**, which **deletes** stored rows) before bringing the stack up again.

## If you need real analytics or security telemetry

Use maintained tools designed for that job (self-hosted or commercial), for example general web analytics or application observability platforms, and follow their privacy and deployment guides.

## License

See [LICENSE](LICENSE). Software is provided “as is”, without warranty, for educational use.
