<?php

namespace Database\Seeders;

use App\Models\AllowedEmail;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {

        $users = [
            [
                'name' => 'Supervisor',
                'email' => 'supervisor@manggarsegersari.com',
                'role' => User::ROLE_SUPERVISOR,
                'password' => ('supervisor123'),
            ],
            [
                'name' => 'Pengoven',
                'email' => 'pengoven@manggarsegersari.com',
                'role' => User::ROLE_PENGOVEN,
                'password' => ('pengoven123'),
            ],
        ];

        foreach ($users as $data) {
            AllowedEmail::firstOrCreate(
                ['email' => $data['email']],
                ['role' => $data['role']]
            );

            User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'role' => $data['role'],
                    'company_name' => 'Manggarsegersari',
                    'password' => $data['password']
                ]
            );
        }
    }
}
