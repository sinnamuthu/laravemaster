<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('user can login successfully', function () {

    // Create user
    $user = User::factory()->create([
        'email' => 'sinnamuthu98765@gmail.com',
        'password' => Hash::make('Sinna98765'),
    ]);

    // Call login API
    $response = $this->postJson('/api/login', [
        'email' => 'sinnamuthu98765@gmail.com',
        'password' => 'Sinna98765',
    ]);

    $response->assertStatus(200)
             ->assertJsonStructure([
                 'token', // change if your response structure is different
             ]);
});








