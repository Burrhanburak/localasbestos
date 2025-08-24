<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        $companies = [
            [
                'name' => 'Johns Manville Corporation',
                'description' => 'One of the largest asbestos manufacturers in the United States, producing insulation, roofing materials, and other asbestos-containing products.',
                'products_made' => ['Insulation materials', 'Roofing products', 'Pipe coverings', 'Fireproofing materials', 'Cement products'],
                'status' => 'bankrupt',
                'settlement_amount' => 2500000000,
                'lawsuit_history' => 'Filed for bankruptcy in 1982 due to asbestos litigation. Established a trust fund for victims.',
                'founded_year' => 1901,
                'headquarters' => 'Denver, Colorado',
            ],
            [
                'name' => 'W.R. Grace & Company',
                'description' => 'Chemical company that operated vermiculite mines in Libby, Montana, contaminating the town with asbestos.',
                'products_made' => ['Vermiculite insulation', 'Chemical products', 'Construction materials', 'Industrial materials'],
                'status' => 'active',
                'settlement_amount' => 250000000,
                'lawsuit_history' => 'Faced criminal charges and civil lawsuits related to Libby contamination.',
                'founded_year' => 1854,
                'headquarters' => 'Columbia, Maryland',
            ],
            [
                'name' => 'Owens Corning',
                'description' => 'Building materials company that manufactured asbestos-containing insulation and other construction products.',
                'products_made' => ['Fiberglass insulation', 'Roofing materials', 'Composite materials', 'Asbestos insulation'],
                'status' => 'active',
                'settlement_amount' => 5000000000,
                'lawsuit_history' => 'Filed for bankruptcy in 2000, established asbestos trust fund.',
                'founded_year' => 1938,
                'headquarters' => 'Toledo, Ohio',
            ],
            [
                'name' => 'USG Corporation',
                'description' => 'Building materials manufacturer that produced asbestos-containing wallboard, joint compounds, and other construction materials.',
                'products_made' => ['Drywall', 'Joint compounds', 'Ceiling tiles', 'Insulation products'],
                'status' => 'active',
                'settlement_amount' => 3900000000,
                'lawsuit_history' => 'Filed for bankruptcy in 2001, emerged in 2006 with asbestos trust.',
                'founded_year' => 1901,
                'headquarters' => 'Chicago, Illinois',
            ],
            [
                'name' => 'Armstrong World Industries',
                'description' => 'Flooring and ceiling manufacturer that produced asbestos-containing floor tiles, adhesives, and ceiling products.',
                'products_made' => ['Floor tiles', 'Ceiling tiles', 'Adhesives', 'Insulation materials'],
                'status' => 'active',
                'settlement_amount' => 2000000000,
                'lawsuit_history' => 'Established asbestos trust fund to compensate victims.',
                'founded_year' => 1860,
                'headquarters' => 'Lancaster, Pennsylvania',
            ],
            [
                'name' => 'Celotex Corporation',
                'description' => 'Building materials company that manufactured asbestos insulation, ceiling tiles, and other construction products.',
                'products_made' => ['Insulation materials', 'Ceiling tiles', 'Wall panels', 'Roofing materials'],
                'status' => 'acquired',
                'settlement_amount' => 1400000000,
                'lawsuit_history' => 'Subject of numerous lawsuits, assets acquired by other companies.',
                'founded_year' => 1921,
                'headquarters' => 'Tampa, Florida',
            ],
            [
                'name' => 'Raybestos-Manhattan',
                'description' => 'Automotive parts manufacturer that produced asbestos brake pads, clutches, and gaskets.',
                'products_made' => ['Brake pads', 'Clutch facings', 'Gaskets', 'Industrial friction materials'],
                'status' => 'dissolved',
                'settlement_amount' => 750000000,
                'lawsuit_history' => 'Faced extensive litigation, company dissolved and assets transferred.',
                'founded_year' => 1906,
                'headquarters' => 'Bridgeport, Connecticut',
            ],
            [
                'name' => 'Pittsburgh Corning Corporation',
                'description' => 'Joint venture that manufactured asbestos-containing glass block and insulation materials.',
                'products_made' => ['Glass block', 'Insulation materials', 'Refractory products', 'Industrial materials'],
                'status' => 'bankrupt',
                'settlement_amount' => 2000000000,
                'lawsuit_history' => 'Filed for bankruptcy in 2000, established trust fund for claimants.',
                'founded_year' => 1937,
                'headquarters' => 'Pittsburgh, Pennsylvania',
            ],
            [
                'name' => 'Pfizer Inc.',
                'description' => 'Pharmaceutical company that acquired Quigley Company, which manufactured asbestos-containing products.',
                'products_made' => ['Pharmaceuticals', 'Asbestos talc products', 'Medical supplies'],
                'status' => 'active',
                'settlement_amount' => 430000000,
                'lawsuit_history' => 'Settled talc-related asbestos lawsuits through acquired subsidiary.',
                'founded_year' => 1849,
                'headquarters' => 'New York, New York',
            ],
            [
                'name' => 'Babcock & Wilcox',
                'description' => 'Industrial equipment manufacturer that used asbestos in boilers, power plant equipment, and marine applications.',
                'products_made' => ['Boilers', 'Power plant equipment', 'Marine boilers', 'Industrial machinery'],
                'status' => 'active',
                'settlement_amount' => 1200000000,
                'lawsuit_history' => 'Spun off asbestos liabilities to separate entity, settled numerous claims.',
                'founded_year' => 1867,
                'headquarters' => 'Akron, Ohio',
            ],
            [
                'name' => 'Crane Company',
                'description' => 'Industrial manufacturer that produced asbestos-containing valves, pumps, and insulation materials.',
                'products_made' => ['Valves', 'Pumps', 'Pipe fittings', 'Insulation materials'],
                'status' => 'active',
                'settlement_amount' => 900000000,
                'lawsuit_history' => 'Ongoing litigation, established settlement funds for asbestos claims.',
                'founded_year' => 1855,
                'headquarters' => 'Stamford, Connecticut',
            ],
            [
                'name' => 'Foster Wheeler Corporation',
                'description' => 'Engineering and construction company that used asbestos in power plants and industrial facilities.',
                'products_made' => ['Power plant equipment', 'Industrial boilers', 'Engineering services', 'Construction materials'],
                'status' => 'acquired',
                'settlement_amount' => 540000000,
                'lawsuit_history' => 'Settled asbestos claims, later acquired by other companies.',
                'founded_year' => 1927,
                'headquarters' => 'Clinton, New Jersey',
            ],
            [
                'name' => 'Garlock Sealing Technologies',
                'description' => 'Manufacturer of gaskets and sealing products containing asbestos for industrial applications.',
                'products_made' => ['Gaskets', 'Sealing products', 'Packing materials', 'Industrial seals'],
                'status' => 'bankrupt',
                'settlement_amount' => 1340000000,
                'lawsuit_history' => 'Filed for bankruptcy in 2010, established asbestos trust fund.',
                'founded_year' => 1887,
                'headquarters' => 'Palmyra, New York',
            ],
            [
                'name' => 'Metropolitan Life Insurance Company',
                'description' => 'Insurance company that owned buildings with asbestos materials and faced occupational exposure claims.',
                'products_made' => ['Insurance services', 'Real estate', 'Financial services'],
                'status' => 'active',
                'settlement_amount' => 150000000,
                'lawsuit_history' => 'Settled claims related to asbestos exposure in company buildings.',
                'founded_year' => 1868,
                'headquarters' => 'New York, New York',
            ],
            [
                'name' => 'Combustion Engineering',
                'description' => 'Power equipment manufacturer that used asbestos in boilers and nuclear plant components.',
                'products_made' => ['Boilers', 'Nuclear equipment', 'Power plant components', 'Industrial machinery'],
                'status' => 'acquired',
                'settlement_amount' => 1200000000,
                'lawsuit_history' => 'Acquired by ABB, settled extensive asbestos litigation.',
                'founded_year' => 1912,
                'headquarters' => 'Stamford, Connecticut',
            ],
        ];

        foreach ($companies as $companyData) {
            Company::updateOrCreate(
                ['name' => $companyData['name']],
                [
                    'slug' => Str::slug($companyData['name']),
                    'description' => $companyData['description'],
                    'content' => $this->generateCompanyContent($companyData),
                    'products_made' => $companyData['products_made'],
                    'status' => $companyData['status'],
                    'settlement_amount' => $companyData['settlement_amount'],
                    'lawsuit_history' => $companyData['lawsuit_history'],
                    'founded_year' => $companyData['founded_year'],
                    'headquarters' => $companyData['headquarters'],
                    'is_published' => true,
                ]
            );
        }
    }

    private function generateCompanyContent(array $companyData): string
    {
        $name = $companyData['name'];
        $products = implode(', ', array_slice($companyData['products_made'], 0, 3));
        
        return "<h2>{$name} and Asbestos Exposure</h2>
        
        <p>{$companyData['description']}</p>

        <h3>Asbestos Products Manufactured</h3>
        <p>{$name} was responsible for manufacturing and distributing various asbestos-containing products, including {$products} and other materials that put workers and consumers at risk of exposure.</p>

        <ul>
            " . implode("\n            ", array_map(fn($product) => "<li>{$product}</li>", $companyData['products_made'])) . "
        </ul>

        <h3>Worker Exposure Risks</h3>
        <p>Employees who worked at {$name} facilities, as well as workers who used their products, were at significant risk of asbestos exposure. This includes:</p>
        <ul>
            <li>Manufacturing workers</li>
            <li>Construction workers</li>
            <li>Maintenance personnel</li>
            <li>Installation contractors</li>
            <li>End-users of asbestos products</li>
        </ul>

        <h3>Legal History and Settlements</h3>
        <p>{$companyData['lawsuit_history']}</p>
        
        <p>Settlement Amount: $" . number_format($companyData['settlement_amount']) . "</p>
        <p>Company Status: " . ucwords(str_replace('_', ' ', $companyData['status'])) . "</p>

        <h3>Seeking Compensation</h3>
        <p>If you or a loved one worked for {$name} or used their asbestos-containing products and developed mesothelioma, lung cancer, or another asbestos-related disease, you may be entitled to compensation. Our experienced attorneys can help you understand your legal options and pursue the compensation you deserve.</p>";
    }
}