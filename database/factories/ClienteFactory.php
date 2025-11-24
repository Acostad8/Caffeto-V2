<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ClienteFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nombre'    => $this->faker->firstName(),
            'apellido'  => $this->faker->lastName(),
            'email'     => $this->faker->unique()->safeEmail(),
            'telefono'  => $this->faker->optional()->phoneNumber(),
        ];
    }
}
