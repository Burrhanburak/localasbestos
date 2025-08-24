<?php

namespace Database\Seeders;

use App\Models\State;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class StateSeeder extends Seeder
{
    public function run(): void
    {
        $states = [
            ['name' => 'Alabama', 'abbreviation' => 'AL'],
            ['name' => 'Alaska', 'abbreviation' => 'AK'],
            ['name' => 'Arizona', 'abbreviation' => 'AZ'],
            ['name' => 'Arkansas', 'abbreviation' => 'AR'],
            ['name' => 'California', 'abbreviation' => 'CA'],
            ['name' => 'Colorado', 'abbreviation' => 'CO'],
            ['name' => 'Connecticut', 'abbreviation' => 'CT'],
            ['name' => 'Delaware', 'abbreviation' => 'DE'],
            ['name' => 'Florida', 'abbreviation' => 'FL'],
            ['name' => 'Georgia', 'abbreviation' => 'GA'],
            ['name' => 'Hawaii', 'abbreviation' => 'HI'],
            ['name' => 'Idaho', 'abbreviation' => 'ID'],
            ['name' => 'Illinois', 'abbreviation' => 'IL'],
            ['name' => 'Indiana', 'abbreviation' => 'IN'],
            ['name' => 'Iowa', 'abbreviation' => 'IA'],
            ['name' => 'Kansas', 'abbreviation' => 'KS'],
            ['name' => 'Kentucky', 'abbreviation' => 'KY'],
            ['name' => 'Louisiana', 'abbreviation' => 'LA'],
            ['name' => 'Maine', 'abbreviation' => 'ME'],
            ['name' => 'Maryland', 'abbreviation' => 'MD'],
            ['name' => 'Massachusetts', 'abbreviation' => 'MA'],
            ['name' => 'Michigan', 'abbreviation' => 'MI'],
            ['name' => 'Minnesota', 'abbreviation' => 'MN'],
            ['name' => 'Mississippi', 'abbreviation' => 'MS'],
            ['name' => 'Missouri', 'abbreviation' => 'MO'],
            ['name' => 'Montana', 'abbreviation' => 'MT'],
            ['name' => 'Nebraska', 'abbreviation' => 'NE'],
            ['name' => 'Nevada', 'abbreviation' => 'NV'],
            ['name' => 'New Hampshire', 'abbreviation' => 'NH'],
            ['name' => 'New Jersey', 'abbreviation' => 'NJ'],
            ['name' => 'New Mexico', 'abbreviation' => 'NM'],
            ['name' => 'New York', 'abbreviation' => 'NY'],
            ['name' => 'North Carolina', 'abbreviation' => 'NC'],
            ['name' => 'North Dakota', 'abbreviation' => 'ND'],
            ['name' => 'Ohio', 'abbreviation' => 'OH'],
            ['name' => 'Oklahoma', 'abbreviation' => 'OK'],
            ['name' => 'Oregon', 'abbreviation' => 'OR'],
            ['name' => 'Pennsylvania', 'abbreviation' => 'PA'],
            ['name' => 'Rhode Island', 'abbreviation' => 'RI'],
            ['name' => 'South Carolina', 'abbreviation' => 'SC'],
            ['name' => 'South Dakota', 'abbreviation' => 'SD'],
            ['name' => 'Tennessee', 'abbreviation' => 'TN'],
            ['name' => 'Texas', 'abbreviation' => 'TX'],
            ['name' => 'Utah', 'abbreviation' => 'UT'],
            ['name' => 'Vermont', 'abbreviation' => 'VT'],
            ['name' => 'Virginia', 'abbreviation' => 'VA'],
            ['name' => 'Washington', 'abbreviation' => 'WA'],
            ['name' => 'West Virginia', 'abbreviation' => 'WV'],
            ['name' => 'Wisconsin', 'abbreviation' => 'WI'],
            ['name' => 'Wyoming', 'abbreviation' => 'WY'],
        ];

        foreach ($states as $stateData) {
            $exposureSites = $this->getExposureSites($stateData['name']);
            
            State::updateOrCreate(
                ['name' => $stateData['name']],
                [
                    'slug' => Str::slug($stateData['name']),
                    'abbreviation' => $stateData['abbreviation'],
                    'content' => $this->getStateContent($stateData['name']),
                    'meta_title' => "Asbestos Exposure in {$stateData['name']} - Legal Help Available",
                    'meta_description' => "Learn about asbestos exposure sites and health risks in {$stateData['name']}. Find legal assistance for mesothelioma and asbestos-related diseases.",
                    'exposure_sites' => $exposureSites,
                    'is_published' => true,
                ]
            );
        }
    }

    private function getStateContent(string $stateName): string
    {
        return "<h2>Asbestos Exposure in {$stateName}</h2>
        
        <p>{$stateName} has a significant history of asbestos use in industrial and commercial applications, leading to numerous exposure sites throughout the state. Workers in shipyards, construction sites, power plants, and manufacturing facilities were particularly at risk.</p>

        <h3>Common Exposure Industries</h3>
        <ul>
            <li>Shipbuilding and naval facilities</li>
            <li>Construction and building materials</li>
            <li>Power generation plants</li>
            <li>Manufacturing and industrial facilities</li>
            <li>Automotive repair shops</li>
        </ul>

        <h3>Health Risks</h3>
        <p>Asbestos exposure can lead to serious health conditions including mesothelioma, lung cancer, and asbestosis. If you or a loved one worked in {$stateName} and developed an asbestos-related disease, you may be entitled to compensation.</p>

        <h3>Legal Help Available</h3>
        <p>Our experienced attorneys can help you navigate the legal process and pursue compensation for medical expenses, lost wages, and pain and suffering related to asbestos exposure in {$stateName}.</p>";
    }

    private function getExposureSites(string $stateName): array
    {
        $commonSites = [
            'Power Plants' => 'Multiple coal-fired and nuclear power facilities used asbestos-containing materials',
            'Shipyards' => 'Naval and commercial shipbuilding facilities with extensive asbestos use',
            'Steel Mills' => 'Industrial facilities using asbestos for insulation and fireproofing',
            'Chemical Plants' => 'Manufacturing facilities with asbestos in equipment and piping',
            'Hospitals' => 'Medical facilities built with asbestos-containing materials',
            'Schools' => 'Educational buildings constructed with asbestos insulation and tiles',
        ];

        // Add state-specific sites for major industrial states
        $specificSites = match ($stateName) {
            'California' => [
                'Mare Island Naval Shipyard' => 'Major naval facility with extensive asbestos use',
                'Hunters Point Naval Shipyard' => 'San Francisco shipyard with heavy asbestos contamination',
                'Richmond Shipyards' => 'WWII-era shipbuilding facility',
            ],
            'New York' => [
                'Brooklyn Navy Yard' => 'Historic naval shipbuilding facility',
                'World Trade Center' => 'Twin towers contained significant asbestos materials',
                'Con Edison Power Plants' => 'Multiple facilities throughout NYC area',
            ],
            'Pennsylvania' => [
                'Philadelphia Navy Yard' => 'Major East Coast naval facility',
                'Bethlehem Steel' => 'Large steel manufacturing complex',
                'PPG Industries' => 'Chemical and glass manufacturing facilities',
            ],
            'Texas' => [
                'Todd Shipyards' => 'Houston-area shipbuilding facility',
                'Magnolia Refinery' => 'Oil refining facility with asbestos insulation',
                'Kelly Air Force Base' => 'Military installation with aircraft maintenance',
            ],
            default => []
        };

        return array_merge($commonSites, $specificSites);
    }
}