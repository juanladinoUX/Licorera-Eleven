# Parche puntual Eleven Flutter: navegación y ciclo de vida del formulario de notas.
# Ejecutar desde la carpeta ElevenAdminMovil que ya contiene app_android.
$ErrorActionPreference = 'Stop'
$root = $PSScriptRoot
$source = Join-Path $root 'lib\screens'
$target = Join-Path $root 'app_android\lib\screens'
if (-not (Test-Path -LiteralPath $target)) {
    throw 'No se encontro app_android\lib\screens. Extrae este parche en la carpeta ElevenAdminMovil existente (no dentro de app_android ni en otra carpeta).'
}
foreach ($file in @('dashboard_page.dart', 'observations_page.dart')) {
    $origin = Join-Path $source $file
    if (-not (Test-Path -LiteralPath $origin)) { throw "Falta $origin" }
    Copy-Item -LiteralPath $origin -Destination (Join-Path $target $file) -Force
    Write-Host "Actualizado: $file" -ForegroundColor Green
}
Write-Host 'Parche aplicado. Con flutter run activo, pulsa R (mayuscula) para Hot Restart.' -ForegroundColor Cyan
Write-Host 'No hace falta ejecutar flutter clean ni regenerar el proyecto Android.' -ForegroundColor Cyan
