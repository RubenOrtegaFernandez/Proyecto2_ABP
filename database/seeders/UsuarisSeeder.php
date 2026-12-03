<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsuarisSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('usuaris')->insertOrIgnore([
            [
                'nom_usu' => "Cap d'estudis",
                'correu' => 'admin@guardian.test',
                'contrasenya' => Hash::make('admin1234'),
                'rol' => 'admin',
            ],
            [
                'nom_usu' => 'Conserge',
                'correu' => 'conserge@guardian.test',
                'contrasenya' => Hash::make('conserge1234'),
                'rol' => 'conserge',
            ],
        ]);
    }
}