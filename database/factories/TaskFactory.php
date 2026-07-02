<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Project;
use App\Models\User;


class TaskFactory extends Factory
{


public function definition(): array
{

return [


'project_id'=>Project::factory(),


'assignee_id'=>User::factory(),


'titulo'=>fake()->sentence(),


'descripcion'=>fake()->paragraph(),


'estado'=>fake()->randomElement([
    'pendiente',
    'en progreso',
    'completada'
]),


'prioridad'=>fake()->randomElement([
    'baja',
    'media',
    'alta'
]),


'due_date'=>fake()->date()



];


}


}