<?php

namespace Database\Factories;

use App\Models\User\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User\User>
 */
class UserFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<\Illuminate\Database\Eloquent\Model>
     */
    protected $model = User::class;

    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
        'email' => $this->faker->unique()->safeEmail(),
        'email_verified_at' => now(),
        'password' => static::$password ??= Hash::make('password'),
        'remember_token' => Str::random(10),
        'type' => $this->faker->numberBetween(1, 3),
        'name' => $this->faker->firstName(),
        'phone' => $this->faker->unique()->phoneNumber(),
        'city_id' => $this->faker->optional()->numberBetween(1, 100),
        'lat' => $this->faker->optional()->randomFloat(2, -90, 90),
        'long' => $this->faker->optional()->randomFloat(2, -180, 180),
        'location' => $this->faker->optional()->address(),
        'otp' => $this->faker->numerify('######'),
        'otp_expire_at' => $this->faker->optional()->dateTimeBetween('now', '+1 hour'),
        'lang' => $this->faker->optional()->numberBetween(1, 3),
        'is_active' => $this->faker->numberBetween(0, 1),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
