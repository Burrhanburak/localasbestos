<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BlogPostSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            [
                'title' => 'Understanding Mesothelioma: A Comprehensive Guide',
                'category' => 'mesothelioma',
                'excerpt' => 'Learn about mesothelioma, its causes, symptoms, and treatment options in this comprehensive guide for patients and families.',
                'keywords' => ['mesothelioma', 'asbestos cancer', 'lung disease', 'treatment options'],
                'sort_order' => 1,
            ],
            [
                'title' => 'The History of Asbestos Use in American Industry',
                'category' => 'asbestos-exposure',
                'excerpt' => 'Explore the history of asbestos use in American industries and how it led to widespread health problems.',
                'keywords' => ['asbestos history', 'industrial exposure', 'workplace safety', 'health risks'],
                'sort_order' => 2,
            ],
            [
                'title' => 'Legal Rights for Asbestos Exposure Victims',
                'category' => 'legal-advice',
                'excerpt' => 'Understanding your legal rights and options if you have been exposed to asbestos and developed health problems.',
                'keywords' => ['legal rights', 'asbestos lawsuit', 'compensation', 'attorney'],
                'sort_order' => 3,
            ],
            [
                'title' => 'Top 10 Asbestos-Related Health Conditions',
                'category' => 'health-safety',
                'excerpt' => 'Learn about the most common health conditions caused by asbestos exposure and their symptoms.',
                'keywords' => ['health conditions', 'asbestos diseases', 'symptoms', 'medical care'],
                'sort_order' => 4,
            ],
            [
                'title' => 'Johns Manville: A Legacy of Asbestos Exposure',
                'category' => 'company-profiles',
                'excerpt' => 'An in-depth look at Johns Manville Corporation and its role in asbestos-related health problems.',
                'keywords' => ['Johns Manville', 'asbestos companies', 'corporate responsibility', 'litigation'],
                'sort_order' => 5,
            ],
            [
                'title' => 'Asbestos in Schools: Protecting Our Children',
                'category' => 'health-safety',
                'excerpt' => 'Understanding the risks of asbestos in school buildings and what parents need to know.',
                'keywords' => ['asbestos schools', 'children safety', 'environmental health', 'AHERA'],
                'sort_order' => 6,
            ],
            [
                'title' => 'How to Find the Right Mesothelioma Attorney',
                'category' => 'legal-advice',
                'excerpt' => 'Tips for choosing an experienced attorney to handle your asbestos-related legal case.',
                'keywords' => ['mesothelioma attorney', 'legal representation', 'choosing lawyer', 'case evaluation'],
                'sort_order' => 7,
            ],
            [
                'title' => 'Latest Research in Mesothelioma Treatment',
                'category' => 'research',
                'excerpt' => 'Recent advances in mesothelioma research and new treatment options for patients.',
                'keywords' => ['mesothelioma research', 'clinical trials', 'new treatments', 'medical advances'],
                'sort_order' => 8,
            ],
            [
                'title' => 'Asbestos Exposure in the Military',
                'category' => 'asbestos-exposure',
                'excerpt' => 'Understanding asbestos exposure risks for military veterans and available benefits.',
                'keywords' => ['military asbestos', 'veterans benefits', 'Navy exposure', 'VA claims'],
                'sort_order' => 9,
            ],
            [
                'title' => 'Secondary Asbestos Exposure: Family Risk',
                'category' => 'health-safety',
                'excerpt' => 'How family members can be exposed to asbestos through contaminated clothing and household items.',
                'keywords' => ['secondary exposure', 'family risk', 'household contamination', 'take-home exposure'],
                'sort_order' => 10,
            ],
        ];

        foreach ($posts as $index => $postData) {
            $content = $this->generateBlogContent($postData);
            
            BlogPost::updateOrCreate(
                ['title' => $postData['title']],
                [
                    'slug' => Str::slug($postData['title']),
                    'excerpt' => $postData['excerpt'],
                    'content' => $content,
                    'image' => null,
                    'category' => $postData['category'],
                    'keywords' => $postData['keywords'],
                    'meta_title' => $postData['title'] . ' - Asbestos Legal Help',
                    'meta_description' => $postData['excerpt'],
                    'sort_order' => $postData['sort_order'],
                    'is_published' => true,
                        'created_at' => now()->subDays(rand(1, 30)),
                ]
            );
        }
    }

    private function generateBlogContent(array $postData): string
    {
        $title = $postData['title'];
        $category = str_replace('-', ' ', $postData['category']);
        
        return "<h2>Introduction</h2>
        
        <p>{$postData['excerpt']} This comprehensive article will provide you with essential information about this important topic in the context of {$category}.</p>

        <h3>Key Points to Consider</h3>
        <ul>
            <li>Understanding the fundamental aspects of this topic</li>
            <li>Recognizing important warning signs and symptoms</li>
            <li>Knowing your rights and legal options</li>
            <li>Finding appropriate medical care and support</li>
            <li>Taking action to protect yourself and your family</li>
        </ul>

        <h3>Understanding the Background</h3>
        <p>The issue of asbestos exposure has affected millions of Americans over the past century. Workers in various industries were unknowingly exposed to this dangerous substance, which has led to serious health consequences decades later.</p>

        <h3>Health Implications</h3>
        <p>Asbestos exposure can lead to several serious health conditions, including:</p>
        <ul>
            <li><strong>Mesothelioma:</strong> A rare and aggressive cancer affecting the lining of the lungs, abdomen, or heart</li>
            <li><strong>Lung Cancer:</strong> Cancer that begins in the lungs, with risk significantly increased by asbestos exposure</li>
            <li><strong>Asbestosis:</strong> A chronic lung disease causing scarring and breathing difficulties</li>
            <li><strong>Pleural Disease:</strong> Various conditions affecting the lung lining</li>
        </ul>

        <h3>Legal Rights and Options</h3>
        <p>If you or a loved one has been affected by asbestos-related health issues, you may have legal rights to compensation. This can include:</p>
        <ul>
            <li>Medical expenses and ongoing treatment costs</li>
            <li>Lost wages and reduced earning capacity</li>
            <li>Pain and suffering damages</li>
            <li>Travel expenses for specialized medical care</li>
            <li>Compensation for family members</li>
        </ul>

        <h3>Taking Action</h3>
        <p>If you believe you may have been exposed to asbestos, it's important to:</p>
        <ol>
            <li><strong>Seek Medical Attention:</strong> Consult with a doctor who specializes in asbestos-related diseases</li>
            <li><strong>Document Your Exposure:</strong> Gather information about where and when you may have been exposed</li>
            <li><strong>Preserve Records:</strong> Keep employment records, medical records, and any relevant documentation</li>
            <li><strong>Contact Legal Help:</strong> Speak with an experienced asbestos attorney about your situation</li>
            <li><strong>Act Quickly:</strong> There are time limits for filing legal claims, so don't delay</li>
        </ol>

        <h3>Getting Support</h3>
        <p>Dealing with an asbestos-related health condition can be overwhelming. Consider:</p>
        <ul>
            <li>Joining support groups for patients and families</li>
            <li>Connecting with social workers who specialize in serious illnesses</li>
            <li>Seeking counseling to help cope with emotional challenges</li>
            <li>Exploring financial assistance programs</li>
        </ul>

        <h3>Conclusion</h3>
        <p>Understanding your situation and knowing your options is crucial when dealing with asbestos-related health issues. Our experienced legal team is here to help you navigate this challenging time and ensure you receive the compensation you deserve.</p>

        <p>If you have questions or need assistance, please don't hesitate to contact us for a free consultation. We're committed to fighting for the rights of asbestos exposure victims and their families.</p>";
    }
}