
# NutritionAnalytics Module

## 1. Purpose

The `NutritionAnalytics` module provides users with a simple overview of their eating habits and nutritional intake.

It uses food consumption records from FoodNutrition to present useful summaries of what users have eaten over time.

The module should help users understand:

- What have I eaten today?
- How much protein have I consumed?
- How many calories have I consumed?
- How has my eating habit changed over the week?
- Am I consistently meeting my nutritional targets?

The focus of the initial implementation is simple summaries, not advanced data analytics.

## 2. Initial Responsibilities

The module should initially support:

1. Retrieve a user's daily nutritional intake.
2. Display daily protein and calorie totals.
3. Provide a basic weekly nutritional summary.
4. Compare daily protein intake against the user's protein target.
5. Show simple progress information.

Calculate summaries from existing food logs rather than maintaining duplicate consumption records.

## 3. Basic Data Models

The initial implementation does not require additional database models.

The module can retrieve information from FoodNutrition and ProteinGap and calculate summaries when requested.

| Concept | Responsibility |
|---|---|
| Daily Nutrition Summary | Provides a summary of a user's nutritional intake for a day. |
| Weekly Nutrition Summary | Provides an overview of nutritional intake over a week. |

These can be returned as arrays or simple response objects.

Introduce stored analytics records only when there is a real performance or product requirement.

## 4. Suggested Structure

```text
NutritionAnalytics/
├── Actions/
│   ├── GenerateDailySummaryAction.php
│   └── GenerateWeeklySummaryAction.php
│
├── Http/
│   ├── Controllers/
│   └── Resources/
│
```

A dedicated service can be introduced later if calculations become more involved.

## 5. Information Sources

The module should obtain its information from existing modules.

| Information | Source |
|---|---|
| Food consumption records | FoodNutrition |
| Daily protein intake | FoodNutrition |
| Daily calorie intake | FoodNutrition |
| Daily protein target | ProteinGap |
| Remaining protein requirement | ProteinGap |
| Food expenditure | FoodAffordability (future enhancement) |

Do not create duplicate food logs or protein targets.

## 6. Initial Analytics

For the first version, focus on two views.

### Daily Summary

Display:

- Total calories consumed.
- Total protein consumed.
- Total carbohydrates consumed.
- Total fat consumed.
- Daily protein target.
- Remaining protein requirement.

### Weekly Summary

Display:

- Total protein consumed during the week.
- Average daily protein intake on days with recorded meals.
- Number of days with recorded meals.
- Number of days the protein target was met.

A day without a food log should not automatically be interpreted as a day with zero food consumption.

## 7. Module Boundaries

This module is responsible for summarizing and presenting nutritional information.

It does not own:

- Food records and nutritional calculations — `FoodNutrition`.
- Protein target management — `ProteinGap`.
- Food prices and budgets — `FoodAffordability`.
- Meal recommendation generation — `MealRecommendations`.

The module should read from these modules and provide summarized information without modifying their records.

## 8. Initial Operations

The module should support:

1. Retrieve a user's daily nutrition summary.
2. Retrieve a user's weekly nutrition summary.
3. Compare protein intake with the daily target.
4. Calculate the average daily protein intake over a selected period.
5. Return simple nutritional progress information.

## 9. Implementation Priority

1. Identify the data required from FoodNutrition.
2. Retrieve daily nutritional totals.
3. Retrieve the user's protein target from ProteinGap.
4. Implement the daily summary.
5. Implement the weekly summary.
6. Expose the summaries through API endpoints.
7. Test date ranges, calculations, and missing food logs.

## 10. Future Enhancements

These are not part of the initial implementation:

- Monthly and yearly reports.
- Nutritional trend charts.
- Food expenditure analytics.
- Meal consistency tracking.
- Progress dashboards.
- Exportable nutrition reports.
- Advanced eating habit insights.
- Scheduled analytics aggregation.
