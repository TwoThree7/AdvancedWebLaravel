<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PlayerSeeder extends Seeder
{
    // {
    //     $table->id();
    //             $table->string('username');
    //             $table->string('email');
    //             $table->string('password');
    //             $table->string('avatar');
    //             $table->timestamps();
    public function run(): void
    {
        DB::table('players')->insert([
            ['username' => "qwerty1", 'email' => 'qwerty1@qwerty.com', 'password' => Hash::make('qwerty1'), 'avatar' => 1],
            ['username' => "qwerty2", 'email' => 'qwerty2@qwerty.com', 'password' => Hash::make('qwerty2'), 'avatar' => 2],
            ['username' => "qwerty3", 'email' => 'qwerty3@qwerty.com', 'password' => Hash::make('qwerty3'), 'avatar' => 3],
            ['username' => "qwerty4", 'email' => 'qwerty4@qwerty.com', 'password' => Hash::make('qwerty4'), 'avatar' => 4],
            ['username' => "qwerty5", 'email' => 'qwerty5@qwerty.com', 'password' => Hash::make('qwerty5'), 'avatar' => 5],
            ['username' => "qwerty6", 'email' => 'qwerty6@qwerty.com', 'password' => Hash::make('qwerty6'), 'avatar' => 6],
            ['username' => "qwerty7", 'email' => 'qwerty7@qwerty.com', 'password' => Hash::make('qwerty7'), 'avatar' => 7],
            ['username' => "qwerty8", 'email' => 'qwerty8@qwerty.com', 'password' => Hash::make('qwerty8'), 'avatar' => 8],
            ['username' => "qwerty9", 'email' => 'qwerty9@qwerty.com', 'password' => Hash::make('qwerty9'), 'avatar' => 9]
        ]);
    }
}
