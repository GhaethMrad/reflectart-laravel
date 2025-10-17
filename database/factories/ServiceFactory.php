<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class ServiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => 'Graghic Designer',
            'description' => 'Mollit in eiusmod ut ad nostrud tempor. Incididunt minim id eu aute amet duis veniam. Adipisicing est nulla dolor qui elit ex. Excepteur in voluptate ea sint deserunt in incididunt. Minim incididunt ipsum laborum id laborum quis in nostrud esse.',
            'image_path' => '',
        ];
    }
}
