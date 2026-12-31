<?php

use App\Models\User;
use App\Modules\FoodNutrition\Models\Food;
use App\Modules\FoodNutrition\Models\Meal;
use App\Modules\FoodNutrition\Models\MealItem;
use Laravel\Sanctum\Sanctum;

test('an authenticated user can crud meal items', function () {
    $user = User::factory()->create();
    Sanctum::actingAs($user);

    $meal = Meal::create([
        'user_id' => $user->id,
        'name' => 'Lunch',
        'eaten_at' => '2026-12-31 13:00:00',
    ]);
    $food = Food::create([
        'name' => 'Rice',
        'slug' => 'rice',
    ]);

    $createResponse = $this->postJson('/api/meal-item', [
        'meal_id' => $meal->id,
        'food_id' => $food->id,
        'quantity' => 200,
        'unit' => 'g',
    ]);

    $createResponse
        ->assertCreated()
        ->assertJsonPath('data.meal_id', $meal->id)
        ->assertJsonPath('data.food_id', $food->id)
        ->assertJsonPath('data.quantity', '200.00')
        ->assertJsonPath('data.unit', 'g')
        ->assertJsonPath('data.food.name', 'Rice');

    $mealItemId = $createResponse->json('data.id');

    $this->getJson('/api/meal-item')
        ->assertOk()
        ->assertJsonCount(1, 'data');

    $this->patchJson("/api/meal-item/{$mealItemId}", [
        'quantity' => 150,
    ])
        ->assertOk()
        ->assertJsonPath('data.quantity', '150.00');

    $this->deleteJson("/api/meal-item/{$mealItemId}")
        ->assertOk();

    $this->assertDatabaseMissing('meal_items', ['id' => $mealItemId]);
});

test('meal items can only reference a meal owned by the authenticated user', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $meal = Meal::create([
        'user_id' => $owner->id,
        'name' => 'Dinner',
        'eaten_at' => '2026-12-31 19:00:00',
    ]);
    $food = Food::create([
        'name' => 'Beans',
        'slug' => 'beans',
    ]);

    Sanctum::actingAs($otherUser);

    $this->postJson('/api/meal-item', [
        'meal_id' => $meal->id,
        'food_id' => $food->id,
        'quantity' => 100,
        'unit' => 'g',
    ])->assertUnprocessable();
});

test('a user cannot update or delete another users meal item', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $meal = Meal::create([
        'user_id' => $owner->id,
        'name' => 'Dinner',
        'eaten_at' => '2026-12-31 19:00:00',
    ]);
    $food = Food::create([
        'name' => 'Beans',
        'slug' => 'beans',
    ]);
    $mealItem = MealItem::create([
        'meal_id' => $meal->id,
        'food_id' => $food->id,
        'quantity' => 100,
        'unit' => 'g',
    ]);

    Sanctum::actingAs($otherUser);

    $this->patchJson("/api/meal-item/{$mealItem->id}", [
        'quantity' => 50,
    ])->assertNotFound();

    $this->deleteJson("/api/meal-item/{$mealItem->id}")
        ->assertNotFound();
});

test('meal item creation rejects non-positive quantities and unknown foods', function () {
    $user = User::factory()->create();
    Sanctum::actingAs($user);
    $meal = Meal::create([
        'user_id' => $user->id,
        'name' => 'Breakfast',
        'eaten_at' => '2026-12-31 08:00:00',
    ]);

    $this->postJson('/api/meal-item', [
        'meal_id' => $meal->id,
        'food_id' => 99999,
        'quantity' => 0,
        'unit' => 'g',
    ])->assertUnprocessable()
        ->assertJsonValidationErrors(['food_id', 'quantity']);
});
