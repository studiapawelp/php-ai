<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Contracts\AiMailWriterInterface;
use App\Exceptions\MissingApiKeyException;
use App\Models\User;
use App\Services\Ai\GeneratedEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Mockery\MockInterface;
use Tests\TestCase;

final class EmailGenerationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, string>
     */
    private function validPayload(): array
    {
        return [
            'recipient' => 'Pan Jan Kowalski',
            'brief' => 'Chcę poprosić o przesunięcie terminu spotkania.',
            'tone' => 'professional',
            'length' => 'medium',
            'language' => 'pl',
        ];
    }

    public function test_dashboard_requires_authentication(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_generate_requires_authentication(): void
    {
        $this->post(route('emails.generate'), $this->validPayload())
            ->assertRedirect(route('login'));
    }

    public function test_assistant_form_is_displayed_to_authenticated_users(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Asystent e-maili');
    }

    public function test_generation_fails_validation_when_fields_are_missing(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from(route('dashboard'))
            ->post(route('emails.generate'), [])
            ->assertRedirect(route('dashboard'))
            ->assertSessionHasErrors(['recipient', 'brief', 'tone', 'length', 'language']);
    }

    public function test_generation_rejects_invalid_enum_values(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from(route('dashboard'))
            ->post(route('emails.generate'), [...$this->validPayload(), 'tone' => 'nonsense'])
            ->assertRedirect(route('dashboard'))
            ->assertSessionHasErrors('tone');
    }

    public function test_generation_uses_ai_writer_and_persists_result(): void
    {
        $user = User::factory()->create();

        $this->mock(AiMailWriterInterface::class, function (MockInterface $mock): void {
            $mock->shouldReceive('generate')
                ->once()
                ->andReturn(new GeneratedEmail(
                    subject: 'Temat testowy',
                    body: 'Treść testowego e-maila.',
                    model: 'test-model',
                ));
        });

        $this->actingAs($user)
            ->post(route('emails.generate'), $this->validPayload())
            ->assertOk()
            ->assertSee('Temat testowy')
            ->assertSee('Treść testowego e-maila.');

        $this->assertDatabaseHas('email_generations', [
            'user_id' => $user->id,
            'recipient' => 'Pan Jan Kowalski',
            'generated_subject' => 'Temat testowy',
            'model' => 'test-model',
        ]);
    }

    public function test_generation_shows_friendly_error_when_provider_fails(): void
    {
        $user = User::factory()->create();

        $this->mock(AiMailWriterInterface::class, function (MockInterface $mock): void {
            $mock->shouldReceive('generate')
                ->once()
                ->andThrow(MissingApiKeyException::forProvider('openrouter'));
        });

        $this->actingAs($user)
            ->from(route('dashboard'))
            ->post(route('emails.generate'), $this->validPayload())
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('email_generations', 0);
    }

    protected function tearDown(): void
    {
        Mockery::close();

        parent::tearDown();
    }
}
