<?php

namespace Database\Seeders;

use App\Models\AsbestosProduct;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AsbestosProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Asbestos Insulation',
                'category' => 'Insulation',
                'description' => 'Thermal and acoustic insulation made with asbestos fibers for buildings and industrial applications.',
                'industries_used' => ['Construction', 'Shipbuilding', 'Power plants', 'Manufacturing'],
                'health_risks' => ['Mesothelioma', 'Lung cancer', 'Asbestosis', 'Pleural disease'],
                'banned_date' => '1989-07-12',
                'alternatives' => ['Fiberglass insulation', 'Mineral wool', 'Cellulose insulation', 'Foam insulation'],
            ],
            [
                'name' => 'Asbestos Cement Products',
                'category' => 'Construction Materials',
                'description' => 'Building materials made with cement and asbestos fibers, including pipes, shingles, and siding.',
                'industries_used' => ['Construction', 'Plumbing', 'Roofing', 'Infrastructure'],
                'health_risks' => ['Mesothelioma', 'Lung cancer', 'Asbestosis'],
                'banned_date' => '1989-07-12',
                'alternatives' => ['Fiber cement without asbestos', 'PVC pipes', 'Steel pipes', 'Vinyl siding'],
            ],
            [
                'name' => 'Asbestos Floor Tiles',
                'category' => 'Flooring',
                'description' => 'Vinyl floor tiles containing asbestos fibers for durability and fire resistance.',
                'industries_used' => ['Commercial buildings', 'Schools', 'Hospitals', 'Residential'],
                'health_risks' => ['Mesothelioma', 'Lung cancer', 'Asbestosis'],
                'banned_date' => '1980-01-01',
                'alternatives' => ['Vinyl composition tiles', 'Ceramic tiles', 'Laminate flooring', 'Hardwood flooring'],
            ],
            [
                'name' => 'Asbestos Brake Pads',
                'category' => 'Automotive',
                'description' => 'Friction materials for vehicle brakes containing asbestos for heat resistance.',
                'industries_used' => ['Automotive', 'Transportation', 'Heavy machinery', 'Aviation'],
                'health_risks' => ['Mesothelioma', 'Lung cancer', 'Asbestosis'],
                'banned_date' => '1993-01-01',
                'alternatives' => ['Ceramic brake pads', 'Semi-metallic pads', 'Organic brake pads'],
            ],
            [
                'name' => 'Asbestos Roofing Materials',
                'category' => 'Roofing',
                'description' => 'Shingles, felt, and other roofing products containing asbestos for fire resistance and durability.',
                'industries_used' => ['Construction', 'Residential', 'Commercial buildings', 'Industrial facilities'],
                'health_risks' => ['Mesothelioma', 'Lung cancer', 'Asbestosis', 'Pleural disease'],
                'banned_date' => '1989-07-12',
                'alternatives' => ['Fiberglass shingles', 'Metal roofing', 'Clay tiles', 'Synthetic materials'],
            ],
            [
                'name' => 'Asbestos Gaskets and Seals',
                'category' => 'Industrial Components',
                'description' => 'Sealing materials for pipes, flanges, and machinery containing asbestos fibers.',
                'industries_used' => ['Chemical plants', 'Oil refineries', 'Power plants', 'Marine industry'],
                'health_risks' => ['Mesothelioma', 'Lung cancer', 'Asbestosis'],
                'banned_date' => '1989-07-12',
                'alternatives' => ['Synthetic rubber gaskets', 'PTFE seals', 'Metal gaskets', 'Graphite seals'],
            ],
            [
                'name' => 'Asbestos Textiles',
                'category' => 'Protective Equipment',
                'description' => 'Fire-resistant fabrics and protective clothing made with asbestos fibers.',
                'industries_used' => ['Firefighting', 'Steel mills', 'Glass manufacturing', 'Foundries'],
                'health_risks' => ['Mesothelioma', 'Lung cancer', 'Asbestosis'],
                'banned_date' => '1973-01-01',
                'alternatives' => ['Aramid fibers', 'Carbon fiber fabrics', 'Ceramic fiber textiles', 'Nomex fabrics'],
            ],
            [
                'name' => 'Asbestos Pipe Insulation',
                'category' => 'Insulation',
                'description' => 'Thermal insulation for hot water and steam pipes containing asbestos.',
                'industries_used' => ['Plumbing', 'Heating systems', 'Industrial facilities', 'Ships'],
                'health_risks' => ['Mesothelioma', 'Lung cancer', 'Asbestosis', 'Pleural disease'],
                'banned_date' => '1989-07-12',
                'alternatives' => ['Fiberglass pipe insulation', 'Foam pipe insulation', 'Mineral wool wraps'],
            ],
            [
                'name' => 'Asbestos Ceiling Tiles',
                'category' => 'Construction Materials',
                'description' => 'Acoustic ceiling tiles containing asbestos for sound dampening and fire resistance.',
                'industries_used' => ['Commercial buildings', 'Schools', 'Offices', 'Hospitals'],
                'health_risks' => ['Mesothelioma', 'Lung cancer', 'Asbestosis'],
                'banned_date' => '1978-01-01',
                'alternatives' => ['Fiberglass ceiling tiles', 'Mineral fiber tiles', 'Metal ceiling systems'],
            ],
            [
                'name' => 'Asbestos Joint Compound',
                'category' => 'Construction Materials',
                'description' => 'Drywall finishing compound containing asbestos fibers for crack resistance.',
                'industries_used' => ['Construction', 'Drywall installation', 'Building renovation'],
                'health_risks' => ['Mesothelioma', 'Lung cancer', 'Asbestosis'],
                'banned_date' => '1977-01-01',
                'alternatives' => ['Synthetic joint compounds', 'Paper-based compounds', 'Polymer-based fillers'],
            ],
            [
                'name' => 'Asbestos Clutch Facings',
                'category' => 'Automotive',
                'description' => 'Friction materials for vehicle clutches containing asbestos for heat resistance.',
                'industries_used' => ['Automotive', 'Heavy machinery', 'Industrial equipment'],
                'health_risks' => ['Mesothelioma', 'Lung cancer', 'Asbestosis'],
                'banned_date' => '1993-01-01',
                'alternatives' => ['Organic clutch materials', 'Ceramic composites', 'Kevlar-based facings'],
            ],
            [
                'name' => 'Asbestos Boiler Insulation',
                'category' => 'Insulation',
                'description' => 'High-temperature insulation for boilers and furnaces containing asbestos.',
                'industries_used' => ['Power plants', 'Industrial facilities', 'Ships', 'Heating systems'],
                'health_risks' => ['Mesothelioma', 'Lung cancer', 'Asbestosis', 'Pleural disease'],
                'banned_date' => '1989-07-12',
                'alternatives' => ['Ceramic fiber insulation', 'Mineral wool', 'Refractory materials'],
            ],
            [
                'name' => 'Asbestos Wallboard',
                'category' => 'Construction Materials',
                'description' => 'Drywall and wallboard products containing asbestos for fire resistance.',
                'industries_used' => ['Construction', 'Residential building', 'Commercial construction'],
                'health_risks' => ['Mesothelioma', 'Lung cancer', 'Asbestosis'],
                'banned_date' => '1978-01-01',
                'alternatives' => ['Gypsum wallboard', 'Fiber cement board', 'Plaster systems'],
            ],
            [
                'name' => 'Asbestos Adhesives',
                'category' => 'Construction Materials',
                'description' => 'Glues and mastics containing asbestos used in construction and manufacturing.',
                'industries_used' => ['Construction', 'Flooring installation', 'Shipbuilding'],
                'health_risks' => ['Mesothelioma', 'Lung cancer', 'Asbestosis'],
                'banned_date' => '1989-07-12',
                'alternatives' => ['Synthetic adhesives', 'Water-based mastics', 'Epoxy adhesives'],
            ],
            [
                'name' => 'Asbestos Fireproofing Spray',
                'category' => 'Fire Protection',
                'description' => 'Spray-applied fireproofing material containing asbestos for structural steel protection.',
                'industries_used' => ['Construction', 'High-rise buildings', 'Industrial facilities'],
                'health_risks' => ['Mesothelioma', 'Lung cancer', 'Asbestosis', 'Pleural disease'],
                'banned_date' => '1973-01-01',
                'alternatives' => ['Mineral fiber sprays', 'Cementitious fireproofing', 'Intumescent coatings'],
            ],
        ];

        foreach ($products as $productData) {
            AsbestosProduct::updateOrCreate(
                ['name' => $productData['name']],
                [
                    'slug' => Str::slug($productData['name']),
                    'category' => $productData['category'],
                    'description' => $productData['description'],
                    'content' => $this->generateProductContent($productData),
                    'industries_used' => $productData['industries_used'],
                    'health_risks' => $productData['health_risks'],
                    'banned_date' => $productData['banned_date'],
                    'alternatives' => $productData['alternatives'],
                    'featured_image' => null,
                    'is_published' => true,
                ]
            );
        }
    }

    private function generateProductContent(array $productData): string
    {
        $name = $productData['name'];
        $industries = implode(', ', $productData['industries_used']);
        $healthRisks = implode(', ', $productData['health_risks']);
        $alternatives = implode(', ', array_slice($productData['alternatives'], 0, 3));
        
        return "<h2>{$name}: Understanding the Risks</h2>
        
        <p>{$productData['description']}</p>

        <h3>Industries and Applications</h3>
        <p>{$name} was widely used across multiple industries, including {$industries}. Workers in these fields faced significant exposure risks during manufacturing, installation, maintenance, and removal of these products.</p>

        <h3>Health Risks and Diseases</h3>
        <p>Exposure to {$name} can lead to serious health conditions, including:</p>
        <ul>
            " . implode("\n            ", array_map(fn($risk) => "<li>{$risk}</li>", $productData['health_risks'])) . "
        </ul>

        <p>These diseases often have long latency periods, with symptoms appearing 20-50 years after initial exposure.</p>

        <h3>Regulatory History</h3>
        <p>{$name} was banned or restricted on " . date('F j, Y', strtotime($productData['banned_date'])) . " due to health concerns. However, many buildings and products containing these materials remain in use today.</p>

        <h3>Safe Alternatives</h3>
        <p>Modern alternatives to {$name} include {$alternatives} and other materials that provide similar performance without the health risks.</p>

        <h3>Legal Rights for Victims</h3>
        <p>If you were exposed to {$name} and developed an asbestos-related disease, you may be entitled to compensation. Our legal team can help you understand your rights and pursue claims against responsible manufacturers and employers.</p>

        <h3>Current Safety Considerations</h3>
        <p>If you suspect the presence of {$name} in your home or workplace, do not attempt removal yourself. Contact certified asbestos professionals for safe testing and remediation.</p>";
    }
}