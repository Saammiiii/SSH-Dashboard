<?php

namespace Database\Seeders\Ecw\Dashboard;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    
    public function run(): void
    {


        User::create([
            'name' => 'admin',
            'email' => 'admin',
            'password' => Hash::make('foobar'),
        ]);
    }
}
