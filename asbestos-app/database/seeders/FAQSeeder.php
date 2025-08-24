<?php

namespace Database\Seeders;

use App\Models\FAQ;
use Illuminate\Database\Seeder;

class FAQSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            [
                'question' => 'What is mesothelioma?',
                'answer' => '<p>Mesothelioma is a rare and aggressive cancer that develops in the lining of the lungs, abdomen, or heart. It is almost exclusively caused by exposure to asbestos fibers. The disease has a long latency period, often not appearing until 20-50 years after the initial exposure.</p>',
                'category' => 'mesothelioma',
                'keywords' => ['mesothelioma', 'asbestos cancer', 'lung cancer'],
                'sort_order' => 1,
            ],
            [
                'question' => 'How do I know if I was exposed to asbestos?',
                'answer' => '<p>Asbestos exposure typically occurred in workplaces before the 1980s. Common exposure sites include shipyards, construction sites, power plants, steel mills, and buildings with asbestos-containing materials. If you worked in these industries or lived near industrial sites, you may have been exposed.</p>',
                'category' => 'asbestos-exposure',
                'keywords' => ['asbestos exposure', 'workplace exposure', 'occupational hazards'],
                'sort_order' => 2,
            ],
            [
                'question' => 'What are the symptoms of asbestos-related diseases?',
                'answer' => '<p>Common symptoms include shortness of breath, persistent cough, chest pain, fatigue, and weight loss. These symptoms often don\'t appear until decades after exposure. If you have these symptoms and a history of asbestos exposure, see a doctor immediately.</p>',
                'category' => 'health-risks',
                'keywords' => ['symptoms', 'health risks', 'medical signs'],
                'sort_order' => 3,
            ],
            [
                'question' => 'Can I sue for asbestos exposure?',
                'answer' => '<p>Yes, if you developed an asbestos-related disease due to occupational or environmental exposure, you may be able to file a lawsuit against responsible parties. This includes employers, manufacturers, and property owners who failed to protect people from asbestos exposure.</p>',
                'category' => 'legal-process',
                'keywords' => ['lawsuit', 'legal rights', 'compensation'],
                'sort_order' => 4,
            ],
            [
                'question' => 'How much compensation can I receive?',
                'answer' => '<p>Compensation varies based on factors such as the severity of your illness, medical expenses, lost wages, and pain and suffering. Settlements and verdicts can range from hundreds of thousands to millions of dollars. An experienced attorney can help evaluate your case.</p>',
                'category' => 'compensation',
                'keywords' => ['compensation', 'settlement', 'damages'],
                'sort_order' => 5,
            ],
            [
                'question' => 'How long do I have to file a lawsuit?',
                'answer' => '<p>Each state has different statutes of limitations for asbestos cases, typically ranging from 1-6 years from the date of diagnosis or discovery. It\'s important to contact an attorney as soon as possible to ensure you don\'t miss important deadlines.</p>',
                'category' => 'legal-process',
                'keywords' => ['statute of limitations', 'deadlines', 'filing lawsuit'],
                'sort_order' => 6,
            ],
            [
                'question' => 'What if the company I worked for is out of business?',
                'answer' => '<p>Many companies that used asbestos have established bankruptcy trusts specifically to compensate victims. Even if a company is no longer in business, you may still be able to receive compensation through these trust funds or from other responsible parties.</p>',
                'category' => 'legal-process',
                'keywords' => ['bankruptcy trusts', 'closed companies', 'trust funds'],
                'sort_order' => 7,
            ],
            [
                'question' => 'Do I need to pay attorney fees upfront?',
                'answer' => '<p>No, most asbestos attorneys work on a contingency fee basis, meaning you don\'t pay unless they win your case. The attorney fee is typically a percentage of the settlement or verdict. Initial consultations are usually free.</p>',
                'category' => 'legal-process',
                'keywords' => ['attorney fees', 'contingency fee', 'legal costs'],
                'sort_order' => 8,
            ],
            [
                'question' => 'Can family members file a claim?',
                'answer' => '<p>Yes, family members may be able to file claims for secondary exposure (exposure through contaminated clothing) or wrongful death claims if a loved one died from an asbestos-related disease. Spouses and children are most commonly affected by secondary exposure.</p>',
                'category' => 'legal-process',
                'keywords' => ['family claims', 'secondary exposure', 'wrongful death'],
                'sort_order' => 9,
            ],
            [
                'question' => 'What treatment options are available for mesothelioma?',
                'answer' => '<p>Treatment options include surgery, chemotherapy, radiation therapy, and immunotherapy. The best treatment plan depends on the type and stage of mesothelioma. Many patients also participate in clinical trials for new treatments. It\'s important to work with specialists experienced in treating mesothelioma.</p>',
                'category' => 'treatment',
                'keywords' => ['treatment options', 'medical care', 'therapy'],
                'sort_order' => 10,
            ],
        ];

        foreach ($faqs as $faqData) {
            FAQ::updateOrCreate(
                ['question' => $faqData['question']],
                [
                    'answer' => $faqData['answer'],
                    'category' => $faqData['category'],
                    'keywords' => $faqData['keywords'],
                    'sort_order' => $faqData['sort_order'],
                    'is_published' => true,
                    ]
            );
        }
    }
}