<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Destination>
 */
class DestinationFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);
        return [
            'category_id'   => Category::factory(),
            'name'          => ucwords($name),
            'slug'          => Str::slug($name) . '-' . fake()->unique()->numerify('###'),
            'description'   => fake()->paragraph(3),
            'address'       => fake()->address(),
            'image'         => null,
            'opening_hours' => '08:00 - 17:00',
            'status'        => 'active',
        ];
    }
}
