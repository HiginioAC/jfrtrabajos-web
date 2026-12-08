<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Zona;
use Illuminate\Database\Seeder;

class CatalogosSeeder extends Seeder
{
    public function run(): void
    {
        // Categorías iniciales (sección 8.3); íconos de Material Symbols.
        $categorias = [
            ['Albañilería', 'construction', 'Obra negra, colados, bardas y aplanados.'],
            ['Plomería', 'plumbing', 'Instalación y reparación de tuberías, tinacos y baños.'],
            ['Electricidad', 'electrical_services', 'Instalaciones eléctricas y reparaciones.'],
            ['Carpintería', 'carpenter', 'Muebles, puertas y trabajos en madera.'],
            ['Herrería', 'hardware', 'Portones, protecciones y soldadura.'],
            ['Pintura', 'format_paint', 'Pintura de casas, locales y fachadas.'],
            ['Limpieza', 'cleaning_services', 'Limpieza de casas, oficinas y locales.'],
            ['Cocina', 'skillet', 'Ayudantes de cocina y cocineras para eventos.'],
            ['Jardinería', 'yard', 'Poda, chapeo y mantenimiento de jardines.'],
            ['Costura', 'checkroom', 'Arreglos, confección y bordado.'],
            ['Mandados', 'directions_run', 'Compras, entregas y trámites.'],
            ['Cuidado de personas', 'elderly', 'Cuidado de adultos mayores y niños.'],
        ];

        foreach ($categorias as [$nombre, $icono, $descripcion]) {
            Categoria::updateOrCreate(['nombre' => $nombre], ['icono' => $icono, 'descripcion' => $descripcion, 'activa' => true]);
        }

        // Zonas: lista provisional para pruebas (pendiente la lista real de colonias, barrios y comunidades de Ocosingo).
        $zonas = ['Centro', 'Barrio Guadalupe', 'Barrio Lindavista', 'Barrio Nuevo', 'Barrio Nuevo México', 'Barrio Lacantún'];

        foreach ($zonas as $nombre) {
            Zona::updateOrCreate(['nombre' => $nombre], ['activa' => true]);
        }
    }
}
