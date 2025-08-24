<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\State;
use Illuminate\Http\Request;

class CityController extends Controller
{
    public function index(Request $request)
    {
        $query = City::where('is_published', true)
            ->with('state:id,name,abbreviation');

        if ($request->has('state')) {
            $state = State::where('slug', $request->state)->first();
            if ($state) {
                $query->where('state_id', $state->id);
            }
        }

        $cities = $query->orderBy('name')
            ->get(['id', 'name', 'slug', 'state_id', 'meta_title', 'meta_description']);

        return response()->json([
            'success' => true,
            'data' => $cities
        ]);
    }

    public function show($slug)
    {
        $city = City::where('slug', $slug)
            ->where('is_published', true)
            ->with('state:id,name,abbreviation,slug')
            ->first();

        if (!$city) {
            return response()->json([
                'success' => false,
                'message' => 'City not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $city
        ]);
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        
        if (!$query || strlen($query) < 2) {
            return response()->json([
                'success' => false,
                'message' => 'Query must be at least 2 characters'
            ], 400);
        }

        $cities = City::where('is_published', true)
            ->where('name', 'LIKE', "%{$query}%")
            ->with('state:id,name,abbreviation')
            ->limit(10)
            ->get(['id', 'name', 'slug', 'state_id']);

        return response()->json([
            'success' => true,
            'data' => $cities
        ]);
    }
}