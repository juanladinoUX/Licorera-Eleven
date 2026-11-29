# Eleven v21: API REST y componente móvil Flutter

**Origen:** ZIP `Eleven_v20_4_Ojito_Contrasenas(1).zip`, adjuntado por el usuario. La versión web mantiene su código y sus recursos existentes, incluidas imágenes y recetarios. La nueva integración administra únicamente observaciones internas del equipo: no añade operaciones de ventas o compras.

## Alcance nuevo

### API REST de administración (`/api/v1/`)

| Método | Ruta | Función |
|---|---|---|
| POST | `/auth/login` | Inicia sesión con una cuenta administradora activa; genera un token |
| GET | `/me` | Consulta de cuenta administradora |
| POST | `/auth/logout` | Revoca el token actual |
| GET | `/observaciones` | Lista observaciones internas |
| GET | `/observaciones/{id}` | Consulta una observación |
| POST | `/observaciones` | Crea una observación |
| PUT/PATCH | `/observaciones/{id}` | Edita una observación |
| DELETE | `/observaciones/{id}` | Elimina una observación |

**JSON de observación:** `id`, `titulo`, `descripcion`, `estado` (`pendiente`, `en_revision`, `resuelta`), `creado_por`, `created_at` y `updated_at`.

Se añaden dos tablas sin modificar las anteriores: `eleven_api_tokens` y `eleven_observaciones`.

### Seguridad

- Solo los usuarios de tipo **Admin** con cuenta activa pueden iniciar sesión en la aplicación móvil.
- Los tokens usan un valor aleatorio de 256 bits, almacenado en MySQL **únicamente como hash SHA-256**.
- Cada token caduca a las 12 horas; cerrar sesión lo revoca. Máximo 5 sesiones activas por administrador.
- Validación de datos, respuestas 401/403 y límite de solicitudes por minuto.
- Flutter guarda el token solo en RAM, por lo que al reiniciar la aplicación hay que iniciar sesión otra vez.
- La sesión del navegador no autentica solicitudes API: cada solicitud protegida requiere Bearer Token.

**Nota técnica:** se utiliza autenticación propia con token hasheado para mantener el proyecto instalable con las dependencias Composer que ya incluye tu ZIP. No se instaló Laravel Sanctum. Antes de un despliegue comercial sería conveniente utilizar Sanctum, HTTPS, auditoría de accesos y revisiones adicionales de seguridad.

## Instalación de API en Windows con XAMPP

1. **Haz una copia de seguridad** de la base de datos MySQL `proyecto` y del proyecto anterior.
2. Descomprime el ZIP de Laravel en una ruta corta como `C:\Eleven\LicoreraElevenLaravel`.
3. Copia **tu archivo `.env` anterior** a la raíz del proyecto. No viene incluido para proteger credenciales.
4. Confirma que el `.env` diga `DB_CONNECTION=mysql` y `DB_DATABASE=proyecto`, con el usuario/contraseña correctos.
5. En XAMPP enciende Apache y MySQL. En la terminal de VS Code dentro de `LicoreraElevenLaravel`, ejecuta:

```powershell
php artisan config:clear
php artisan migrate:status
php artisan migrate
php artisan route:list --path=api
php artisan serve --host=0.0.0.0 --port=8000
```

La migración nueva es `2026_11_28_000011_create_eleven_mobile_api_tables.php`. **No uses `migrate:fresh`**, que eliminaría tus tablas anteriores.

Si usas un PC nuevo y no existe `vendor/autoload.php`, instala Composer y ejecuta `composer install`. En esta entrega se incluye `vendor` para facilitar XAMPP.

### Errores comunes

- `Unknown database 'laravel'`: revisa `DB_DATABASE=proyecto` en `.env`, ejecuta `php artisan config:clear`.
- Error `bootstrap/cache directory must be present`: crea la carpeta: `New-Item -ItemType Directory -Force -Path bootstrap\cache,storage\framework\views,storage\framework\sessions,storage\logs`.
- `SQLSTATE ... Unknown table eleven_observaciones`: faltó ejecutar `php artisan migrate`.
- `401`: token incorrecto o vencido, credenciales inválidas o falta autorización de administrador.
- Error de red Flutter: comprueba el puerto 8000, la IP del servidor y el firewall.

## Comprobar con Postman

Importa `ELEVEN_API_POSTMAN_V21.json` desde la carpeta de Laravel.

1. En variables de colección configura `baseUrl` = `http://127.0.0.1:8000/api/v1`.
2. En la petición **Login administrador**, introduce el correo y contraseña de **tu cuenta Admin real**. No los guardes ni los compartas dentro de la colección.
3. Envía el login. El script guardará el token en la variable de colección `token`.
4. Ejecuta `GET /me` y `GET /observaciones`.
5. Ejecuta `POST /observaciones` con un ejemplo como:

```json
{"titulo":"Revisar interfaz móvil","descripcion":"Probar la navegación Android","estado":"pendiente"}
```

6. El script guarda el `id` en `observationId`. Después consulta `GET /observaciones/{id}`, edita con `PUT` y elimina con `DELETE`.
7. Ejecuta `POST /auth/logout`; la próxima solicitud protegida debe devolver **401**.

La API devuelve `201` al crear, `200` al consultar/editar, `204` al eliminar y `422` para validaciones incorrectas.

## Componente Flutter

El otro ZIP de entrega, `Eleven_v21_App_Flutter_Administrativa.zip`, contiene:

- **Inicio de sesión** para la cuenta administradora que ya existe en Laravel.
- **Resumen** de observaciones y cuenta del administrador.
- **Actividad** con filtros por estado.
- **Observaciones** con alta, consulta, edición y eliminación.

Las tres pantallas consumen la misma API REST, por lo que los cambios son visibles también desde Postman y se almacenan en la misma base MySQL.

En `README_MOVIL.md` se explica cómo instalar **Flutter SDK**, **Android Studio**, ejecutar `flutter doctor` y generar la carpeta Android con `GENERAR_ANDROID.ps1`. La app no incluye un APK compilado porque el SDK Flutter no está instalado aquí.

## Pruebas y límites de verificación

- **Comprobado aquí:** sintaxis de PHP, registro de rutas, estructura ZIP, diferencia mínima respecto a la versión fuente.
- **Pendiente en tu PC:** migración conectada a MySQL, login con cuenta Admin, importación Postman, `flutter pub get`, compilación en emulador/dispositivo y flujo completo CRUD.
- No se ejecutó PHPUnit aquí: faltan las extensiones PHP `dom`, `mbstring` y `xmlwriter`; tampoco está `pdo_mysql`.
- No se modificó el sistema de descuentos preexistente.

## En la sustentación del SENA

1. Inicia Laravel y muestra `php artisan route:list --path=api`.
2. Abre Postman: muestra una petición `GET` que responde JSON y autenticación con Bearer Token.
3. En Flutter, crea una observación interna; en Postman consulta el mismo registro.
4. Edita la observación con `PUT` y verifica la actualización.
5. Elimínala con `DELETE` y demuestra un `404` al consultarla de nuevo.
6. Cierra la sesión y muestra un `401` con una solicitud sin autorización.

Esto demuestra integración entre **Flutter ↔ Laravel/PHP ↔ MySQL** sin duplicar bases de datos.

## Enlaces oficiales

- Laravel 12: https://laravel.com/docs/12.x
- Flutter: https://docs.flutter.dev/install
- Configuración Android para Flutter: https://docs.flutter.dev/platform-integration/android/setup
- Android Studio: https://developer.android.com/studio
