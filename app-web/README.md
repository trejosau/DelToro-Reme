# FitPilot web

Aplicación local de bienestar para personas adultas. Usa Laravel, React y SQLite en un solo proyecto. La [especificación funcional](../docs/02-analisis-y-requerimientos.md) describe los recorridos de la aplicación.

## Inicio rápido en Windows

Desde `app-web`, con PHP 8.4.1 o posterior, la extensión `pdo_sqlite`, Composer y Node.js 22 o posterior:

```powershell
composer install
if (!(Test-Path .env)) { Copy-Item .env.example .env; php artisan key:generate }
if (!(Test-Path database/database.sqlite)) { New-Item database/database.sqlite -ItemType File }
php artisan migrate
php artisan db:seed --class=DemoSeeder
npm ci
npm run build
php artisan serve
```

Abre [FitPilot en el navegador](http://127.0.0.1:8000). La cuenta de demostración usa `demo@fitpilot.test` y `FitPilot2026!`. La carga de la cuenta demo está limitada al entorno local.

## Correo y entrenador

- En local se simula el correo con `MAIL_MAILER=log`. Los enlaces de verificación y recuperación aparecen en `storage/logs/laravel.log`. Abre el enlace de verificación en el navegador donde te registraste. Para enviar correo real, configura SMTP y `APP_URL`.
- Configura `OPENAI_API_KEY` y, si hace falta, `OPENAI_MODEL` en el `.env` local. Activa el permiso del entrenador desde Privacidad. GPT interpreta la consulta y Laravel devuelve una respuesta acotada o genera una vista previa a partir de los días que marcaste. Si el proveedor falla, puedes seguir usando Plan.
- La exportación se descarga directamente tras confirmar la contraseña. La eliminación se ejecuta tras confirmar la contraseña y marcar la casilla.

## Verificación

```powershell
npm run build
npm test
php artisan test
```
