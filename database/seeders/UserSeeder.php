<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\Conference;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // get roles
        $clientRole = Role::where('name', 'client')->first();
        $employeeRole = Role::where('name', 'employee')->first();
        $adminRole = Role::where('name', 'admin')->first();

        // create admin user
        $admin = User::create([
            'first_name' => 'Admin',
            'last_name' => 'Adminauskas',
            'name' => 'Admin Adminauskas',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);
        $admin->roles()->attach($adminRole);

        // create employee user
        $employee = User::create([
            'first_name' => 'Darbuotojas',
            'last_name' => 'Darbuotojauskas',
            'name' => 'Darbuotojas Darbuotojauskas',
            'email' => 'employee@example.com',
            'password' => Hash::make('password'),
        ]);
        $employee->roles()->attach($employeeRole);

        // create some client users
        $client1 = User::create([
            'first_name' => 'Vardenis',
            'last_name' => 'Pavardenis',
            'name' => 'Vardenis Pavardenis',
            'email' => 'client@example.com',
            'password' => Hash::make('password'),
        ]);
        $client1->roles()->attach($clientRole);

        $client2 = User::create([
            'first_name' => 'Jonas',
            'last_name' => 'Jonaitis',
            'name' => 'Jonas Jonaitis',
            'email' => 'jonas@example.com',
            'password' => Hash::make('password'),
        ]);
        $client2->roles()->attach($clientRole);

        $client3 = User::create([
            'first_name' => 'Petras',
            'last_name' => 'Petraitis',
            'name' => 'Petras Petraitis',
            'email' => 'petras@example.com',
            'password' => Hash::make('password'),
        ]);
        $client3->roles()->attach($clientRole);


        $conferences = Conference::all();

        if ($conferences->count() >= 2) {

            $client1->conferences()->attach($conferences[0]->id);
            $client1->conferences()->attach($conferences[1]->id);


            $client2->conferences()->attach($conferences[0]->id);


            $client3->conferences()->attach($conferences[1]->id);
        }
    }
}
