<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'nombre' => 'administrador',
                'descripcion' => 'Acceso total a configuración, usuarios, inventario y reportes.',
            ],
            [
                'nombre' => 'cajero',
                'descripcion' => 'Gestión de caja, cobros y facturación de pedidos.',
            ],
            [
                'nombre' => 'mesero',
                'descripcion' => 'Toma y seguimiento de pedidos en mesas y barra.',
            ],
        ];

        foreach ($roles as $rol) {
            Role::updateOrCreate(
                ['nombre' => $rol['nombre']],
                ['descripcion' => $rol['descripcion']]
            );
        }
    }
}
