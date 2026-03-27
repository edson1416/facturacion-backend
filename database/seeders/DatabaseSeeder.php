<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        try {
            DB::beginTransaction();
            $this->call([
                //USUARIOS Y ROLES
                RoleSeeder::class,
                UserSeeder::class,

                //DATOS DE CARGA
                UnidadProductoServicioSeeder::class,
                ProductosSeeder::class
            ]);
            DB::commit();
        }catch (\Throwable $th) {
            DB::rollBack();
            Log::error("Error al ejecutar migraciones en DatabaseSeeder: {$th->getMessage()}");
            throw $th;
        }

    }
}
