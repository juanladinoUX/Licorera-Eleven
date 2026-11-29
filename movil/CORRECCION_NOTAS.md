# Eleven Flutter — Corrección de navegación y formulario de notas

## Qué cambia
- `lib/screens/dashboard_page.dart`: conserva los widgets de cada pestaña entre los cambios de navegación.
- `lib/screens/observations_page.dart`: el formulario de notas tiene su propio estado y elimina los controladores de texto **solo cuando Flutter desmonta la hoja modal**; se carga el listado tras el primer frame.

No se toca Laravel, MySQL, las credenciales, ni la configuración de Android.

## Cómo aplicar a una instalación ya creada
1. Extrae el contenido del parche directamente en tu carpeta **ElevenAdminMovil existente**, la que contiene `GENERAR_ANDROID.ps1` y `app_android`.
2. Abre PowerShell en `ElevenAdminMovil` y ejecuta:
   ```powershell
   powershell -ExecutionPolicy Bypass -File .\APLICAR_CORRECCION_NOTAS.ps1
   ```
3. Con `flutter run` activo en otra terminal, pulsa `R` mayúscula para realizar un Hot Restart; si ya cerraste Flutter, desde `app_android` ejecuta:
   ```powershell
   flutter run -d emulator-5554 --dart-define=API_BASE_URL=http://10.0.2.2:8000/api/v1
   ```
4. Prueba Resumen → Notas → Nueva observación → Guardar → Editar → Eliminar.

**No necesitas ejecutar `flutter clean`, `flutter create` ni ninguna migración SQL.**

Si persiste el fallo, revisa la terminal de `flutter run` y copia **el primer mensaje de excepción**, el nombre del widget responsable y las primeras líneas de la traza. La aserción `_dependents.isEmpty` a menudo es secundaria a una excepción previa. Este parche aborda dos problemas plausibles del código, pero no se ha podido compilar en un emulador en este entorno.
