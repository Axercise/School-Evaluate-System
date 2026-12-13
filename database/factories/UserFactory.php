<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        $citizenId = (string) fake()->unique()->numerify('1############');

        return [
            'prefix' => fake()->randomElement(User::prefixes()),
            'firstname' => fake()->firstName(),
            'lastname' => fake()->lastName(),
            'class' => '4/1',
            'no' => (string) fake()->numberBetween(1, 45),
            'first_pass_id' => (string) fake()->unique()->numerify('#####'),
            'citizen_id_masked' => User::maskCitizenId($citizenId),
            'password' => static::$password ??= Hash::make($citizenId),
            'role' => 'student',
            'remember_token' => Str::random(10),
        ];
    }

    public function admin(): static
    {
        return $this->state(fn () => [
            'role' => 'admin',
            'class' => null,
            'no' => null,
        ]);
    }

    public function teacher(): static
    {
        return $this->state(fn () => [
            'role' => 'teacher',
            'class' => null,
            'no' => null,
        ]);
    }

    public function student(string $class = '4/1', string $no = '1'): static
    {
        return $this->state(fn () => [
            'role' => 'student',
            'class' => $class,
            'no' => $no,
        ]);
    }
}
