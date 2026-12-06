param([int]$Port = 8093, [string]$PhpBinary = '')
$ErrorActionPreference = 'Stop'
if (-not $PhpBinary) {
    $laragonPhp = Get-ChildItem -LiteralPath 'C:\laragon\bin\php' -Directory -Filter 'php-8.5*' -ErrorAction SilentlyContinue |
        Where-Object { Test-Path -LiteralPath (Join-Path $_.FullName 'php.exe') } |
        Sort-Object Name -Descending |
        Select-Object -First 1
    $PhpBinary = if ($laragonPhp) { Join-Path $laragonPhp.FullName 'php.exe' } else { (Get-Command php -ErrorAction Stop).Source }
}
$version = & $PhpBinary -r 'echo PHP_VERSION;'
if ([version]$version -lt [version]'8.5.0') { throw 'Este proyecto requiere PHP 8.5 o superior. Usa -PhpBinary con la ruta correcta.' }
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
