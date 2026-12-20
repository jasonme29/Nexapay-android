# NEXAPAY API — Docker deployment

This deployment stack runs the Laravel API, PostgreSQL, Redis, a queue worker, scheduler, Nginx and Caddy TLS termination. It is a deployment foundation, **not proof of production financial readiness**. Provider contracts, credentials, security review, monitoring, backups and regulatory approvals remain separate requirements.

## Prerequisites

- A Linux host with Docker Engine and the Docker Compose plugin.
- Two domain names whose DNS A/AAAA records point to the host: one for the API and one for the web admin console.
- Inbound TCP ports 80 and 443 available for Caddy certificate issuance and HTTPS.
- Strong, unique database and Redis passwords.

## Configure secrets

1. Copy `.env.compose.example` to root `.env`. Set `APP_DOMAIN` (API domain), `ADMIN_DOMAIN` (web admin domain), `POSTGRES_PASSWORD` and `REDIS_PASSWORD` to real values. Do not commit either file.
2. Copy `backend/.env.docker.example` to `backend/.env.docker`.
3. Set `APP_KEY` in `backend/.env.docker`. Generate one with a PHP 8.2+ CLI:

   ```sh
   php -r 'echo "base64:".base64_encode(random_bytes(32)).PHP_EOL;'
   ```

4. Set `APP_URL=https://<api-domain>` and `CORS_ALLOWED_ORIGINS=https://<admin-domain>`. Set `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, `REDIS_PASSWORD` to match root `.env`.
5. Keep every payment provider disabled until the relevant merchant account, contract, API credentials, webhook verification and certification are approved. The example configuration leaves providers disabled.

## Start

```sh
docker compose config
docker compose up -d --build
docker compose ps
docker compose logs -f app
```

The API container runs `php artisan migrate --force` on startup. The queue and scheduler containers do not run migrations. Caddy obtains and renews TLS certificates for both domains automatically once public DNS resolves to this host.

- API health endpoint: `https://<api-domain>/api/v1/health`.
- Web admin console: `https://<admin-domain>`.

## Operational commands

```sh
docker compose logs -f app queue scheduler caddy
docker compose exec app php artisan migrate:status
docker compose exec app php artisan optimize:clear
docker compose exec app php artisan queue:failed
docker compose exec app php artisan queue:retry all
docker compose pull db redis caddy
docker compose up -d --build
```

## Backups and recovery

- Back up the PostgreSQL volume using a tested, encrypted off-host backup process.
- Back up and protect the Redis volume only if queue durability is required; PostgreSQL remains the financial system of record.
- Protect the Caddy data volume because it contains TLS certificate state.
- Test restore procedures before accepting real transactions.
- Never use synthetic demo data as financial records.

## Production gate

Before any real money movement: complete an independent security review, threat model, penetration test, database restore test, ledger reconciliation validation, incident response plan, provider certification, production webhook secrets, key rotation, alerting/monitoring, legal review and applicable regulatory approvals. The web admin console is a role-aware organization workspace, not a platform-super-admin console. This stack does not enable Chapa live mode or bank/mobile-money connections by itself.
