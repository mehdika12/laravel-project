<?php

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

class CustomerFactory extends Factory
{
    protected $model = Customer::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->company(),
            'email' => $this->faker->companyEmail(),
            'phone' => $this->faker->phoneNumber(),
            'country' => $this->faker->country(),
            'activities' => $this->faker->sentence(3),
            'rating' => $this->faker->numberBetween(1, 5),
            'orders_count' => $this->faker->numberBetween(0, 20),
            'revenue' => $this->faker->randomFloat(2, 0, 5000),
        ];
    }
}
