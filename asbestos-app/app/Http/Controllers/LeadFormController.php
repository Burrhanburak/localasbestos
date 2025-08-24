<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\City;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LeadFormController extends Controller
{
    public function create(Request $request): View
    {
        $citySlug = $request->query('city');
        $city = $citySlug ? City::where('slug', $citySlug)->first() : null;
        $states = State::orderBy('name')->get();
        
        return view('lead-form', compact('city', 'states'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'message' => ['nullable', 'string'],
            'state' => ['required', 'string'],
            'city' => ['required', 'string'],
            'zip_code' => ['nullable', 'string', 'max:10'],
            'address' => ['nullable', 'string'],
            'country' => ['nullable', 'string', 'max:255'],
            'guide_type' => ['nullable', 'string'],
            'source' => ['nullable', 'string'],
            'device' => ['nullable', 'string'],
            'browser' => ['nullable', 'string'],
            
            // Asbestos specific fields
            'diagnosis_year' => ['nullable', 'integer', 'min:1900', 'max:' . date('Y')],
            'work_city' => ['nullable', 'string', 'max:255'],
            'exposure_type' => ['nullable', 'string', 'max:255'],
            'current_condition' => ['nullable', 'string'],
            'high_intent' => ['nullable', 'boolean'],
            'urgent_help_requested' => ['nullable', 'boolean'], // "Acil yardım istiyorum" checkbox
        ]);

        // Get IP address
        $validated['ip_address'] = $request->ip();
        
        // Set default values
        $validated['country'] = $validated['country'] ?? 'USA';
        $validated['source'] = $validated['source'] ?? 'website';
        
        // Auto-detect high intent based on form data
        $urgentHelpRequested = $request->boolean('urgent_help_requested');
        $highIntent = $request->boolean('high_intent');
        
        // Set urgent help requested flag
        $validated['urgent_help_requested'] = $urgentHelpRequested;
        
        // Determine badge type and high intent status
        if ($urgentHelpRequested || $highIntent || $this->detectHighIntent($validated)) {
            $validated['high_intent'] = true;
            $validated['badge_type'] = 'high_intent';
        } else {
            $validated['high_intent'] = false;
            $validated['badge_type'] = 'basic';
        }
        
        // Admin can manually upgrade to pre_qualified or exclusive later

        Lead::create($validated);

        return redirect()->back()->with('success', 'Bilgileriniz başarıyla gönderildi. Kalifiye bir avukat yakında sizinle iletişime geçecektir.');
    }

    public function getCitiesByState(Request $request)
    {
        $stateName = $request->get('state');
        $state = State::where('name', $stateName)->first();
        
        if (!$state) {
            return response()->json([]);
        }

        $cities = City::where('state_id', $state->id)
            ->orderBy('name')
            ->pluck('name', 'name');

        return response()->json($cities);
    }

    private function detectHighIntent(array $validated): bool
    {
        // Detect high intent based on form content
        $highIntentKeywords = [
            'urgent', 'emergency', 'acil', 'hemen', 'asap', 'immediately',
            'dying', 'terminal', 'critical', 'severe', 'help me', 'yard', 
            'acil yardım', 'acele', 'şimdi', 'derhal', 'kritik', 'ölümcül',
            'son durum', 'kötü durum', 'ağır', 'ciddi'
        ];
        
        // Check in message and current_condition fields
        $textFields = [
            $validated['message'] ?? '',
            $validated['current_condition'] ?? ''
        ];
        
        foreach ($textFields as $text) {
            $lowerText = strtolower($text);
            foreach ($highIntentKeywords as $keyword) {
                if (strpos($lowerText, strtolower($keyword)) !== false) {
                    return true;
                }
            }
        }
        
        // Check if diagnosis year is recent (within last 2 years)
        if (isset($validated['diagnosis_year']) && 
            $validated['diagnosis_year'] >= (date('Y') - 2)) {
            return true;
        }
        
        // Check for specific guide types that indicate urgency
        $urgentGuideTypes = ['mesothelioma', 'compensation'];
        if (isset($validated['guide_type']) && 
            in_array($validated['guide_type'], $urgentGuideTypes)) {
            return true;
        }
        
        return false;
    }

    /**
     * Get badge system information for display
     */
    public function getBadgeInfo()
    {
        return [
            'basic' => [
                'emoji' => '⚪',
                'name' => 'Basic', 
                'description' => 'Standard lead submission',
                'pricing' => 'Standard price',
                'price_multiplier' => 1.0
            ],
            'pre_qualified' => [
                'emoji' => '🟡',
                'name' => 'Pre-qualified',
                'description' => 'Pre-screened, information verified',
                'pricing' => '+30% price',
                'price_multiplier' => 1.3
            ],
            'high_intent' => [
                'emoji' => '🔴',
                'name' => 'High-Intent',
                'description' => 'Urgent help requested by client',
                'pricing' => '+50% price',
                'price_multiplier' => 1.5
            ],
            'exclusive' => [
                'emoji' => '🟢',
                'name' => 'Exclusive',
                'description' => 'Sold exclusively to one attorney',
                'pricing' => '+100% price',
                'price_multiplier' => 2.0
            ]
        ];
    }
}