<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::create([
            'name' => 'administrador',
            'email'=>'admin@facturacion.com',
            'password'=> bcrypt('admin123')
        ]);

        $admin->assignRole('admin');

        $empleado = User::create([
            'name' => 'empleado',
            'email' => 'usuario@facturacion.com',
            'password'=> bcrypt('usuario123')
        ]);
        $empleado->assignRole('empleado');
    }
}
