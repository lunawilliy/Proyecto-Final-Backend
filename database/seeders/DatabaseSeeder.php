<?php

namespace Database\Seeders;


use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Project;


class DatabaseSeeder extends Seeder
{


public function run(): void
{


$this->call([
    RolePermissionSeeder::class
]);



$user = User::firstOrCreate([

    'email'=>'admin@gestorpro.com'

], [

    'name'=>'Administrador',

    'password'=>bcrypt('12345678')

]);



$user->assignRole('admin');



Project::factory(5)->create();



}



}