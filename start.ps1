param([int]$Port = 8093, [string]$PhpBinary = '')
$ErrorActionPreference = 'Stop'
if (-not $PhpBinary) {
    $laragonPhp = 'C:\laragon\bin\php\php-8.3.0-nts-Win32-vs16-x64\php.exe'
    $PhpBinary = if (Test-Path -LiteralPath $laragonPhp) { $laragonPhp } else { (Get-Command php).Source }
}
$version = & $PhpBinary -r 'echo PHP_VERSION;'
if ([version]$version -lt [version]'8.3.0') { throw 'Laravel 13 requiere PHP 8.3 o superior. Usa -PhpBinary con la ruta correcta.' }
$phpOptions = @()
$modules = & $PhpBinary -m
if ($modules -notcontains 'pdo_sqlite') { $phpOptions += @('-d', 'extension=pdo_sqlite') }
Push-Location -LiteralPath $PSScriptRoot
try {
    if (-not (Test-Path -LiteralPath '.env')) { Copy-Item -LiteralPath '.env.example' -Destination '.env'; & $PhpBinary @phpOptions artisan key:generate }
    if (-not (Test-Path -LiteralPath 'database/database.sqlite')) { New-Item -ItemType File -Path 'database/database.sqlite' | Out-Null }
    & $PhpBinary @phpOptions artisan migrate --force
    if ($LASTEXITCODE -ne 0) { throw 'No se pudo preparar la base de datos.' }
    Set-Location -LiteralPath (Join-Path $PSScriptRoot 'public')
    Write-Host "Parada: http://127.0.0.1:$Port (Ctrl+C para detener)"
    & $PhpBinary @phpOptions -S "127.0.0.1:$Port" '../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php'
} finally { Pop-Location }
