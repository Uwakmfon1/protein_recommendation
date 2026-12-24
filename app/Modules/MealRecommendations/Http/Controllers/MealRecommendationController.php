<?php

declare(strict_types=1);

namespace App\Modules\MealRecommendations\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\GeminiService;
use Illuminate\Http\Request;

class MealRecommendationController extends Controller
{
    public function __construct(public GeminiService $gemini) {}

    public function recommend(Request $request)
    {
        $validated = $request->validate([
            'age'    => 'required|integer|min:1|max:120',
            'gender' => 'required|in:male,female,other',
            'goal'   => 'required|string',
        ]);

        return $this->queryAi($validated['age'], $validated['gender'], $validated['goal']);
    }

    private function queryAi(int $age, string $gender, string $goal)
    {
        $prompt = "Suggest a protein-rich diet plan for a $age-year-old $gender whose goal is to $goal.";
        $recommendation = $this->gemini->generateRecommendation($prompt);

        return view('dashboard', compact('recommendation'));
    }
}
