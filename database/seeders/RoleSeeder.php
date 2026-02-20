<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::create([
            'name' => 'admin',
            'description' => 'Accès total à toutes les fonctionnalités'
        ]);

        Role::create([
            'name' => 'editor',
            'description' => 'Peut créer et modifier ses propres ressources'
        ]);

        Role::create([
            'name' => 'viewer',
            'description' => 'Accès en lecture seule'
        ]);
    }
}
