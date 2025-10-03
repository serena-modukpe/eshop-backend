<?php

namespace Database\Seeders;

use App\Models\Profils;
use App\Models\ProfilsUtilisateurs;
use App\Models\Statuts;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        Statuts::firstOrCreate(
            [
                'libelle' => 'ACTIF'
            ], //Si le libelle n'existe pas il le crée et ajoute le reste des attributs
            [
                'description' => 'ACTIF'
            ]
        );
        Statuts::firstOrCreate(
            [
                'libelle' => 'INACTIF'
            ],
            [
                'description' => 'INACTIF',
            ]
        );

         //Ajout profils
        Profils::firstOrCreate(
            [
                'libelle' => 'SUPERADMIN'
            ],
            [
                'description' => 'SUPER ADMIN',
                'created_by' => 1
            ]
        );

        Profils::firstOrCreate(
            [
                'libelle' => 'ADMIN'
            ],
            [
                'description' => 'ADMIN',
                'created_by' => 1
            ]
        );

         //Ajout users_roles
        ProfilsUtilisateurs::firstOrCreate([
            'profil_id' => '2',
            'utilisateur_id' => '1',
        ]);


    }
}
