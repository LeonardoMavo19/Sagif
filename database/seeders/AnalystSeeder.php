<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Analyst;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class AnalystSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $analyst = Analyst::firstOrCreate(
            ['indicador' => 'SanchezVJG'],
            [
                'clave' => Hash::make('12345678'),
                'nombre' => 'Vladimir Sanchez',
                'email' => 'vladi123@gmail.com',
                'gerencia' => 'AIT',
            ]
        );

        $role = Role::where('name', 'Analista Mayor')->first();
        if ($role) {
            $analyst->roles()->sync([$role->id]);
        }
    }
}
