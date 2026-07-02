<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Task;


class CommentFactory extends Factory
{


public function definition(): array
{

return [


'task_id'=>Task::factory(),


'user_id'=>User::factory(),


'cuerpo'=>fake()->sentence()


];


}


}