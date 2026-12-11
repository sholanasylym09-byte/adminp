<?php

namespace Database\factories;

use App\Models\User;
use App\Role;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        return ['name' => fake('ru_RU')->name(), 'phone' => fake()->unique()->numerify('7701#######'), 'email' => fake()->unique()->safeEmail(), 'role' => Role::User, 'password' => Hash::make('Geek#2026', ['rounds' => 4])];
    }
}
