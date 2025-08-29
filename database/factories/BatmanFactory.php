<?php

namespace Database\Factories;


use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\SpecialWeapon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\batman>
 */
class BatmanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name'=>fake()->name(),
            'bio'=>fake()->realText(500),
            'skill'=>fake()->numberBetween(50,100),
            'special_weapon_id'=>SpecialWeapon::inRandomOrder()->first()->id,
        ];
    }
}
