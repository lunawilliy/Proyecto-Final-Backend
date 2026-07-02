<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;


class ProjectFactory extends Factory
{

public function definition(): array
{

return [

'nombre' => fake()->sentence(3),

'descripcion' => fake()->paragraph(),

'estado' => fake()->randomElement([
    'activo',
    'finalizado',
    'pausado'
]),


'owner_id' => User::factory()

];


}

}