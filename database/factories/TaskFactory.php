<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
{
    public function definition(): array
    {
        $user = User::factory();
        $dueDate = fake()->optional()->dateTimeBetween('-5 days', '+10 days');

        return [
            'user_id' => $user,
            'category_id' => Category::factory()->for($user),
            'title' => fake()->sentence(4),
            'description' => fake()->optional()->paragraph(),
            'priority' => fake()->randomElement(['low', 'medium', 'high']),
            'status' => fake()->randomElement(['pending', 'completed']),
            'due_date' => $dueDate ? $dueDate->format('Y-m-d') : null,
            'sort_order' => fake()->numberBetween(1, 20),
        ];
    }
}
