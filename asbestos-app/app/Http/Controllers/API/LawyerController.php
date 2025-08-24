<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Lawyer;

class LawyerController extends Controller
{
    public function index()
    {
        return response()->json(Lawyer::with(['city', 'state'])->get());
    }

    public function show($slug)
    {
        return response()->json(
            Lawyer::with(['city', 'state'])->where('slug', $slug)->first()
        );
    }

    public function search(Request $request)
    {
        $query = $request->input('q');
        
        $lawyers = Lawyer::with(['city', 'state'])
            ->where(function($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhereHas('city', function($cityQuery) use ($query) {
                      $cityQuery->where('name', 'like', "%{$query}%");
                  })
                  ->orWhereHas('state', function($stateQuery) use ($query) {
                      $stateQuery->where('name', 'like', "%{$query}%");
                  });
            })
            ->get();
            
        return response()->json($lawyers);
    }
}