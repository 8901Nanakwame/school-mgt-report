<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'first_name' => 'Test User',
        //     'last_name' => 'Test User',
        //     'email' => 'test@example.com',
        //     'roles'=>'admin',
        //     'password' =>bcrypt("123")

        // ]);
        $this->call(RoleSeeder::class);
        $this->call(adminSeeder::class);

    }
}
