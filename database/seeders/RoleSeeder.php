<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $role = Role::firstOrCreate(
            ['name' => 'Analista Mayor'],
            [
                'description' => 'Rol con todos los permisos',
                'is_active' => true,
            ]
        );

        // Asignar todos los permisos al rol
        $permissions = Permission::all();
        $role->permissions()->sync($permissions->pluck('id'));
    }
}
