# Local Android-to-API testing (Windows)

This helper starts the Laravel API on a Windows development computer so a physical Android phone on the same Wi-Fi can reach it.

## Run
1. Install PHP 8.2+ with `pdo_sqlite`, Composer, and Git.
2. Open PowerShell in the repository root.
3. Run:

```powershell
Set-ExecutionPolicy -Scope Process Bypass
.\scripts\start-local-api.ps1
```

The script installs Composer dependencies if needed, creates a separate SQLite database (`backend/database/nexapay-local.sqlite`), configures local file cache/session and synchronous jobs, generates an application key, runs migrations, and starts Laravel on port 8000.

## Connect the phone
- Keep the computer and phone on the same Wi-Fi network.
- The script prints the computer IPv4 address. In NEXAPAY, enter `http://<COMPUTER-IP>:8000/api/v1/` in the API connection field.
- Tap **Test connection**. Continue only when the health check reports `operational`.
- If the test cannot connect, allow inbound TCP port 8000 on the Windows **Private** network profile and confirm both devices are on the same network.
- Keep the PowerShell window open while using the app; closing it stops the API.

## Scope and safety
- This is a local development convenience, not a hosted or production service.
- It uses an isolated local SQLite database and disables all external payment, identity, notification and FX providers.
- Use synthetic test information only. Do not use real customer data, real passwords, real payments or production credentials.
- The phone must be able to reach the computer over the local network. `10.0.2.2` is only the Android Emulator host alias and is not the computer IP for a physical phone.
- Production must use PostgreSQL, HTTPS, managed secrets, backups, monitoring, hardened hosting and the required legal/provider/security approvals.
