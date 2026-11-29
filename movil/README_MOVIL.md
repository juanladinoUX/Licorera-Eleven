# Eleven | Panel móvil administrativo

Componente Flutter conectado a **Laravel 12 mediante HTTP JSON**. Está orientado a tareas internas: consultar el resumen y estado de observaciones, y crear, editar y eliminar observaciones. No permite crear pedidos, aplicar descuentos ni realizar pagos.

## Instalación en Windows

1. Instala **Flutter SDK** y agrega su carpeta `bin` al PATH. Confirma `flutter --version`.
2. Instala **Android Studio** con Android SDK, Android Emulator y Android SDK Command-line Tools; crea un dispositivo virtual desde Device Manager.
3. Usa `flutter doctor` y después `flutter doctor --android-licenses`; acepta las licencias cuando corresponda.
4. Abre PowerShell **en esta carpeta**, ejecuta `powershell -ExecutionPolicy Bypass -File .\GENERAR_ANDROID.ps1`. El script genera `app_android` (estructura Android), copia `lib` y `pubspec.yaml`, añade permiso HTTP **solo para compilaciones de debug**, y ejecuta `flutter pub get`.
5. En otra terminal, en `LicoreraElevenLaravel`, inicia MySQL de XAMPP y ejecuta `php artisan serve --host=0.0.0.0 --port=8000`.
6. En Android Studio abre el emulador. En PowerShell entra a `app_android`, ejecuta `flutter devices` y `flutter run --dart-define=API_BASE_URL=http://10.0.2.2:8000/api/v1`.
7. Inicia sesión con una cuenta **Admin** activa de Eleven (mismas credenciales que la web).

### Si usas un teléfono Android físico

- El teléfono y el PC deben estar en la misma red Wi-Fi.
- Obtén la IP del PC desde PowerShell: `ipconfig` (por ejemplo `192.168.1.20`).
- Ejecuta Laravel con `--host=0.0.0.0` y permite puerto 8000 solamente en la red **privada** en el firewall de Windows.
- Ejecuta Flutter con `flutter run --dart-define=API_BASE_URL=http://192.168.1.20:8000/api/v1`, reemplazando la IP.
- No uses `localhost` ni `127.0.0.1` desde el celular: esas direcciones apuntan al teléfono, no al PC.
- Esta conexión HTTP es **solo para pruebas en red local**. Antes de exponerla a Internet debes configurar HTTPS.

### Si aparecen errores

- `flutter no se reconoce`: agrega Flutter al PATH y reinicia VS Code/PowerShell.
- `No connected devices`: abre el emulador en Android Studio o habilita depuración USB.
- `Error de conexión`: comprueba XAMPP MySQL, Laravel en el puerto 8000, el firewall, la URL de la API y las migraciones.
- `401`: contraseña incorrecta, token vencido o cuenta sin permisos de administrador.
- `500`: revisa `storage/logs/laravel.log` y que la migración `000011` esté aplicada.

## Arquitectura

Flutter (`http`) -> `api/v1/*` Laravel -> MySQL `proyecto`.

El token permanece solo en RAM; al cerrar la aplicación debes iniciar sesión otra vez. El servidor guarda **únicamente el hash SHA-256** del token, lo invalida al cerrar sesión y lo hace vencer a las 12 horas. No hay contraseñas embebidas.

## Nota de alcance

Este paquete incluye el código Flutter y el generador de archivos Android. El SDK no está instalado en el entorno de creación, así que no se ha compilado un APK ni ejecutado en un emulador real. Es necesario ejecutar el script y comprobar la conexión en tu PC.
