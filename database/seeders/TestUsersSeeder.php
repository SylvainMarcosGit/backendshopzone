<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TestUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer un administrateur de test
        User::firstOrCreate(
            ['email' => 'admin@shopzone.bj'],
            [
                'name' => 'Administrateur ShopZone',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // Créer un commerçant de test
        User::firstOrCreate(
            ['email' => 'merchant@shopzone.bj'],
            [
                'name' => 'Marchand Cotonou',
                'password' => Hash::make('password'),
                'role' => 'merchant',
                'email_verified_at' => now(),
            ]
        );

        // Créer un client de test
        User::firstOrCreate(
            ['email' => 'client@shopzone.bj'],
            [
                'name' => 'Client Test Bénin',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'email_verified_at' => now(),
            ]
        );

        // Créer quelques utilisateurs béninois réalistes
        $beninUsers = [
            [
                'name' => 'Kossivi Mensah',
                'email' => 'kossivi.mensah@gmail.com',
                'role' => 'customer'
            ],
            [
                'name' => 'Fatoumata Diallo',
                'email' => 'fatoumata.diallo@yahoo.fr',
                'role' => 'merchant'
            ],
            [
                'name' => 'Adjévi Koudjo',
                'email' => 'adjevi.koudjo@benin.local',
                'role' => 'customer'
            ],
            [
                'name' => 'Espoir Agbodjan',
                'email' => 'espoir.agbodjan@outlook.com',
                'role' => 'merchant'
            ]
        ];

        foreach ($beninUsers as $userData) {
            User::firstOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'password' => Hash::make('password123'),
                    'role' => $userData['role'],
                    'email_verified_at' => now(),
                ]
            );
        }

        $this->command->info('Utilisateurs de test créés avec succès !');
        $this->command->info('Comptes disponibles :');
        $this->command->info('- admin@shopzone.bj / password (Admin)');
        $this->command->info('- merchant@shopzone.bj / password (Commerçant)');
        $this->command->info('- client@shopzone.bj / password (Client)');
        $this->command->info('- Et 4 autres utilisateurs béninois / password123');
    }
}
