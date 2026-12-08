# JFRTrabajos web

Plataforma de trabajos informales para Ocosingo, Chiapas: sitio web, panel del administrador y API REST para la app Android.
Tarea Integradora II · Universidad Tecnológica de la Selva.

- Especificación: `docs/especificacion.md` (manda sobre cualquier otro documento).
- Diseños: `docs/diseno/`.
- Instrucciones para trabajar con Claude: `CLAUDE.md`.

## Arrancar en local (Windows)

1. Encender MySQL en XAMPP.
2. Copiar `.env.example` a `.env` y correr `php artisan key:generate` (solo la primera vez).
3. `composer install` y `npm install` (solo la primera vez).
4. `php artisan migrate --seed`
5. `composer run dev` y abrir http://127.0.0.1:8000
