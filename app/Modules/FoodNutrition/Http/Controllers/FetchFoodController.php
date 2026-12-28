<?php
namespace App\Modules\FoodNutrition\Http\Controllers;


use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Modules\FoodNutrition\Models\Food;

class FetchFoodController extends Controller
{
    public function __invoke()
    {
        return Food::all();
    }
}