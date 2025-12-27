<?php

namespace Database\Factories;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class EmployeeFactory extends Factory
{
    protected $model = Employee::class;

    public function definition()
    {
        $first = $this->faker->firstName();
        $last = $this->faker->lastName();

        return [
            'first_name' => $first,
            'last_name' => $last,
            'email' => strtolower($first) . '.' . strtolower($last) . $this->faker->unique()->numberBetween(1,999) . '@example.com',
            'phone' => $this->faker->phoneNumber(),
            'department' => $this->faker->randomElement(['Engineering', 'Sales', 'HR', 'Marketing', 'Finance', 'Support']),
            'position' => $this->faker->jobTitle(),
            'salary' => $this->faker->randomFloat(2, 25000, 150000),
            'hired_at' => $this->faker->dateTimeBetween('-5 years', 'now')->format('Y-m-d'),
        ];
    }
}
