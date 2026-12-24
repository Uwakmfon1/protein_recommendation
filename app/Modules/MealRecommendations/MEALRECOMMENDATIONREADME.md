
# MealRecommendations Module

## 1. Purpose

The `MealRecommendations` module is the central recommendation component of the application.

It suggests meals that users can eat based on their nutritional needs, protein requirements, available food options, and budget.

The module should support two primary use cases:

1. **Next Meal Recommendation:** A user logs what they have eaten, and the application recommends a suitable next meal based on their remaining nutritional needs.
2. **Meal Discovery:** A user opens the application and requests meal suggestions based on their budget, location, or preferences, even without recording previous meals.

The goal is to provide practical, healthy, affordable, and locally relevant food suggestions.

## 2. Initial Responsibilities

The module should initially support:

1. Retrieve available foods and nutritional information from FoodNutrition.
2. Retrieve a user's remaining protein requirement from ProteinGap.
3. Retrieve food prices and budget information from FoodAffordability.
4. Generate suitable meal suggestions.
5. Estimate the nutritional value and cost of each suggestion.
6. Explain briefly why a meal is recommended.

Start with simple, predefined recommendation rules. Do not introduce machine learning or AI-dependent recommendation systems in the first version.

## 3. Basic Data Models

The initial implementation may not require any database models.

Meal recommendations can be generated dynamically using information from the other modules.

For the initial version, use application classes and data structures where needed rather than persisting every recommendation.

| Concept | Responsibility |
|---|---|
| Recommendation Criteria | Contains the user's budget, meal preferences, and other recommendation inputs. |
| Meal Suggestion | Represents a recommended food combination and its nutritional and cost estimates. |

These can simply be ordinary PHP classes or arrays initially. Introduce database models only if recommendation history or saved meal plans become necessary.

## 4. Suggested Structure

```text
MealRecommendations/
├── Actions/
│   ├── GenerateMealRecommendationsAction.php
│   └── RankMealRecommendationsAction.php
│
├── Services/
│   └── MealRecommendationService.php
│
├── Http/
│   ├── Controllers/
│   ├── Requests/
│   └── Resources/
│
```

Keep the implementation straightforward. A single action and supporting service may be enough initially.

## 5. Recommendation Inputs

The recommendation process should consider the following information:

| Input | Source |
|---|---|
| Available foods | FoodNutrition |
| Nutritional values | FoodNutrition |
| User's recorded food intake | FoodNutrition |
| Remaining protein requirement | ProteinGap |
| Food prices | FoodAffordability |
| User's budget | FoodAffordability |
| Meal preferences | User input, where available |

Not every input must be mandatory.

For example, a user should still receive meal suggestions if they have not logged any food or provided a budget.

## 6. Basic Recommendation Logic

Start with simple rules.

Example:

A user has:

- Daily protein target: 100g.
- Protein consumed: 60g.
- Remaining protein: 40g.
- Available budget: ₦2,000.

The application should:

1. Identify foods with useful protein content.
2. Retrieve their available prices.
3. Identify food combinations that can help meet the remaining protein requirement.
4. Estimate the nutritional value and total cost.
5. Exclude suggestions that exceed the user's specified budget, where enough price data is available.
6. Rank the remaining suggestions.
7. Return a few practical meal recommendations.

A recommendation should provide:

- Meal name or description.
- Food items and quantities.
- Estimated protein content.
- Estimated calories, where available.
- Estimated total cost.
- A short explanation of why it was recommended.

Recommendations should not invent nutritional values or food prices when data is unavailable.

## 7. Module Boundaries

This module is responsible for generating and ranking meal recommendations.

It does not own:

- Food catalogue and nutritional data — `FoodNutrition`.
- Food consumption records — `FoodNutrition`.
- Protein targets and protein-gap calculations — `ProteinGap`.
- Food prices and user budgets — `FoodAffordability`.
- Nutrition reports and historical summaries — `NutritionAnalytics`.

It should consume information from these modules instead of duplicating their data.

## 8. Initial Operations

The module should support:

1. Generate recommendations for a user's next meal.
2. Generate meal suggestions using a specified budget.
3. Generate meal suggestions using available local foods.
4. Estimate the nutritional value of a suggested meal.
5. Estimate the cost of a suggested meal.
6. Return ranked recommendations with simple explanations.

## 9. Implementation Priority

1. Define the information required to generate a recommendation.
2. Retrieve food and nutritional information from FoodNutrition.
3. Retrieve protein requirements from ProteinGap.
4. Retrieve available prices from FoodAffordability.
5. Implement basic recommendation rules.
6. Calculate estimated nutritional values and costs.
7. Return a small number of ranked suggestions.
8. Test recommendations with different budgets, protein requirements, and missing data.

## 10. Future Enhancements

These are not part of the initial implementation:

- Weekly meal planning.
- Personalized food preferences.
- Allergy and dietary restriction management.
- Meal recommendation history.
- Saved meal plans.
- Food substitutions.
- AI-assisted meal descriptions.
- More advanced recommendation algorithms.
- Learning from user feedback and eating habits.
