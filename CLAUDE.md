# JFRTrabajos web (Laravel) — instrucciones para Claude

Repositorio `jfrtrabajos-web`: sitio web, panel del administrador y API REST que usa la app Android.
Desarrolla: Ramón Higinio Márquez Sánchez, con Claude. Entrega: Tarea Integradora II, enero de 2027.

## Fuente de verdad
- `docs/especificacion.md` manda. Antes de programar una historia, lee su sección (RF, RN, modelo de datos, API).
- Si algo del código obliga a cambiar una decisión, primero se propone el cambio en la especificación y se espera el visto bueno de Ramón; luego se programa.
- Diseños: `docs/diseno/` (pantallas web y app, sistema de diseño v3 con `tokens.json`).

## Stack
- Laravel 13, PHP 8.3+, MariaDB, Blade + Tailwind (Vite), Laravel Sanctum (API), Socialite (Google), laravel-dompdf (PDF), spatie/laravel-backup (respaldos), Pest (pruebas), Laravel Pint (estilo).
- No agregues paquetes nuevos sin preguntar primero y explicar por qué.

## Comandos locales (Windows, Laravel Herd + MariaDB de XAMPP)
```
php artisan serve                 # http://127.0.0.1:8000
npm run dev                       # Tailwind/Vite
php artisan queue:work            # avisos en cola
php artisan schedule:work         # tareas programadas
php artisan migrate:fresh --seed  # base limpia con datos de prueba
./vendor/bin/pest                 # pruebas
./vendor/bin/pint                 # formato
```
Para que la app en el emulador alcance la API: `http://10.0.2.2:8000`. En celular real: `php artisan serve --host=0.0.0.0 --port=8000`.

## Estructura
```
app/
  Actions/            reglas de negocio con varios pasos (AceptarPostulacion, AprobarEmpleador…)
  Http/Controllers/   Web/, Admin/, Api/V1/   (controladores delgados)
  Http/Requests/      un Form Request por acción que escribe datos (web y API comparten)
  Http/Resources/     API Resources (JSON de la API)
  Models/             modelos en español, singular, con $table explícito
  Notifications/      avisos (database, mail, FCM) con ShouldQueue
  Policies/           permisos por modelo
resources/views/      publico/, trabajador/, empleador/, admin/, components/, pdf/
routes/web.php        rutas web (sección 10 de la especificación)
routes/api.php        prefijo api/v1 (sección 9)
docs/                 especificación, documentos de la guía, plan de pruebas
```

## Reglas de código
- Todo en español: modelos, tablas, campos, rutas, vistas, variables de dominio, comentarios. Excepciones: tablas propias de Laravel (`users`, `sessions`, `notifications`, `password_reset_tokens`, `personal_access_tokens`, `jobs`, `cache`) y nombres del framework.
- Cada modelo declara `protected $table` (Laravel pluraliza en inglés): `Vacante`→`vacantes`, `Postulacion`→`postulaciones`, `Resena`→`resenas`, `PerfilTrabajador`→`perfiles_trabajador`.
- Los valores de enums son exactamente los de la sección 8 (`en_revision`, `pendiente`, `dia`…). Úsalos con enums de PHP respaldados por string.
- Controladores: recibir, autorizar, llamar a una acción o al modelo, responder. Nada de reglas de negocio en el controlador ni en la vista.
- Validación siempre en Form Requests. Autorización siempre con Policies o middleware (`rol:…`, `estado.activo`). Nunca confiar en que un botón oculto basta.
- Consultas: Eloquent o parámetros enlazados; nunca concatenar SQL. Cargar relaciones con `with()` para evitar N+1. Listados paginados de 12.
- Borrado suave en `users`, `vacantes` y `postulaciones`. Catálogos se desactivan, no se borran.
- Fechas: zona `America/Mexico_City`; en vistas `d/m/Y`. Dinero: `$1,800.00`.
- Mensajes al usuario en español claro, sin culpar al usuario y diciendo qué hacer.

## Reglas de negocio que no se pueden romper (ver sección 4)
- RN-01 Empleador nuevo queda `en_revision` y no publica hasta ser aprobado.
- RN-07 Login: 5 intentos por minuto por correo + IP → 429.
- RN-13 Una postulación por trabajador por vacante (único en BD).
- RN-15 Transiciones válidas de postulación: pendiente→aceptada→finalizada, pendiente→rechazada, pendiente→retirada.
- RN-17 Al aceptar tantos como `puestos`, la vacante pasa a `cubierta` y las pendientes se rechazan con aviso (en una transacción).
- RN-18 El teléfono solo sale (web o API) si la postulación está aceptada o finalizada. Los Resources deben ocultarlo en cualquier otro caso.
- RN-22 Todo aviso va a la campanita; al celular solo si su preferencia está activa.
- RN-23 Nadie ve ni modifica datos de otro.

## API (sección 9)
- Prefijo `/api/v1`, JSON, Sanctum con token Bearer. Respuestas con API Resources (`data`, y `links`/`meta` al paginar).
- Códigos: 401, 403 (incluye empleador en revisión), 404, 409 (regla de negocio), 422 (validación), 429.
- Documentar cada ruta (Scribe) al crearla.

## Diseño
- Colores, letras, radios y sombras salen de `tokens.json` configurados en Tailwind. No escribas colores hex sueltos en las vistas.
- Componentes Blade para las piezas del sistema (botón, insignia de estado, campo, alerta, tarjeta de vacante…).
- Estados con color e ícono; botones de al menos 50 px de alto; sin scroll horizontal a 360, 768 y 1280 px; cada campo con etiqueta visible.

## Pruebas
- Cada historia agrega pruebas Pest de lo que cambió. Las 10 reglas de la sección 18 deben tener prueba.
- Antes de pedir revisión: `pest` y `pint` sin errores.

## Git y Jira
- Rama por historia con la clave de Jira: `JFR-14-postularse`. Commits en español y presente: `JFR-14: agrega postularse`.
- `main` protegida: todo entra por pull request.
- Cada persona hace commits solo con su propia cuenta; nunca a nombre de otro.
- Nunca subir `.env`, llaves, contraseñas, la llave de Firebase ni respaldos. `.env.example` sin secretos sí va.

## Cómo trabajamos Ramón y Claude
1. Ramón elige la historia de Jira. Claude lee la sección de la especificación y propone un plan corto (archivos, migraciones, rutas, pruebas) antes de escribir código.
2. Se programa en pasos pequeños que se puedan probar con `php artisan serve`.
3. Claude explica lo que hizo y por qué, para que Ramón pueda defenderlo frente al comité.
4. Al terminar: pruebas en verde, pull request, historia en "Hecha" en Jira y en los artefactos Scrum.
