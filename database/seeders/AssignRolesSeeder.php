<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;


class AssignRolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run()
    {
       // Récupérer les utilisateurs existants par email
        $admin = User::where('email', 'john@example.com')->first();
        $supply1 = User::where('email', 'john@example1.com')->first();
        $supply2 = User::where('email', 'martial@example1.com')->first();

        // Assigner les rôles
        if ($admin) $admin->assignRole('role');       // admin complet
        if ($supply1) $supply1->assignRole('supply'); // lecture seule
        if ($supply2) $supply2->assignRole('supply'); // lecture seule
    }
}
