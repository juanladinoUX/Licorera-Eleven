# Genera los archivos Android con la version de Flutter instalada en Windows.
# No se necesitan copiar manualmente archivos Gradle de otra computadora.
$ErrorActionPreference = 'Stop'
$source = $PSScriptRoot
$dest = Join-Path $source 'app_android'

if (-not (Get-Command flutter -ErrorAction SilentlyContinue)) {
    throw 'Flutter no esta en PATH. Instala el SDK, reinicia PowerShell y ejecuta flutter doctor.'
}
if (-not (Test-Path (Join-Path $dest 'android'))) {
    Write-Host 'Creando el proyecto Android...' -ForegroundColor Cyan
    flutter create --platforms=android --project-name eleven_admin_movil $dest
    if ($LASTEXITCODE -ne 0) { throw 'flutter create fallo. Revisa flutter doctor.' }
}

New-Item -ItemType Directory -Path (Join-Path $dest 'lib') -Force | Out-Null
Copy-Item -Path (Join-Path $source 'lib\*') -Destination (Join-Path $dest 'lib') -Recurse -Force
Copy-Item -Path (Join-Path $source 'pubspec.yaml') -Destination (Join-Path $dest 'pubspec.yaml') -Force

# Solo en modo debug se permite HTTP para hablar con Laravel en la misma PC/red local.
# Para publicar una app real, usa HTTPS; la compilacion release no recibe este permiso.
$debug = Join-Path $dest 'android\app\src\debug'
New-Item -ItemType Directory -Force -Path $debug | Out-Null
$manifest = @'
<manifest xmlns:android="http://schemas.android.com/apk/res/android">
    <uses-permission android:name="android.permission.INTERNET" />
    <application android:usesCleartextTraffic="true" />
</manifest>
'@
Set-Content -Path (Join-Path $debug 'AndroidManifest.xml') -Value $manifest -Encoding UTF8
Push-Location $dest
try {
    flutter pub get
    if ($LASTEXITCODE -ne 0) { throw 'flutter pub get fallo. Revisa Internet y Android Studio.' }
    Write-Host 'Proyecto Flutter listo: app_android' -ForegroundColor Green
    Write-Host 'Emulador: flutter run --dart-define=API_BASE_URL=http://10.0.2.2:8000/api/v1'
} finally { Pop-Location }
