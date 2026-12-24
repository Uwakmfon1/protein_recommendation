
# FoodNutrition Module

## 1. Purpose

The `FoodNutrition` module manages the application's food catalogue and users' food consumption records.

It provides the basic food and nutrition information required by other modules to calculate protein intake, understand eating habits, and generate meal recommendations.

The module should answer three basic questions:

- What food has the user eaten?
- How much of it did the user eat?
- What nutritional value did the food provide?

## 2. Initial Responsibilities

The module should initially support:

1. Maintaining a catalogue of available foods.
2. Storing basic nutritional information for each food.
3. Recording the foods a user eats.
4. Calculating the nutritional value of recorded food quantities.
5. Retrieving a user's food records for a particular day.

### Initial Nutritional Information

Start with only:

- Calories (kcal)
- Protein (g)
- Carbohydrates (g)
- Fat (g)

Additional nutrients can be introduced when needed.

## 3. Basic Data Models

| Model | Responsibility |
|---|---|
| Food | Represents a food item, e.g. rice, beans, egg, fish. |
| FoodNutrition | Stores the nutritional information of a food. |
| Meal | Represents a user's meal, e.g. breakfast, lunch, or dinner. |
| MealItem | Represents a food and its quantity within a meal. |

Keep the relationships straightforward.

- A food has nutritional information.
- A meal belongs to a user.
- A meal contains one or more meal items.
- Each meal item references a food and its consumed quantity.

## 4. Suggested Structure

```text
FoodNutrition/
├── Models/
│   ├── Food.php
│   ├── FoodNutrition.php
│   ├── Meal.php
│   └── MealItem.php
│
├── Actions/
│   ├── RecordMealAction.php
│   └── CalculateMealNutritionAction.php
│
├── Http/
│   ├── Controllers/
│   ├── Requests/
│   └── Resources/
│
└── Database/
    ├── Migrations/
    └── Seeders/
```

This is a suggested structure. Do not create classes that are not yet needed.

## 5. Database Tables

Initially, the module only needs:

- `foods`
- `food_nutritions`
- `meals`
- `meal_items`

Use the application's existing users table to associate meals with users.

For nutritional values, use a consistent measurement basis, preferably per 100g.

For meal items, record the quantity consumed in grams.

This keeps nutritional calculations straightforward:

`consumed_nutrient = (food_nutrient_per_100g / 100) * consumed_quantity_in_grams`

## 6. Module Boundaries

The module is responsible for food information and food consumption records.

It does not handle:

- Protein targets or protein-gap calculations.
- Food prices and affordability.
- Meal recommendation logic.
- Nutrition reports and trends.

These responsibilities belong to their respective modules.

Other modules should retrieve the information they need from FoodNutrition rather than creating duplicate food records.

## 7. Initial Operations

The module should support:

1. Create and retrieve food items.
2. List available foods.
3. Record a user's meal.
4. Retrieve a user's meals for a given day.
5. Calculate the nutritional value of a meal.
6. Calculate a user's total daily nutritional intake.

## 8. Implementation Priority

Build only what is necessary for the first working version:

1. Create the food and nutrition tables.
2. Add a small catalogue of common local foods.
3. Implement meal and meal-item recording.
4. Implement nutritional calculations.
5. Expose the necessary operations for other modules.
6. Write basic tests for calculations and meal recording.

## 9. Future Enhancements

These are not part of the initial implementation:

- Food serving-size management.
- More detailed micronutrient information.
- Food images and favourites.
- Barcode scanning.
- External food database integration.
- Recipe and ingredient management.
