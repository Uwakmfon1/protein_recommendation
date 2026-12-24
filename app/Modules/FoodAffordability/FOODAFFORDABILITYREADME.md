
# FoodAffordability Module

## 1. Purpose

The `FoodAffordability` module helps users identify foods they can realistically afford based on their available budget.

It manages food prices and provides the pricing information required by the `MealRecommendations` module to suggest affordable meals.

The module should answer:

- How much does a particular food cost?
- What foods can the user afford?
- How much would a suggested meal cost?
- Does a meal fit within the user's available budget?

The application should initially focus on common foods and locally available prices.

## 2. Initial Responsibilities

The module should initially support:

1. Recording prices for foods already available in FoodNutrition.
2. Associating food prices with a location or market.
3. Allowing users to specify a food budget.
4. Retrieving the latest available price for a food.
5. Estimating the cost of a food quantity.
6. Providing price information to MealRecommendations.

Start with manually managed food prices. Automated price collection can be introduced later.

## 3. Basic Data Models

| Model | Responsibility |
|---|---|
| FoodPrice | Stores the price of a food item for a given quantity and location. |
| FoodBudget | Stores the amount a user is willing to spend. |

You may introduce a Market or Location model if the initial application needs multiple markets or locations. Otherwise, a simple location field on FoodPrice is sufficient.

## 4. Suggested Structure

```text
FoodAffordability/
├── Models/
│   ├── FoodPrice.php
│   └── FoodBudget.php
│
├── Actions/
│   ├── RecordFoodPriceAction.php
│   ├── GetFoodPriceAction.php
│   └── CalculateFoodCostAction.php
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

This is a suggested structure. Keep the initial implementation small.

## 5. Database Tables

Initially, the module only needs:

- `food_prices`
- `food_budgets`

Suggested `food_prices` fields:

- `id`
- `food_id`
- `location`
- `price`
- `quantity`
- `unit`
- `recorded_at`
- `created_at`
- `updated_at`

Suggested `food_budgets` fields:

- `id`
- `user_id`
- `amount`
- `currency`
- `created_at`
- `updated_at`

Use the existing FoodNutrition food records through `food_id`. Do not create another food catalogue.

For the Nigerian market, use NGN as the initial currency.

## 6. Food Cost Calculation

Food prices should have a clear quantity and unit.

For example:

- Beans: ₦2,000 per 1kg.
- Rice: ₦1,500 per 1kg.
- Eggs: ₦300 per piece.

If a user needs 250g of beans:

`estimated_cost = (price / listed_quantity) * required_quantity`

Ensure that the units are compatible before calculating. Do not compare kilograms directly with pieces without a valid conversion.

Also, indicate when a price is unavailable or outdated. An old price should not automatically be presented as a current market price.

## 7. Module Boundaries

This module is responsible for food prices, budgets, and basic food cost calculations.

It does not handle:

- Food catalogue and nutritional information — `FoodNutrition`.
- Protein target calculations — `ProteinGap`.
- Meal recommendation logic — `MealRecommendations`.
- Nutrition reports — `NutritionAnalytics`.

The module should reference FoodNutrition food records rather than creating duplicate food entries.

## 8. Initial Operations

The module should support:

1. Record a food price.
2. Retrieve the latest available price for a food.
3. Retrieve prices by location.
4. Set and update a user's food budget.
5. Estimate the cost of a required food quantity.
6. Provide food price information to MealRecommendations.

## 9. Implementation Priority

1. Create food price and food budget migrations/models.
2. Seed or record prices for common local foods.
3. Implement food price retrieval.
4. Implement basic food cost calculations.
5. Implement user budget management.
6. Expose the required operations to MealRecommendations.
7. Add tests for price calculations and unit consistency.

## 10. Future Enhancements

These are not part of the initial implementation:

- Multiple market/vendor management.
- Automatic price collection.
- Food price history and trends.
- Price fluctuation alerts.
- Food price prediction.
- Shopping lists.
- Household budgets.
- Vendor accounts and price submissions.
