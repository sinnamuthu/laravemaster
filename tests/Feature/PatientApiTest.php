<?php

use App\Models\User;
use App\Models\Patient;
use Laravel\Sanctum\Sanctum;

test('authenticated user can fetch patients', function () {

    $user = User::factory()->create();
    Sanctum::actingAs($user);

    Patient::factory()->count(3)->create();

    $response = $this->getJson('/api/patients');

    $response->assertStatus(200)
             ->assertJsonStructure([
                 'data'
             ]);
});
