<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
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
        $gender = fake()->randomElement(['male', 'female']);
        $firstName = $gender == 'male' ? fake()->firstNameMale() : fake()->firstNameFemale();
        $lastName = fake()->lastName();
        $email = strtolower($firstName . '.' . $lastName . rand(1, 99)) . '@gmail.com';

        $folder = $gender == 'male' ? 'men' : 'women';
        $photoName = time() . rand(100, 999) . '.jpg';
        copy('https://randomuser.me/api/portraits/' . $folder . '/' . rand(1, 99) . '.jpg', public_path('images/' . $photoName));

        return [
            'document' => fake()->numerify('75#######'),
            'Fullname' => $firstName . ' ' . $lastName,
            'gender' => $gender,
            'birthdate' => fake()->dateTimeBetween('1974-01-01', '2004-12-31')->format('Y-m-d'),
            'photo' => $photoName,
            'email' => $email,
            'phone' => fake()->numerify('320#######'),
            'email_verified_at' => now(),
            'password' => bcrypt('12345'),
            'remember_token' => Str::random(10),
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