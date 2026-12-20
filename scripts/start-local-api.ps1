$ErrorActionPreference = "Stop"
$repoRoot = Split-Path -Parent $PSScriptRoot
$backendPath = Join-Path $repoRoot "backend"
if (-not (Get-Command php -ErrorAction SilentlyContinue)) { throw "PHP 8.2+ is required. Install PHP and add it to PATH." }
if (-not (Get-Command composer -ErrorAction SilentlyContinue)) { throw "Composer is required. Install Composer and add it to PATH." }
Push-Location $backendPath
try {
    $phpVersion = [version]((php -r "echo PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION;") -join "")
    if ($phpVersion -lt [version]"8.2") { throw "NEXAPAY requires PHP 8.2 or newer. Detected $phpVersion." }
    $extensions = (php -r "echo implode(',', get_loaded_extensions());") -join ""
    if ($extensions -notmatch "(?i)pdo_sqlite") { throw "PHP extension pdo_sqlite is missing. Enable it in php.ini, then rerun this script." }
    if (-not (Test-Path ".env")) { Copy-Item ".env.example" ".env" }
    elseif (-not (Test-Path ".env.local-device.backup")) { Copy-Item ".env" ".env.local-device.backup" }
    if (-not (Test-Path "vendor/autoload.php")) {
        composer install --no-interaction --prefer-dist
        if ($LASTEXITCODE -ne 0) { throw "Composer dependency installation failed." }
    }
    $envText = Get-Content ".env" -Raw
    $settings = [ordered]@{
        APP_ENV = "local"
        APP_DEBUG = "true"
        APP_URL = "http://localhost:8000"
        DB_CONNECTION = "sqlite"
        DB_DATABASE = "database/nexapay-local.sqlite"
        CACHE_STORE = "file"
        QUEUE_CONNECTION = "sync"
        SESSION_DRIVER = "file"
        CHAPA_ENABLED = "false"
        TELEBIRR_ENABLED = "false"
        MPESA_ENABLED = "false"
        ADDISPAY_ENABLED = "false"
        FAYDA_ENABLED = "false"
        FCM_ENABLED = "false"
        SMS_ENABLED = "false"
        FX_RATES_ENABLED = "false"
    }
    foreach ($entry in $settings.GetEnumerator()) {
        $pattern = "(?m)^" + [regex]::Escape($entry.Key) + "=.*$"
        $line = $entry.Key + "=" + $entry.Value
        if ($envText -match $pattern) { $envText = [regex]::Replace($envText, $pattern, [System.Text.RegularExpressions.MatchEvaluator]{ param($match) $line }) }
        else { $envText += "`r`n" + $line }
    }
    [System.IO.File]::WriteAllText((Join-Path (Get-Location) ".env"), $envText, (New-Object System.Text.UTF8Encoding($false)))
    if (-not (Test-Path "database/nexapay-local.sqlite")) { New-Item -ItemType File -Path "database/nexapay-local.sqlite" | Out-Null }
    $currentEnv = Get-Content ".env" -Raw
    if ($currentEnv -notmatch "(?m)^APP_KEY=.+$") {
        php artisan key:generate --force
        if ($LASTEXITCODE -ne 0) { throw "Could not generate the local application key." }
    }
    php artisan config:clear
    php artisan migrate --force
    if ($LASTEXITCODE -ne 0) { throw "Database migrations failed." }
    $lanIps = @()
    if (Get-Command Get-NetIPConfiguration -ErrorAction SilentlyContinue) {
        $lanIps = Get-NetIPConfiguration | Where-Object { $_.IPv4DefaultGateway -ne $null } | ForEach-Object { $_.IPv4Address.IPAddress } | Where-Object { $_ -and $_ -notlike "169.254*" } | Select-Object -Unique
    }
    Write-Host ""
    Write-Host "NEXAPAY local API is starting on port 8000." -ForegroundColor Green
    Write-Host "On the Android phone, use the same Wi-Fi and set API base URL to one of these:" -ForegroundColor Cyan
    foreach ($ip in $lanIps) { Write-Host "  http://$ip:8000/api/v1/" -ForegroundColor Yellow }
    if ($lanIps.Count -eq 0) { Write-Host "Find this computer IPv4 address with ipconfig, then use http://<IPv4>:8000/api/v1/" -ForegroundColor Yellow }
    Write-Host "If Windows Firewall blocks access, allow TCP port 8000 on the Private network profile."
    Write-Host "This local SQLite setup is for synthetic development/testing only, not production or real customer data."
    Write-Host ""
    php artisan serve --host=0.0.0.0 --port=8000
} finally {
    Pop-Location
}
