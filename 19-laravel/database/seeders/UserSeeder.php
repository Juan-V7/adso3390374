<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use \App\Models\user;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    $user = new User;
    $user ->document =75123120;
    $user ->fullname = 'Cristiano Ronaldo';
    $user ->gender = 'male';
    $user ->birthdate = '1985-02-05';
    $user ->phone = '3005856323';
    $user ->email = 'Cr7elGoat@gmail.com';
    $user ->password = bcrypt('admin');
    $user ->role = 'administrator';
    $user ->save();


    #Array
    DB::table('users')->insert([
'document' =>75123121,
'fullname' => 'Georgina',
'gender' => 'Female',
'birthdate' => '1990-06-25',
'phone' => '3102858324',
'email' => 'Georgina@gmail.com',
'password' => bcrypt('12345'),
'created_at' =>now(),
'updated_at' =>now(),
    ]);
    }
}
