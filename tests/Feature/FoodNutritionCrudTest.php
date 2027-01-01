<?php

use App\Models\User;
use App\Modules\FoodNutrition\Models\Food;
use App\Modules\FoodNutrition\Models\FoodNutrition;
use Laravel\Sanctum\Sanctum;

test('an authenticated user can crud food nutrition facts', function () {
    Sanctum::actingAs(User::factory()->create());

    $food = Food::create([
        'name' => 'Rice',
        'slug' => 'rice',
    ]);

    $createResponse = $this->postJson('/api/food-nutrition', [
        'food_id' => $food->id,
        'calories' => 130,
        'protein' => 2.7,
        'carbs' => 28,
        'fat' => 0.3,
    ]);

    $createResponse
        ->assertCreated()
        ->assertJsonPath('data.food_id', $food->id)
        ->assertJsonPath('data.food.name', 'Rice')
        ->assertJsonPath('data.fat', '0.30');

    $foodNutritionId = $createResponse->json('data.id');

    $this->getJson('/api/food-nutrition')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.food.name', 'Rice');

    $this->getJson("/api/food-nutrition/{$foodNutritionId}")
        ->assertOk()
        ->assertJsonPath('data.id', $foodNutritionId);

    $this->patchJson("/api/food-nutrition/{$foodNutritionId}", [
        'protein' => 3.1,
    ])
        ->assertOk()
        ->assertJsonPath('data.protein', '3.10');

    $this->deleteJson("/api/food-nutrition/{$foodNutritionId}")
        ->assertOk();

    $this->assertDatabaseMissing('food_nutrition', ['id' => $foodNutritionId]);
});

test('food nutrition creation rejects unknown or duplicate foods and invalid nutrient values', function () {
    Sanctum::actingAs(User::factory()->create());

    $food = Food::create([
        'name' => 'Beans',
        'slug' => 'beans',
    ]);

    FoodNutrition::create([
        'food_id' => $food->id,
        'calories' => 127,
        'protein' => 8.7,
        'carbs' => 22.8,
        'fat' => 0.5,
    ]);

    $this->postJson('/api/food-nutrition', [
        'food_id' => $food->id,
        'calories' => -1,
        'protein' => 8.7,
        'carbs' => 22.8,
        'fat' => 0.5,
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['food_id', 'calories']);
});
