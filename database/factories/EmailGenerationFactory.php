<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\EmailLength;
use App\Enums\EmailTone;
use App\Models\EmailGeneration;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EmailGeneration>
 */
final class EmailGenerationFactory extends Factory
{
    protected $model = EmailGeneration::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'recipient' => $this->faker->name(),
            'brief' => $this->faker->sentence(12),
            'tone' => $this->faker->randomElement(EmailTone::cases())->value,
            'length' => $this->faker->randomElement(EmailLength::cases())->value,
            'generated_subject' => $this->faker->sentence(5),
            'generated_body' => $this->faker->paragraphs(2, true),
            'model' => 'test-model',
        ];
    }
}
