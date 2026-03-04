<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $permissions = [
            ['name' => 'view_cartelera', 'description' => 'Ver Cartelera'],
            ['name' => 'view_biblioteca', 'description' => 'Ver Biblioteca'],
            ['name' => 'create_assets', 'description' => 'Crear Activos'],
            ['name' => 'edit_assets', 'description' => 'Editar Activos'],
            ['name' => 'delete_assets', 'description' => 'Eliminar Activos'],
            ['name' => 'view_reports', 'description' => 'Ver Reportes'],
            ['name' => 'manage_users', 'description' => 'Gestionar Usuarios'],
            ['name' => 'manage_roles', 'description' => 'Gestionar Roles'],
            ['name' => 'view_asset_files', 'description' => 'Ver Archivos de Activos'],
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission['name']],
                ['description' => $permission['description']]
            );
        }
    }
}
