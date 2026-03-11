<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $users = [
            [
                'name' => 'Administrador Principal',
                'email' => 'admin@conciliacion.com',
                'password' => Hash::make('Admin123!'),
                'nick' => 'admin',
                'role_id' => 1, // Administrador
                'email_verified_at' => Carbon::now(),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Usuario Demo',
                'email' => 'usuario@conciliacion.com',
                'password' => Hash::make('Usuario123!'),
                'nick' => 'usuario_demo',
                'role_id' => 2, // juridico
                'email_verified_at' => Carbon::now(),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ];

        DB::table('users')->insert($users);
    }
}
