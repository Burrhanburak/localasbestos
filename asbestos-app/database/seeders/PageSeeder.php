<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'title' => 'About Our Law Firm',
                'content' => '<h2>About Our Asbestos Legal Team</h2><p>Our law firm has been fighting for the rights of asbestos exposure victims for over 25 years. We understand the devastating impact that asbestos-related diseases can have on patients and their families.</p><h3>Our Experience</h3><p>We have successfully recovered over $2 billion in compensation for our clients and have handled thousands of asbestos-related cases.</p>',
                'meta_title' => 'About Our Asbestos Law Firm - Experienced Legal Representation',
                'meta_description' => 'Learn about our experienced asbestos law firm and our commitment to helping victims of asbestos exposure seek justice and compensation.',
            ],
            [
                'title' => 'Contact Us',
                'content' => '<h2>Get Legal Help Today</h2><p>If you or a loved one has been diagnosed with an asbestos-related disease, contact our experienced legal team for a free consultation.</p><h3>Free Case Evaluation</h3><p>We offer free case evaluations and work on a contingency fee basis, meaning you pay nothing unless we win your case.</p>',
                'meta_title' => 'Contact Our Asbestos Attorneys - Free Consultation',
                'meta_description' => 'Contact our experienced asbestos attorneys for a free consultation. We help victims of asbestos exposure seek compensation.',
            ],
            [
                'title' => 'Privacy Policy',
                'content' => '<h2>Privacy Policy</h2><p>This privacy policy explains how we collect, use, and protect your personal information when you visit our website or use our services.</p><h3>Information We Collect</h3><p>We may collect personal information such as your name, contact details, and medical information relevant to your case.</p>',
                'meta_title' => 'Privacy Policy - Asbestos Legal Help',
                'meta_description' => 'Read our privacy policy to understand how we protect and use your personal information.',
            ],
            [
                'title' => 'Terms of Service',
                'content' => '<h2>Terms of Service</h2><p>These terms of service govern your use of our website and legal services.</p><h3>Legal Services</h3><p>Our legal services are provided by licensed attorneys with experience in asbestos litigation.</p>',
                'meta_title' => 'Terms of Service - Asbestos Legal Help',
                'meta_description' => 'Read our terms of service for using our website and legal services.',
            ],
            [
                'title' => 'How We Can Help',
                'content' => '<h2>How We Can Help You</h2><p>Our experienced asbestos attorneys can help you understand your legal rights and pursue compensation for asbestos-related diseases.</p><h3>Types of Cases We Handle</h3><ul><li>Mesothelioma lawsuits</li><li>Lung cancer claims</li><li>Asbestosis cases</li><li>Wrongful death claims</li></ul>',
                'meta_title' => 'How We Can Help - Asbestos Legal Services',
                'meta_description' => 'Learn how our experienced asbestos attorneys can help you pursue compensation for asbestos-related diseases.',
            ],
        ];

        foreach ($pages as $pageData) {
            Page::updateOrCreate(
                ['title' => $pageData['title']],
                [
                    'slug' => Str::slug($pageData['title']),
                    'content' => $pageData['content'],
                    'meta_title' => $pageData['meta_title'],
                    'meta_description' => $pageData['meta_description'],
                    'is_published' => true,
                ]
            );
        }
    }
}