<?php 
namespace App\Enums;

enum FoodUnit: string
{
    case GRAM = 'g';
    case KILOGRAM = 'kg';
    case MILLILITRE = 'ml';
    case LITRE = 'l';
    case CUP = 'cup';
    case PIECE = 'piece';
}