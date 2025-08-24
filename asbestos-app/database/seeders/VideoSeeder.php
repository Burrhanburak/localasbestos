<?php

namespace Database\Seeders;

use App\Models\Video;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class VideoSeeder extends Seeder
{
    public function run(): void
    {
        $videos = [
            [
                'title' => 'Understanding Mesothelioma: A Patient Guide',
                'description' => 'A comprehensive video guide explaining mesothelioma, its causes, symptoms, and treatment options for patients and families.',
                'category' => 'educational',
                'duration' => 15,
                'target_keywords' => ['mesothelioma', 'patient education', 'asbestos cancer'],
                'location' => 'Medical Center',
            ],
            [
                'title' => 'Mesothelioma Survivor Story: John\'s Journey',
                'description' => 'A powerful testimonial from a mesothelioma survivor sharing his experience with diagnosis, treatment, and legal action.',
                'category' => 'testimonial',
                'duration' => 8,
                'target_keywords' => ['survivor story', 'testimonial', 'mesothelioma experience'],
                'location' => 'Patient Home',
            ],
            [
                'title' => 'Legal Rights for Asbestos Exposure Victims',
                'description' => 'An attorney explains the legal rights and options available to those affected by asbestos-related diseases.',
                'category' => 'legal-advice',
                'duration' => 12,
                'target_keywords' => ['legal rights', 'asbestos lawsuit', 'attorney advice'],
                'location' => 'Law Office',
            ],
            [
                'title' => 'Asbestos in the Workplace: Recognition and Prevention',
                'description' => 'Educational video about identifying asbestos in workplace environments and safety measures for workers.',
                'category' => 'health-information',
                'duration' => 10,
                'target_keywords' => ['workplace safety', 'asbestos identification', 'prevention'],
                'location' => 'Industrial Site',
            ],
            [
                'title' => 'Latest Mesothelioma Treatment Advances',
                'description' => 'Medical experts discuss the latest advances in mesothelioma treatment and clinical trials.',
                'category' => 'educational',
                'duration' => 18,
                'target_keywords' => ['treatment advances', 'clinical trials', 'medical research'],
                'location' => 'Hospital',
            ],
            [
                'title' => 'Family Impact: Living with Mesothelioma',
                'description' => 'A family shares their experience dealing with a mesothelioma diagnosis and the importance of support systems.',
                'category' => 'testimonial',
                'duration' => 6,
                'target_keywords' => ['family support', 'caregiver experience', 'emotional impact'],
                'location' => 'Family Home',
            ],
        ];

        foreach ($videos as $videoData) {
            $content = $this->generateVideoContent($videoData);
            
            Video::updateOrCreate(
                ['title' => $videoData['title']],
                [
                    'slug' => Str::slug($videoData['title']),
                    'description' => $videoData['description'],
                    'content' => $content,
                    'vimeo_id' => null,
                    'youtube_id' => null,
                    'thumbnail_url' => null,
                    'duration' => $videoData['duration'],
                    'category' => $videoData['category'],
                    'location' => $videoData['location'],
                    'target_keywords' => $videoData['target_keywords'],
                    'meta_title' => $videoData['title'] . ' - Asbestos Legal Help',
                    'meta_description' => $videoData['description'],
                    'is_published' => true,
                ]
            );
        }
    }

    private function generateVideoContent(array $videoData): string
    {
        $title = $videoData['title'];
        $category = str_replace('-', ' ', $videoData['category']);
        
        return "<h2>Video: {$title}</h2>
        
        <p>{$videoData['description']}</p>

        <h3>Video Details</h3>
        <ul>
            <li><strong>Duration:</strong> {$videoData['duration']} minutes</li>
            <li><strong>Category:</strong> " . ucwords($category) . "</li>
            <li><strong>Location:</strong> {$videoData['location']}</li>
        </ul>

        <h3>What You'll Learn</h3>
        <p>This video provides valuable information about:</p>
        <ul>
            <li>Key facts and important details about the topic</li>
            <li>Practical advice and actionable information</li>
            <li>Expert insights from medical and legal professionals</li>
            <li>Real-world examples and case studies</li>
        </ul>

        <h3>Who Should Watch</h3>
        <p>This video is especially helpful for:</p>
        <ul>
            <li>Patients diagnosed with asbestos-related diseases</li>
            <li>Family members and caregivers</li>
            <li>Workers in at-risk industries</li>
            <li>Anyone seeking to understand their legal rights</li>
        </ul>

        <h3>Additional Resources</h3>
        <p>After watching this video, you may also want to:</p>
        <ul>
            <li>Contact our legal team for a free consultation</li>
            <li>Read related articles on our website</li>
            <li>Download our free guides and resources</li>
            <li>Join our support community</li>
        </ul>

        <p>If you have questions about the information presented in this video or need legal assistance, please don't hesitate to contact our experienced team.</p>";
    }
}