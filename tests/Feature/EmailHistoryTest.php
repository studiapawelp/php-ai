<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\EmailGeneration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class EmailHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_history_lists_only_the_users_own_generations(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        EmailGeneration::factory()->for($user)->create(['recipient' => 'Mój odbiorca']);
        EmailGeneration::factory()->for($other)->create(['recipient' => 'Cudzy odbiorca']);

        $this->actingAs($user)
            ->get(route('history.index'))
            ->assertOk()
            ->assertSee('Mój odbiorca')
            ->assertDontSee('Cudzy odbiorca');
    }

    public function test_user_can_view_their_own_generation_details(): void
    {
        $user = User::factory()->create();
        $generation = EmailGeneration::factory()->for($user)->create([
            'generated_subject' => 'Temat z historii',
        ]);

        $this->actingAs($user)
            ->get(route('history.show', $generation))
            ->assertOk()
            ->assertSee('Temat z historii');
    }

    public function test_user_cannot_view_another_users_generation(): void
    {
        $user = User::factory()->create();
        $generation = EmailGeneration::factory()->for(User::factory())->create();

        $this->actingAs($user)
            ->get(route('history.show', $generation))
            ->assertForbidden();
    }
}
