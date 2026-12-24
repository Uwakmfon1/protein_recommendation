
# ProteinGap Module

## 1. Purpose

The `ProteinGap` module helps users understand how much protein they consume daily and how much more they need to meet their protein target.

It uses food consumption records from the `FoodNutrition` module to calculate the user's daily protein intake.

It should answer:

- What is the user's daily protein target?
- How much protein has the user consumed today?
- How much protein does the user still need?
- Has the user met their daily protein target?

## 2. Initial Responsibilities

The module should initially support:

1. Setting a user's daily protein target.
2. Retrieving the user's protein intake from FoodNutrition.
3. Calculating the total protein consumed for a day.
4. Calculating the remaining protein needed to meet the target.
5. Showing whether the user is below, has met, or exceeded their target.

For the first version, allow users to enter their own daily protein target.

Automatically calculating protein requirements based on body weight, activity level, or fitness goals can be introduced later.

## 3. Basic Data Models

| Model | Responsibility |
|---|---|
| ProteinTarget | Stores a user's daily protein target. |

The calculated protein gap does not necessarily need its own database table. It can be calculated whenever required using the user's target and food consumption records.

## 4. Suggested Structure

```text
ProteinGap/
├── Models/
│   └── ProteinTarget.php
│
├── Actions/
│   ├── SetProteinTargetAction.php
│   └── CalculateProteinGapAction.php
│
├── Http/
│   ├── Controllers/
│   ├── Requests/
│   └── Resources/
│
└── Database/
    ├── Migrations/
    └── Factories/
```

This is a suggested structure. Avoid creating unnecessary Services, DTOs, or Contracts until there is a clear need for them.

## 5. Database Tables

Initially, the module only needs:

- `protein_targets`

Suggested fields:

- `id`
- `user_id`
- `daily_target_grams`
- `created_at`
- `updated_at`

A user should have one active daily protein target in the initial implementation.

Use the application's existing users table.

## 6. Protein Gap Calculation

The calculation should remain straightforward:

`protein_gap = daily_protein_target - protein_consumed`

For example:

- Daily protein target: 100g
- Protein consumed: 65g
- Remaining protein: 35g

If the user consumes more than the target, the remaining amount should be displayed as 0g, while the application can indicate that the target has been exceeded.

Possible statuses:

- `below_target`
- `target_met`
- `above_target`

Do not treat a missing food log as proof that the user consumed zero protein. Where no food has been logged, make the absence of recorded data clear.

## 7. Module Boundaries

This module is responsible for protein targets and protein-gap calculations.

It does not handle:

- Food catalogue and nutritional information — `FoodNutrition`.
- Recording meals and food consumption — `FoodNutrition`.
- Food prices and affordability — `FoodAffordability`.
- Meal recommendation generation — `MealRecommendations`.
- General nutrition reports — `NutritionAnalytics`.

The module should obtain protein consumption data from FoodNutrition rather than maintaining duplicate meal records.

## 8. Initial Operations

The module should support:

1. Set a user's daily protein target.
2. Retrieve the user's protein target.
3. Calculate daily protein consumption.
4. Calculate the remaining protein needed.
5. Return the user's protein status for a given day.

## 9. Implementation Priority

1. Create the protein target migration and model.
2. Implement setting and retrieving protein targets.
3. Retrieve daily protein consumption from FoodNutrition.
4. Implement the protein-gap calculation.
5. Expose the result for the dashboard and MealRecommendations.
6. Add basic tests for calculations and target management.

## 10. Future Enhancements

These are not part of the initial implementation:

- Automatic protein target calculation using body weight.
- Activity-level and fitness-goal-based targets.
- Different targets for training and rest days.
- Weekly protein consistency tracking.
- Protein intake notifications.
- Personalized protein recommendations.
