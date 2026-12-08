<?php

/*
| Configuración propia de JFRTrabajos. Los valores secretos van en .env, nunca en el código.
*/
return [
    // Administrador inicial (sección 8.3 de la especificación).
    'admin_email' => env('ADMIN_EMAIL'),
    'admin_password' => env('ADMIN_PASSWORD'),

    // Datos de demostración: siempre en local; en el hosting solo si SEMBRAR_DEMO=true.
    'sembrar_demo' => env('SEMBRAR_DEMO', false),
    'demo_password' => env('DEMO_PASSWORD'),

    // Muestra un aviso de "sitio de demostración" en todas las páginas.
    'aviso_demo' => env('AVISO_DEMO', true),
];
