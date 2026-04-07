<?php

namespace Database\Factories;

use App\Models\Module;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Module>
 */
class ModuleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Module::class;

    public function definition(): array
    {
        return [
            'nomModule' => $this->faker->word,
            'duree' => $this->faker->numberBetween(10, 100)
        ];
    }
}
