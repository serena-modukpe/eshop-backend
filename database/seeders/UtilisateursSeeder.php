<?php

namespace Database\Seeders;

use App\Models\ProfilsUtilisateurs;
use App\Models\Utilisateurs;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UtilisateursSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    $checkUser = Utilisateurs::where("email", "sinzoganserena@gmail.com")->first();

    if (!$checkUser) {

        // Créer l'utilisateur
        $user = Utilisateurs::create([
            'nom' => 'SUPERADMIN',
            'prenoms' => 'SINZOGAN SERENA',
            'email' => 'sinzoganserena@gmail.com',
            'password' => Hash::make('Serena@2003'),
            'telephone' => '0151563334',
            'statut_id' => 1,
            'verify' => 1,
            'ville' => "Cotonou",
        ]);

        // Associer le profil directement dans profils_utilisateurs
        ProfilsUtilisateurs::create([
            'utilisateur_id' => $user->id,
            'profil_id' => 2 // 2 = SUPERADMIN, ou l’id correct dans ta table profils
        ]);
    }
}

}
