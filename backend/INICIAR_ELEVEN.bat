@echo off
setlocal
cd /d "%~dp0"
set "PHP=php"
where php >nul 2>nul
if errorlevel 1 (
  if exist "C:\xampp\php\php.exe" (
    set "PHP=C:\xampp\php\php.exe"
  ) else (
    echo ERROR: No se encontro PHP. Instala XAMPP o agregalo al PATH.
    pause
    exit /b 1
  )
)
if not exist ".env" (
  copy ".env.example" ".env" >nul
  "%PHP%" artisan key:generate
)
if not exist "vendor\autoload.php" (
  echo No estan las dependencias vendor. Ejecuta composer install.
  pause
  exit /b 1
)
echo.
echo Licorera Eleven Laravel 12 - http://127.0.0.1:8000
echo MySQL se configura en .env y se importa con phpMyAdmin.
echo.
"%PHP%" artisan serve --host=127.0.0.1 --port=8000
pause
