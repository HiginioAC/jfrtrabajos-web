<?php

namespace Database\Seeders;

use App\Enums\EstadoUsuario;
use App\Enums\EstadoVacante;
use App\Enums\Rol;
use App\Models\Categoria;
use App\Models\User;
use App\Models\Vacante;
use App\Models\Zona;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Datos de demostración. Los negocios y personas son ficticios.
 * Correos con dominio .test (reservado, no recibe correo real).
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $password = config('jfr.demo_password') ?: Str::password(12);
        $categoria = Categoria::pluck('id', 'nombre');
        $zona = Zona::pluck('id', 'nombre');

        $empleadores = [
            'ferreteria' => ['Lucía', 'Gómez', 'Pérez', 'negocio', 'Ferretería El Cedro', 'Centro'],
            'cocina' => ['Martha', 'Hernández', 'Ruiz', 'negocio', 'Cocina Económica Doña Martha', 'Barrio Guadalupe'],
            'hotel' => ['Jorge', 'López', 'Santiz', 'negocio', 'Hotel Posada Jataté', 'Centro'],
            'particular1' => ['Alberto', 'Díaz', 'Moreno', 'particular', null, 'Barrio Lindavista'],
            'particular2' => ['Rosa', 'Méndez', 'Cruz', 'particular', null, 'Barrio Nuevo'],
        ];

        $usuarios = [];
        foreach ($empleadores as $clave => [$nombre, $paterno, $materno, $tipo, $negocio, $zonaNombre]) {
            $usuario = User::updateOrCreate(['email' => "{$clave}@demo.jfrtrabajos.test"], [
                'nombre' => $nombre,
                'apellido_paterno' => $paterno,
                'apellido_materno' => $materno,
                'password' => $password,
                'rol' => Rol::Empleador,
                'estado' => EstadoUsuario::Activo,
            ]);
            $usuario->perfilEmpleador()->updateOrCreate([], [
                'tipo' => $tipo, 'nombre_negocio' => $negocio, 'zona_id' => $zona[$zonaNombre],
            ]);
            $usuarios[$clave] = $usuario;
        }

        // [empleador, categoría, zona, título, descripción, requisitos, pago, tipo_pago, puestos, días vigente]
        $vacantes = [
            ['ferreteria', 'Albañilería', 'Centro', 'Albañil para barda de bodega', 'Levantar barda de block de 20 metros lineales en la bodega de la ferretería. Material lo pone el negocio.', 'Experiencia en block y castillos.', 450, 'dia', 2, 15],
            ['ferreteria', 'Herrería', 'Centro', 'Soldador para portón corredizo', 'Fabricar e instalar un portón corredizo de 4 metros para la entrada de la bodega.', 'Traer su propia máquina de soldar.', 3500, 'trabajo', 1, 20],
            ['ferreteria', 'Mandados', 'Centro', 'Repartidor de pedidos en motocicleta', 'Entregar pedidos de la ferretería dentro de la ciudad por las mañanas.', 'Licencia vigente y moto propia.', 300, 'dia', 1, 30],
            ['cocina', 'Cocina', 'Barrio Guadalupe', 'Ayudante de cocina de lunes a sábado', 'Apoyo en preparación de comida corrida, lavado de trastes y atención en mostrador.', null, 250, 'dia', 2, 30],
            ['cocina', 'Limpieza', 'Barrio Guadalupe', 'Limpieza del local al cierre', 'Limpieza general de cocina y comedor al cerrar, de 5 a 7 de la tarde.', null, 60, 'hora', 1, 25],
            ['cocina', 'Mandados', 'Barrio Guadalupe', 'Compras de mercado por las mañanas', 'Hacer las compras del día en el mercado municipal y traerlas al local antes de las 9.', 'Saber hacer cuentas.', 150, 'dia', 1, 20],
            ['hotel', 'Limpieza', 'Centro', 'Camarista para hotel', 'Limpieza de habitaciones y cambio de blancos en turno matutino.', 'Puntualidad.', 1800, 'semana', 2, 30],
            ['hotel', 'Pintura', 'Centro', 'Pintor para fachada del hotel', 'Pintar la fachada de dos pisos. El hotel pone la pintura y los andamios.', 'Experiencia en trabajos en altura.', 6000, 'trabajo', 2, 20],
            ['hotel', 'Jardinería', 'Centro', 'Jardinero para áreas verdes', 'Poda y mantenimiento del jardín del hotel dos veces por semana.', null, 350, 'dia', 1, 30],
            ['hotel', 'Electricidad', 'Centro', 'Electricista para revisión de instalaciones', 'Revisar y cambiar contactos y lámparas en 12 habitaciones.', 'Herramienta propia.', 4500, 'trabajo', 1, 15],
            ['particular1', 'Plomería', 'Barrio Lindavista', 'Plomero para cambiar tinaco', 'Cambiar tinaco de 1,100 litros y conectar la bajada al baño.', null, 1200, 'trabajo', 1, 10],
            ['particular1', 'Carpintería', 'Barrio Lindavista', 'Carpintero para closet de madera', 'Hacer un closet de pino de 2 metros con puertas corredizas.', 'Mostrar fotos de trabajos anteriores.', 5500, 'trabajo', 1, 25],
            ['particular1', 'Cuidado de personas', 'Barrio Lindavista', 'Cuidadora de adulta mayor por las tardes', 'Acompañar a una señora de 80 años de 3 a 8 de la tarde, darle su comida y sus medicinas.', 'Paciencia y referencias.', 1500, 'semana', 1, 30],
            ['particular2', 'Costura', 'Barrio Nuevo', 'Costurera para arreglos de uniformes', 'Ajustar 15 uniformes escolares (bastillas y cinturas).', null, 900, 'trabajo', 1, 12],
            ['particular2', 'Albañilería', 'Barrio Nuevo', 'Ayudante de albañil para colado', 'Apoyo en el colado de una losa de 30 metros cuadrados un sábado.', null, 400, 'dia', 3, 8],
            ['particular2', 'Jardinería', 'Barrio Nuevo', 'Chapeo de terreno', 'Limpiar y chapear un terreno de 300 metros cuadrados.', 'Traer machete.', 800, 'trabajo', 2, 15],
            ['particular2', 'Pintura', 'Barrio Nuevo México', 'Pintar dos cuartos de casa', 'Pintar paredes y techo de dos recámaras. La pintura la compro yo.', null, 2200, 'trabajo', 1, 18],
            ['cocina', 'Cocina', 'Barrio Lacantún', 'Cocinera para evento de 100 personas', 'Preparar comida para una fiesta familiar el próximo sábado.', 'Experiencia en eventos grandes.', 1500, 'trabajo', 2, 10],
        ];

        foreach ($vacantes as $i => [$clave, $cat, $zon, $titulo, $descripcion, $requisitos, $pago, $tipoPago, $puestos, $dias]) {
            $vacante = Vacante::withTrashed()->firstOrNew(['empleador_id' => $usuarios[$clave]->id, 'titulo' => $titulo]);
            $vacante->fill([
                'categoria_id' => $categoria[$cat],
                'zona_id' => $zona[$zon],
                'descripcion' => $descripcion,
                'requisitos' => $requisitos,
                'pago' => $pago,
                'tipo_pago' => $tipoPago,
                'puestos' => $puestos,
                'vigente_hasta' => today()->addDays($dias),
                'estado' => EstadoVacante::Abierta,
            ]);
            $vacante->empleador_id = $usuarios[$clave]->id;
            $vacante->created_at = now()->subHours(count($vacantes) - $i);
            $vacante->deleted_at = null;
            $vacante->save();
        }

        if (! config('jfr.demo_password')) {
            $this->command?->info("Contraseña de los empleadores de demostración: {$password}");
        }
    }
}
