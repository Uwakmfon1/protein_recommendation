<?php

use App\Models\User;
use App\Modules\FoodNutrition\Models\Meal;
use Laravel\Sanctum\Sanctum;

test('an authenticated user can crud meals', function () {
    $user = User::factory()->create();
    Sanctum::actingAs($user);

    $createResponse = $this->postJson('/api/meals', [
        'name' => 'Lunch',
        'eaten_at' => '2026-12-30 13:00:00',
        'notes' => 'After training',
    ]);

    $createResponse
        ->assertCreated()
        ->assertJsonPath('data.name', 'Lunch');

    $mealId = $createResponse->json('data.id');

    $this->getJson('/api/meals')
        ->assertOk()
        ->assertJsonCount(1, 'data');

    $this->patchJson("/api/meals/{$mealId}", [
        'name' => 'Brunch',
    ])
        ->assertOk()
        ->assertJsonPath('data.name', 'Brunch');

    $this->deleteJson("/api/meals/{$mealId}")
        ->assertOk();

    $this->assertDatabaseMissing('meals', ['id' => $mealId]);
});

test('a user cannot update another users meal', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();

    $meal = Meal::create([
        'user_id' => $owner->id,
        'name' => 'Dinner',
        'eaten_at' => '2026-12-30 19:00:00',
    ]);

    Sanctum::actingAs($otherUser);

    $this->patchJson("/api/meals/{$meal->id}", [
        'name' => 'Changed',
    ])->assertNotFound();
});
