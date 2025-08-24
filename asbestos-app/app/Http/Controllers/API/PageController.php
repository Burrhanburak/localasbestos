<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\BlogPost;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function show($slug)
    {
        $page = Page::where('slug', $slug)
            ->where('is_published', true)
            ->first(['id', 'title', 'slug', 'content', 'meta_title', 'meta_description']);

        if (!$page) {
            return response()->json([
                'success' => false,
                'message' => 'Page not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $page
        ]);
    }

    // High-value keyword pages
    public function whatIsAsbestos()
    {
        return response()->json([
            'success' => true,
            'data' => [
                'title' => 'What Is Asbestos? Complete Guide to Understanding Asbestos',
                'meta_title' => 'What Is Asbestos? | Complete Guide to Asbestos Fibers & Health Risks',
                'meta_description' => 'Learn what asbestos is, types of asbestos fibers, health risks, and where it\'s found. Complete guide to understanding asbestos and its dangers.',
                'content' => $this->getAsbestosContent(),
                'related_topics' => [
                    'what-does-asbestos-look-like',
                    'when-was-asbestos-banned',
                    'how-to-test-for-asbestos'
                ]
            ]
        ]);
    }

    public function asbestosLookLike()
    {
        return response()->json([
            'success' => true,
            'data' => [
                'title' => 'What Does Asbestos Look Like? Visual Guide to Identifying Asbestos',
                'meta_title' => 'What Does Asbestos Look Like? | Visual Identification Guide',
                'meta_description' => 'Learn to identify asbestos materials with our visual guide. See what asbestos insulation, tiles, and other products look like in your home.',
                'content' => $this->getAsbestosLookContent(),
                'related_topics' => [
                    'what-is-asbestos',
                    'how-to-test-for-asbestos',
                    'what-does-asbestos-insulation-look-like'
                ]
            ]
        ]);
    }

    public function whenBanned()
    {
        return response()->json([
            'success' => true,
            'data' => [
                'title' => 'When Was Asbestos Banned? Timeline of Asbestos Regulation',
                'meta_title' => 'When Was Asbestos Banned? | Complete Timeline & Current Status',
                'meta_description' => 'Discover when asbestos was banned in the US, current regulations, and why some asbestos products are still legal today.',
                'content' => $this->getAsbestosBanContent(),
                'related_topics' => [
                    'what-is-asbestos',
                    'asbestos-exposure',
                    'legal-rights'
                ]
            ]
        ]);
    }

    public function howToTest()
    {
        return response()->json([
            'success' => true,
            'data' => [
                'title' => 'How to Test for Asbestos: Professional Testing Guide',
                'meta_title' => 'How to Test for Asbestos | Professional Testing Methods & Costs',
                'meta_description' => 'Learn how to test for asbestos in your home safely. Find certified labs, understand testing costs, and get professional guidance.',
                'content' => $this->getAsbestosTestContent(),
                'related_topics' => [
                    'what-does-asbestos-look-like',
                    'asbestos-removal',
                    'health-risks'
                ]
            ]
        ]);
    }

    public function insulationLookLike()
    {
        return response()->json([
            'success' => true,
            'data' => [
                'title' => 'What Does Asbestos Insulation Look Like? Identification Guide',
                'meta_title' => 'What Does Asbestos Insulation Look Like? | Visual Guide',
                'meta_description' => 'Identify asbestos insulation in your home with our visual guide. Learn about different types and when to call professionals.',
                'content' => $this->getAsbestosInsulationContent(),
                'related_topics' => [
                    'what-does-asbestos-look-like',
                    'how-to-test-for-asbestos',
                    'asbestos-removal'
                ]
            ]
        ]);
    }

    // Blog posts API
    public function blog(Request $request)
    {
        $query = BlogPost::where('is_published', true);

        if ($request->has('category')) {
            $query->where('category', $request->category);
        }

        $posts = $query->orderBy('sort_order')
            ->orderBy('created_at', 'desc')
            ->paginate(10, ['id', 'title', 'slug', 'excerpt', 'image', 'category', 'meta_title', 'meta_description', 'created_at']);

        return response()->json([
            'success' => true,
            'data' => $posts
        ]);
    }

    public function blogPost($slug)
    {
        $post = BlogPost::where('slug', $slug)
            ->where('is_published', true)
            ->first();

        if (!$post) {
            return response()->json([
                'success' => false,
                'message' => 'Blog post not found'
            ], 404);
        }

        // Get related posts
        $relatedPosts = BlogPost::where('category', $post->category)
            ->where('id', '!=', $post->id)
            ->where('is_published', true)
            ->limit(3)
            ->get(['id', 'title', 'slug', 'excerpt', 'image']);

        return response()->json([
            'success' => true,
            'data' => [
                'post' => $post,
                'related_posts' => $relatedPosts
            ]
        ]);
    }

    private function getAsbestosContent()
    {
        return '<h2>What Is Asbestos?</h2>
        <p>Asbestos is a group of naturally occurring fibrous minerals known for their heat resistance, strength, and insulating properties. These microscopic fibers were widely used in construction and manufacturing for decades before their health risks were understood.</p>
        
        <h3>Types of Asbestos</h3>
        <ul>
        <li><strong>Chrysotile (White Asbestos)</strong> - Most common type, used in 95% of asbestos products</li>
        <li><strong>Amosite (Brown Asbestos)</strong> - Used primarily in insulation products</li>
        <li><strong>Crocidolite (Blue Asbestos)</strong> - Most dangerous type, banned earliest</li>
        <li><strong>Tremolite, Actinolite, Anthophyllite</strong> - Less common but equally dangerous</li>
        </ul>
        
        <h3>Health Risks</h3>
        <p>Asbestos exposure can cause serious diseases including mesothelioma, lung cancer, and asbestosis. These diseases often develop 20-50 years after exposure.</p>';
    }

    private function getAsbestosLookContent()
    {
        return '<h2>Visual Guide: What Does Asbestos Look Like?</h2>
        <p>Asbestos cannot be identified by sight alone - professional testing is required. However, certain materials in older buildings are more likely to contain asbestos.</p>
        
        <h3>Common Asbestos-Containing Materials</h3>
        <ul>
        <li><strong>Insulation</strong> - White, gray, or brown fibrous material</li>
        <li><strong>Floor Tiles</strong> - 9x9 inch vinyl tiles, especially from before 1980</li>
        <li><strong>Popcorn Ceilings</strong> - Textured ceilings installed before 1980</li>
        <li><strong>Siding</strong> - Cement fiber siding on older homes</li>
        <li><strong>Pipe Wrap</strong> - White corrugated material around pipes</li>
        </ul>
        
        <h3>Warning Signs</h3>
        <p>Never disturb suspected asbestos materials. If you see damaged insulation, crumbling tiles, or deteriorating materials in pre-1980 buildings, contact a professional.</p>';
    }

    private function getAsbestosBanContent()
    {
        return '<h2>Asbestos Ban Timeline in the United States</h2>
        <p>Contrary to popular belief, asbestos is not completely banned in the United States. Here\'s the actual timeline:</p>
        
        <h3>Key Dates</h3>
        <ul>
        <li><strong>1973</strong> - EPA bans spray-applied asbestos insulation</li>
        <li><strong>1978</strong> - Ban on asbestos in paint and patching compounds</li>
        <li><strong>1989</strong> - EPA attempts comprehensive ban (later overturned)</li>
        <li><strong>1991</strong> - Court overturns most of 1989 ban</li>
        <li><strong>2019</strong> - EPA evaluates existing uses under TSCA</li>
        </ul>
        
        <h3>Current Status</h3>
        <p>Some asbestos products remain legal in the US, including certain automotive parts, gaskets, and specialty industrial products.</p>';
    }

    private function getAsbestosTestContent()
    {
        return '<h2>How to Test for Asbestos Safely</h2>
        <p>Professional testing is the only way to confirm asbestos presence. Never attempt to test asbestos yourself.</p>
        
        <h3>Testing Process</h3>
        <ol>
        <li><strong>Contact a Certified Professional</strong> - Find EPA-certified asbestos inspectors</li>
        <li><strong>Sample Collection</strong> - Professional collects samples safely</li>
        <li><strong>Laboratory Analysis</strong> - Samples analyzed using polarized light microscopy</li>
        <li><strong>Results & Recommendations</strong> - Receive report with next steps</li>
        </ol>
        
        <h3>Testing Costs</h3>
        <p>Professional asbestos testing typically costs $300-$800 depending on home size and number of samples needed.</p>';
    }

    private function getAsbestosInsulationContent()
    {
        return '<h2>Identifying Asbestos Insulation</h2>
        <p>Asbestos insulation was commonly used until the late 1970s. Here\'s what to look for:</p>
        
        <h3>Common Types</h3>
        <ul>
        <li><strong>Vermiculite Insulation</strong> - Gray or brown pebble-like material</li>
        <li><strong>Blown-in Insulation</strong> - Gray or white fibrous material</li>
        <li><strong>Pipe Insulation</strong> - White corrugated wrapping around pipes</li>
        <li><strong>Boiler Insulation</strong> - Thick white or gray covering on boilers</li>
        </ul>
        
        <h3>Safety Warning</h3>
        <p>Never disturb suspected asbestos insulation. Even minor disturbance can release dangerous fibers into the air.</p>';
    }
}