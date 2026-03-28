<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

  
    public function run(): void
    {
     
   Role::insert([
        ['name'=>'Admin'],
        ['name'=>'Team Leader'],
        ['name'=>'Member']
    ]);

    User::create([
        'name'=>'Admin',
        'email'=>'admin@gmail.com',
        'password'=>Hash::make('123456'),
        'role_id'=>1
    ]);


        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
