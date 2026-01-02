<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Dish;

class DishController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => Dish::with('region')->get()
        ]);
    }

    public function show($id)
    {
        $dish = Dish::with('region')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $dish
        ]);
    }

    public function sweets()
    {
        return response()->json([
            'success' => true,
            'data' => Dish::where('category', 'sweet')->with('region')->get()
        ]);
    }
}
