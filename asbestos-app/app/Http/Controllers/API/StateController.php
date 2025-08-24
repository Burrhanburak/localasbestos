<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\State;
use Illuminate\Http\Request;

class StateController extends Controller
{
    public function index()
    {
        $states = State::where('is_published', true)
            ->withCount(['cities', 'leads'])
            ->orderBy('name')
            ->get(['id', 'name', 'slug', 'abbreviation', 'meta_title', 'meta_description']);

        return response()->json([
            'success' => true,
            'data' => $states
        ]);
    }

    public function show($slug)
    {
        $state = State::where('slug', $slug)
            ->where('is_published', true)
            ->with(['cities' => function($query) {
                $query->where('is_published', true)
                      ->orderBy('name');
            }])
            ->first();

        if (!$state) {
            return response()->json([
                'success' => false,
                'message' => 'State not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $state
        ]);
    }
}