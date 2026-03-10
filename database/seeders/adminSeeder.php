<?php

namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use function Pest\Laravel\call;

class adminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
      $user= User::create([
'first_name' =>'samuel',
'last_name' =>'duku',
'email'=>'samuel@gmail.com',
'password'=> bcrypt("12345678"),






      ]

      )

        ;

$user->assignRole('admin');

    }}
