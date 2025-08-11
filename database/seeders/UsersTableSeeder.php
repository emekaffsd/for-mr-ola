<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UsersTableSeeder extends Seeder
{
    public function run(): void
    {
        //Creating Admin User
        User::create([
            'name' => 'Olaniwu Ajayi',
            'email' => 'admin@olaniwunajayi.com',
            'password' => Hash::make('Password1'), 
            'role' => 'admin', 
            'status' => 'active',
        ]);

        // Creating Normal Users
        User::create([
            'name' => 'User One',
            'email' => 'userone@olaniwunajayi.com',
            'password' => Hash::make('Password1'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        User::create([
            'name' => 'User two',
            'email' => 'usertwo@olaniwunajayi.com',
            'password' => Hash::make('Password1'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        User::create([
            'name' => 'User Three',
            'email' => 'userthree@olaniwunajayi.com',
            'password' => Hash::make('Password1'),
            'role' => 'user',
            'status' => 'active',
        ]);

        User::create([
            'name' => 'User Four',
            'email' => 'userfour@olaniwunajayi.com',
            'password' => Hash::make('Password1'),
            'role' => 'user',
            'status' => 'active',
        ]);

        User::create([
            'name' => 'User Five',
            'email' => 'userfive@olaniwunajayi.com',
            'password' => Hash::make('Password1'),
            'role' => 'user',
            'status' => 'active',
        ]);

        User::create([
            'name' => 'User Six',
            'email' => 'usersix@olaniwunajayi.com',
            'password' => Hash::make('Password1'),
            'role' => 'user',
            'status' => 'active',
        ]);

        User::create([
            'name' => 'User Seven',
            'email' => 'user7@olaniwunajayi.com',
            'password' => Hash::make('Password1'),
            'role' => 'user',
            'status' => 'active',
        ]);

        User::create([
            'name' => 'User Eight',
            'email' => 'user8@olaniwunajayi.com',
            'password' => Hash::make('Password1'),
            'role' => 'user',
            'status' => 'active',
        ]);

        User::create([
            'name' => 'User Nine',
            'email' => 'user9@olaniwunajayi.com',
            'password' => Hash::make('Password1'),
            'role' => 'user',
            'status' => 'active',
        ]);

        User::create([
            'name' => 'User Ten',
            'email' => 'user10@olaniwunajayi.com',
            'password' => Hash::make('Password1'),
            'role' => 'user',
            'status' => 'active',
        ]);

        User::create([
            'name' => 'User Eleven',
            'email' => 'user11@olaniwunajayi.com',
            'password' => Hash::make('Password1'),
            'role' => 'user',
            'status' => 'active',
        ]);


    }
}
