<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Region;

class RegionController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => Region::all()
        ]);
    }

    public function show($id)
    {
        $region = Region::with('dishes')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $region
        ]);
    }
}
