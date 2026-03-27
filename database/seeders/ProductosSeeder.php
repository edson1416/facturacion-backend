<?php

namespace Database\Seeders;

use App\Models\Productos;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        collect([
            [
                'nombre' => 'Desarrollo Landing Page',
                'descripcion' => 'Diseño y desarrollo con WordPress',
                'precio' => 150.00,
                'unidad_id' => 1,
            ],
            [
                'nombre' => 'Mantenimiento Web',
                'descripcion' => 'Soporte técnico por 2 meses',
                'precio' => 50.00,
                'unidad_id' => 2,
            ],
            [
                'nombre' => 'Desarrollo Laravel Custom',
                'descripcion' => 'Sistema a medida con backend Laravel',
                'precio' => 450.00,
                'unidad_id' => 3,
            ],
            [
                'nombre' => 'Configuración Hosting/Dominio',
                'descripcion' => 'Setup inicial de servidor',
                'precio' => 25.00,
                'unidad_id' => 4,
            ],
        ])->each(function ($productos) {
            Productos::create($productos);
        });
    }
}
