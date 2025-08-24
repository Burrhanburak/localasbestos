<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\State;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $cities = [
            'California' => ['Los Angeles', 'San Francisco', 'San Diego', 'Sacramento', 'Oakland', 'Fresno', 'Long Beach', 'Anaheim'],
            'Texas' => ['Houston', 'Dallas', 'San Antonio', 'Austin', 'Fort Worth', 'El Paso', 'Arlington', 'Corpus Christi'],
            'Florida' => ['Miami', 'Tampa', 'Orlando', 'Jacksonville', 'St. Petersburg', 'Hialeah', 'Tallahassee', 'Fort Lauderdale'],
            'New York' => ['New York City', 'Buffalo', 'Rochester', 'Yonkers', 'Syracuse', 'Albany', 'New Rochelle', 'Mount Vernon'],
            'Pennsylvania' => ['Philadelphia', 'Pittsburgh', 'Allentown', 'Erie', 'Reading', 'Scranton', 'Bethlehem', 'Lancaster'],
            'Illinois' => ['Chicago', 'Aurora', 'Springfield', 'Peoria', 'Naperville', 'Rockford', 'Joliet', 'Elgin'],
            'Ohio' => ['Columbus', 'Cleveland', 'Cincinnati', 'Toledo', 'Akron', 'Dayton', 'Parma', 'Canton'],
            'Georgia' => ['Atlanta', 'Augusta', 'Columbus', 'Savannah', 'Athens', 'Sandy Springs', 'Roswell', 'Macon'],
            'North Carolina' => ['Charlotte', 'Raleigh', 'Greensboro', 'Durham', 'Winston-Salem', 'Fayetteville', 'Cary', 'Wilmington'],
            'Michigan' => ['Detroit', 'Grand Rapids', 'Warren', 'Sterling Heights', 'Lansing', 'Ann Arbor', 'Flint', 'Dearborn'],
            'New Jersey' => ['Newark', 'Jersey City', 'Paterson', 'Elizabeth', 'Edison', 'Woodbridge', 'Lakewood', 'Toms River'],
            'Virginia' => ['Virginia Beach', 'Norfolk', 'Chesapeake', 'Richmond', 'Newport News', 'Alexandria', 'Hampton', 'Portsmouth'],
            'Washington' => ['Seattle', 'Spokane', 'Tacoma', 'Vancouver', 'Bellevue', 'Kent', 'Everett', 'Renton'],
            'Arizona' => ['Phoenix', 'Tucson', 'Mesa', 'Chandler', 'Scottsdale', 'Glendale', 'Gilbert', 'Tempe'],
            'Massachusetts' => ['Boston', 'Worcester', 'Springfield', 'Lowell', 'Cambridge', 'New Bedford', 'Brockton', 'Quincy'],
            'Tennessee' => ['Memphis', 'Nashville', 'Knoxville', 'Chattanooga', 'Clarksville', 'Murfreesboro', 'Jackson', 'Johnson City'],
            'Indiana' => ['Indianapolis', 'Fort Wayne', 'Evansville', 'South Bend', 'Carmel', 'Fishers', 'Bloomington', 'Hammond'],
            'Missouri' => ['Kansas City', 'St. Louis', 'Springfield', 'Independence', 'Columbia', 'Lee\'s Summit', 'O\'Fallon', 'St. Joseph'],
            'Maryland' => ['Baltimore', 'Frederick', 'Rockville', 'Gaithersburg', 'Bowie', 'Hagerstown', 'Annapolis', 'College Park'],
            'Wisconsin' => ['Milwaukee', 'Madison', 'Green Bay', 'Kenosha', 'Racine', 'Appleton', 'Waukesha', 'Oshkosh'],
            'Colorado' => ['Denver', 'Colorado Springs', 'Aurora', 'Fort Collins', 'Lakewood', 'Thornton', 'Arvada', 'Westminster'],
            'Minnesota' => ['Minneapolis', 'St. Paul', 'Rochester', 'Duluth', 'Bloomington', 'Brooklyn Park', 'Plymouth', 'St. Cloud'],
            'South Carolina' => ['Charleston', 'Columbia', 'North Charleston', 'Mount Pleasant', 'Rock Hill', 'Greenville', 'Summerville', 'Sumter'],
            'Alabama' => ['Birmingham', 'Montgomery', 'Mobile', 'Huntsville', 'Tuscaloosa', 'Hoover', 'Dothan', 'Auburn'],
            'Louisiana' => ['New Orleans', 'Baton Rouge', 'Shreveport', 'Metairie', 'Lafayette', 'Lake Charles', 'Kenner', 'Bossier City'],
            'Kentucky' => ['Louisville', 'Lexington', 'Bowling Green', 'Owensboro', 'Covington', 'Richmond', 'Georgetown', 'Florence'],
            'Oregon' => ['Portland', 'Salem', 'Eugene', 'Gresham', 'Hillsboro', 'Bend', 'Beaverton', 'Medford'],
            'Oklahoma' => ['Oklahoma City', 'Tulsa', 'Norman', 'Broken Arrow', 'Lawton', 'Edmond', 'Moore', 'Midwest City'],
            'Connecticut' => ['Bridgeport', 'New Haven', 'Hartford', 'Stamford', 'Waterbury', 'Norwalk', 'Danbury', 'New Britain'],
            'Arkansas' => ['Little Rock', 'Fayetteville', 'Fort Smith', 'Springdale', 'Jonesboro', 'North Little Rock', 'Conway', 'Rogers'],
        ];

        foreach ($cities as $stateName => $cityNames) {
            $state = State::where('name', $stateName)->first();
            
            if (!$state) {
                continue;
            }

            foreach ($cityNames as $cityName) {
                $exposureSites = $this->getCityExposureSites($cityName, $stateName);
                
                City::updateOrCreate(
                    ['name' => $cityName, 'state_id' => $state->id],
                    [
                        'slug' => Str::slug($cityName),
                        'content' => $this->getCityContent($cityName, $stateName),
                        'meta_title' => "Asbestos Exposure in {$cityName}, {$stateName} - Legal Help Available",
                        'meta_description' => "Learn about asbestos exposure sites and health risks in {$cityName}, {$stateName}. Find legal assistance for mesothelioma and asbestos-related diseases.",
                        'exposure_sites' => $exposureSites,
                        'is_published' => true,
                    ]
                );
            }
        }
    }

    private function getCityContent(string $cityName, string $stateName): string
    {
        return "<h2>Asbestos Exposure in {$cityName}, {$stateName}</h2>
        
        <p>{$cityName} has a documented history of asbestos use across various industries, putting workers and residents at risk of exposure. The city's industrial heritage includes numerous facilities that utilized asbestos-containing materials for insulation, fireproofing, and construction.</p>

        <h3>Industries at Risk in {$cityName}</h3>
        <ul>
            <li>Manufacturing and industrial facilities</li>
            <li>Construction and renovation projects</li>
            <li>Power generation and utilities</li>
            <li>Transportation and automotive</li>
            <li>Public buildings and schools</li>
            <li>Healthcare facilities</li>
        </ul>

        <h3>Common Exposure Locations</h3>
        <p>Workers in {$cityName} were exposed to asbestos in factories, construction sites, power plants, and public buildings. Many buildings constructed before 1980 contained asbestos materials that posed risks during renovation or demolition.</p>

        <h3>Health Impact</h3>
        <p>Residents and workers in {$cityName} who were exposed to asbestos may develop serious health conditions decades later, including mesothelioma, lung cancer, and asbestosis. Early detection and legal action are crucial for those affected.</p>

        <h3>Seeking Compensation</h3>
        <p>If you or a family member worked in {$cityName} and developed an asbestos-related disease, you may be entitled to compensation. Our legal team can help you understand your rights and pursue claims against responsible parties.</p>";
    }

    private function getCityExposureSites(string $cityName, string $stateName): array
    {
        $commonSites = [
            'Public Schools' => 'Educational buildings constructed with asbestos materials',
            'Hospitals' => 'Medical facilities with asbestos insulation and flooring',
            'Government Buildings' => 'Municipal and federal buildings containing asbestos',
            'Apartment Buildings' => 'Multi-family housing with asbestos materials',
            'Commercial Buildings' => 'Office buildings and retail spaces with asbestos components',
        ];

        // Add city-specific major exposure sites
        $specificSites = match ($cityName) {
            'New York City' => [
                'World Trade Center' => 'Twin towers and surrounding buildings with extensive asbestos',
                'Brooklyn Navy Yard' => 'Naval shipbuilding facility with heavy asbestos use',
                'Con Edison Plants' => 'Power generation facilities throughout the city',
                'Subway System' => 'Underground transportation system with asbestos materials',
            ],
            'Los Angeles' => [
                'Todd Shipyards' => 'San Pedro shipbuilding and repair facility',
                'General Motors Plant' => 'Van Nuys automotive manufacturing facility',
                'Lockheed Aircraft' => 'Burbank aircraft manufacturing plant',
                'Kaiser Steel Mill' => 'Fontana steel production facility',
            ],
            'Chicago' => [
                'Republic Steel' => 'South Chicago steel manufacturing plant',
                'Ford Motor Company' => 'Chicago Assembly Plant',
                'Commonwealth Edison' => 'Multiple power plants throughout the city',
                'Pullman Company' => 'Railroad car manufacturing facility',
            ],
            'Philadelphia' => [
                'Philadelphia Navy Yard' => 'Major naval shipbuilding facility',
                'Budd Company' => 'Automotive and rail car manufacturer',
                'Baldwin Locomotive Works' => 'Railroad locomotive manufacturing',
                'Sun Oil Refinery' => 'Petroleum refining facility',
            ],
            'Detroit' => [
                'Ford Rouge Plant' => 'Major automotive manufacturing complex',
                'General Motors Factories' => 'Multiple automotive plants throughout the city',
                'Chrysler Plants' => 'Automotive manufacturing facilities',
                'Detroit Edison' => 'Power generation facilities',
            ],
            'Houston' => [
                'Todd Shipyards' => 'Ship construction and repair facility',
                'Shell Oil Refinery' => 'Petroleum refining and chemical processing',
                'Armco Steel' => 'Steel manufacturing facility',
                'Brown Shipbuilding' => 'WWII-era shipyard',
            ],
            'Pittsburgh' => [
                'Bethlehem Steel' => 'Major steel production facility',
                'U.S. Steel' => 'Homestead Works and other facilities',
                'Westinghouse Electric' => 'Electrical equipment manufacturing',
                'PPG Industries' => 'Glass and chemical manufacturing',
            ],
            'Seattle' => [
                'Boeing Plants' => 'Aircraft manufacturing facilities',
                'Todd Shipyards' => 'Naval and commercial shipbuilding',
                'Puget Sound Naval Shipyard' => 'Military shipyard in nearby Bremerton',
                'Seattle City Light' => 'Municipal power generation facilities',
            ],
            'San Francisco' => [
                'Hunters Point Shipyard' => 'Naval shipbuilding facility',
                'Mare Island Naval Shipyard' => 'Major naval facility across the bay',
                'Pacific Gas & Electric' => 'Power generation facilities',
                'Bethlehem Steel Shipyard' => 'Shipbuilding and repair facility',
            ],
            'Boston' => [
                'Boston Navy Yard' => 'Charlestown naval facility',
                'General Electric' => 'Lynn manufacturing plant',
                'Fore River Shipyard' => 'Quincy shipbuilding facility',
                'Boston Edison' => 'Power generation facilities',
            ],
            default => [
                'Industrial District' => 'Manufacturing and processing facilities in the city',
                'Railroad Facilities' => 'Train yards and maintenance shops',
                'Municipal Buildings' => 'City-owned buildings and facilities',
            ]
        };

        return array_merge($commonSites, $specificSites);
    }
}