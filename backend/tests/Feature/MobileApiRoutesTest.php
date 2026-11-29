<?php

namespace Tests\Feature;

use Tests\TestCase;

class MobileApiRoutesTest extends TestCase
{
    public function test_list_observations_requires_a_bearer_token(): void
    {
        $this->getJson('/api/v1/observaciones')->assertStatus(401);
    }

    public function test_observation_write_requires_a_bearer_token(): void
    {
        $this->postJson('/api/v1/observaciones', [
            'titulo' => 'Observación de ejemplo', 'estado' => 'pendiente',
        ])->assertStatus(401);
    }

    public function test_login_validates_required_fields_without_database_access(): void
    {
        $this->postJson('/api/v1/auth/login', [])->assertStatus(422)
            ->assertJsonValidationErrors(['email', 'password']);
    }
}
