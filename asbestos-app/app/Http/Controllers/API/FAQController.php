<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\FAQ;
use Illuminate\Http\Request;

class FAQController extends Controller
{
    public function index(Request $request)
    {
        $query = FAQ::where('is_published', true);

        if ($request->has('category')) {
            $query->where('category', $request->category);
        }

        if ($request->has('featured')) {
            $query->where('is_featured', (bool)$request->featured);
        }

        $faqs = $query->orderBy('sort_order')
            ->orderBy('created_at', 'desc')
            ->get(['id', 'question', 'answer', 'category', 'keywords']);

        // Get categories for filtering
        $categories = FAQ::where('is_published', true)
            ->distinct()
            ->pluck('category')
            ->filter()
            ->sort()
            ->values();

        return response()->json([
            'success' => true,
            'data' => [
                'faqs' => $faqs,
                'categories' => $categories
            ]
        ]);
    }

    public function show($id)
    {
        $faq = FAQ::where('id', $id)
            ->where('is_published', true)
            ->first(['id', 'question', 'answer', 'category', 'keywords']);

        if (!$faq) {
            return response()->json([
                'success' => false,
                'message' => 'FAQ not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $faq
        ]);
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        
        if (!$query || strlen($query) < 3) {
            return response()->json([
                'success' => false,
                'message' => 'Query must be at least 3 characters'
            ], 400);
        }

        $faqs = FAQ::where('is_published', true)
            ->where(function($q) use ($query) {
                $q->where('question', 'LIKE', "%{$query}%")
                  ->orWhere('answer', 'LIKE', "%{$query}%");
            })
            ->orderBy('sort_order')
            ->limit(10)
            ->get(['id', 'question', 'answer', 'category']);

        return response()->json([
            'success' => true,
            'data' => $faqs
        ]);
    }
}