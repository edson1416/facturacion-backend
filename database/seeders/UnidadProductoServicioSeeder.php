<?php

namespace Database\Seeders;

use App\Models\UnidadProductoServicio;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UnidadProductoServicioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        collect([
            [
                'nombre' => 'Servicio',
                'descripcion' => 'Se paga por servicio',
            ],
            [
                'nombre' => 'Mes',
                'descripcion' => 'Se paga por mes',
            ],
            [
                'nombre' => 'Proyecto',
                'descripcion' => 'Se paga por proyecto',
            ],
            [
                'nombre' => 'Unidad',
                'descripcion' => 'Se paga por unidad',
            ],
        ])->each(function ($item) {
            UnidadProductoServicio::create($item);
        });
    }
}
