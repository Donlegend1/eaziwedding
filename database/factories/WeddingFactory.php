<?php

namespace Database\Factories;

use App\Enums\payment\PaymentStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Wedding>
 */
class WeddingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $groom = fake()->firstName('male');
        $bride = fake()->firstName('female');
        $date = now()->addMonths(2)->format('Y-m-d');

        return [
            'user_id' => User::factory(),
            'groom_name' => $groom,
            'bride_name' => $bride,
            'slug' => Str::slug($groom) . '-and-' . Str::slug($bride) . '-' . $date . '-' . fake()->unique()->numerify('###'),
            'wedding_date' => $date,
            'is_published' => false,
            'payment_status' => PaymentStatus::PENDING->value,
            'plan' => 'basic',
        ];
    }

    public function published(): static
    {
        return $this->state(fn () => [
            'is_published' => true,
            'payment_status' => PaymentStatus::SUCCESS->value,
        ]);
    }
}
