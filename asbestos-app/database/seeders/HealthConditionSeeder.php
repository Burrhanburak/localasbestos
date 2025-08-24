<?php

namespace Database\Seeders;

use App\Models\HealthCondition;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class HealthConditionSeeder extends Seeder
{
    public function run(): void
    {
        $conditions = [
            [
                'name' => 'Mesothelioma',
                'description' => 'A rare and aggressive cancer that develops in the lining of the lungs, abdomen, or heart, almost exclusively caused by asbestos exposure.',
                'symptoms' => ['Shortness of breath', 'Chest pain', 'Persistent cough', 'Fatigue', 'Weight loss', 'Abdominal swelling', 'Fluid buildup'],
                'causes' => ['Asbestos exposure', 'Occupational exposure', 'Secondary exposure', 'Environmental exposure'],
                'treatment_options' => ['Surgery', 'Chemotherapy', 'Radiation therapy', 'Immunotherapy', 'Palliative care', 'Clinical trials'],
                'prognosis' => 'Poor, with median survival of 12-21 months depending on type and stage',
                'latency_period' => '20-50 years',
            ],
            [
                'name' => 'Lung Cancer',
                'description' => 'Cancer that begins in the lungs, with asbestos exposure significantly increasing the risk, especially in combination with smoking.',
                'symptoms' => ['Persistent cough', 'Coughing up blood', 'Shortness of breath', 'Chest pain', 'Hoarseness', 'Weight loss', 'Fatigue'],
                'causes' => ['Asbestos exposure', 'Smoking', 'Combined asbestos and smoking exposure', 'Occupational exposure'],
                'treatment_options' => ['Surgery', 'Chemotherapy', 'Radiation therapy', 'Targeted therapy', 'Immunotherapy', 'Palliative care'],
                'prognosis' => 'Varies by stage and type, 5-year survival rate ranges from 15-60%',
                'latency_period' => '15-35 years',
            ],
            [
                'name' => 'Asbestosis',
                'description' => 'A chronic lung disease caused by inhaling asbestos fibers, leading to lung scarring and breathing difficulties.',
                'symptoms' => ['Shortness of breath', 'Persistent dry cough', 'Chest tightness', 'Clubbed fingertips', 'Loss of appetite', 'Crackling sound when breathing'],
                'causes' => ['Prolonged asbestos exposure', 'Occupational exposure', 'High-dose exposure'],
                'treatment_options' => ['Oxygen therapy', 'Bronchodilators', 'Pulmonary rehabilitation', 'Lung transplant', 'Symptom management'],
                'prognosis' => 'Progressive disease, symptoms worsen over time, no cure available',
                'latency_period' => '10-40 years',
            ],
            [
                'name' => 'Pleural Disease',
                'description' => 'Various conditions affecting the pleura (lung lining) caused by asbestos exposure, including pleural plaques and effusions.',
                'symptoms' => ['Chest pain', 'Shortness of breath', 'Reduced lung function', 'Fluid buildup', 'Breathing difficulties'],
                'causes' => ['Asbestos exposure', 'Occupational exposure', 'Environmental exposure'],
                'treatment_options' => ['Monitoring', 'Drainage of fluid', 'Pleurodesis', 'Pain management', 'Breathing exercises'],
                'prognosis' => 'Generally non-malignant but can progress to more serious conditions',
                'latency_period' => '10-30 years',
            ],
            [
                'name' => 'Pleural Plaques',
                'description' => 'Areas of thickened tissue on the pleura, often the first sign of asbestos exposure but typically benign.',
                'symptoms' => ['Usually asymptomatic', 'Mild chest discomfort', 'Slight reduction in lung function'],
                'causes' => ['Asbestos exposure', 'Occupational exposure', 'Environmental exposure'],
                'treatment_options' => ['Regular monitoring', 'Chest X-rays', 'CT scans', 'No specific treatment needed'],
                'prognosis' => 'Benign condition, but indicates asbestos exposure and risk for other diseases',
                'latency_period' => '15-30 years',
            ],
            [
                'name' => 'Pleural Effusion',
                'description' => 'Accumulation of fluid in the pleural space around the lungs, which can be caused by asbestos exposure.',
                'symptoms' => ['Shortness of breath', 'Chest pain', 'Dry cough', 'Feeling of chest heaviness'],
                'causes' => ['Asbestos exposure', 'Mesothelioma', 'Lung cancer', 'Pleural inflammation'],
                'treatment_options' => ['Thoracentesis', 'Pleurodesis', 'Catheter drainage', 'Treatment of underlying cause'],
                'prognosis' => 'Depends on underlying cause, can be recurrent',
                'latency_period' => '10-20 years',
            ],
            [
                'name' => 'Laryngeal Cancer',
                'description' => 'Cancer of the larynx (voice box) that has been linked to asbestos exposure in some studies.',
                'symptoms' => ['Hoarseness', 'Sore throat', 'Difficulty swallowing', 'Persistent cough', 'Ear pain', 'Lump in neck'],
                'causes' => ['Asbestos exposure', 'Smoking', 'Alcohol use', 'HPV infection'],
                'treatment_options' => ['Surgery', 'Radiation therapy', 'Chemotherapy', 'Voice rehabilitation'],
                'prognosis' => 'Good if caught early, 5-year survival rate 60-90% depending on stage',
                'latency_period' => '15-30 years',
            ],
            [
                'name' => 'Ovarian Cancer',
                'description' => 'Cancer of the ovaries that has been linked to asbestos exposure, particularly in women exposed to talc containing asbestos.',
                'symptoms' => ['Abdominal bloating', 'Pelvic pain', 'Difficulty eating', 'Urinary symptoms', 'Fatigue'],
                'causes' => ['Asbestos exposure', 'Genetic factors', 'Age', 'Family history'],
                'treatment_options' => ['Surgery', 'Chemotherapy', 'Targeted therapy', 'Hormone therapy'],
                'prognosis' => 'Varies by stage, 5-year survival rate 20-90% depending on stage at diagnosis',
                'latency_period' => '20-40 years',
            ],
            [
                'name' => 'Peritoneal Mesothelioma',
                'description' => 'A rare form of mesothelioma that affects the lining of the abdomen, caused by asbestos exposure.',
                'symptoms' => ['Abdominal pain', 'Abdominal swelling', 'Bowel obstruction', 'Weight loss', 'Fatigue', 'Nausea'],
                'causes' => ['Asbestos exposure', 'Ingestion of asbestos fibers', 'Occupational exposure'],
                'treatment_options' => ['Cytoreductive surgery', 'HIPEC treatment', 'Chemotherapy', 'Palliative care'],
                'prognosis' => 'Better than pleural mesothelioma with treatment, median survival 53-92 months',
                'latency_period' => '20-50 years',
            ],
            [
                'name' => 'Pericardial Mesothelioma',
                'description' => 'An extremely rare form of mesothelioma affecting the lining around the heart, caused by asbestos exposure.',
                'symptoms' => ['Chest pain', 'Shortness of breath', 'Heart palpitations', 'Fatigue', 'Cough'],
                'causes' => ['Asbestos exposure', 'Migration of asbestos fibers to heart lining'],
                'treatment_options' => ['Palliative care', 'Chemotherapy', 'Radiation therapy', 'Surgical drainage'],
                'prognosis' => 'Very poor, median survival 6 months',
                'latency_period' => '20-50 years',
            ],
        ];

        foreach ($conditions as $conditionData) {
            HealthCondition::updateOrCreate(
                ['name' => $conditionData['name']],
                [
                    'slug' => Str::slug($conditionData['name']),
                    'description' => $conditionData['description'],
                    'content' => $this->generateConditionContent($conditionData),
                    'meta_title' => "{$conditionData['name']} - Asbestos-Related Disease Information",
                    'meta_description' => substr($conditionData['description'], 0, 155),
                    'symptoms' => $conditionData['symptoms'],
                    'causes' => $conditionData['causes'],
                    'treatment_options' => $conditionData['treatment_options'],
                    'featured_image' => null,
                    'is_published' => true,
                ]
            );
        }
    }

    private function generateConditionContent(array $conditionData): string
    {
        $name = $conditionData['name'];
        $symptoms = implode(', ', array_slice($conditionData['symptoms'], 0, 5));
        $treatments = implode(', ', array_slice($conditionData['treatment_options'], 0, 4));
        
        return "<h2>Understanding {$name}</h2>
        
        <p>{$conditionData['description']}</p>

        <h3>Connection to Asbestos Exposure</h3>
        <p>{$name} is directly linked to asbestos exposure. The disease typically develops years or decades after the initial exposure, with a latency period of {$conditionData['latency_period']}.</p>

        <h3>Common Symptoms</h3>
        <p>Symptoms of {$name} may include:</p>
        <ul>
            " . implode("\n            ", array_map(fn($symptom) => "<li>{$symptom}</li>", $conditionData['symptoms'])) . "
        </ul>

        <h3>Causes and Risk Factors</h3>
        <p>The primary causes and risk factors for {$name} include:</p>
        <ul>
            " . implode("\n            ", array_map(fn($cause) => "<li>{$cause}</li>", $conditionData['causes'])) . "
        </ul>

        <h3>Treatment Options</h3>
        <p>Treatment for {$name} may involve:</p>
        <ul>
            " . implode("\n            ", array_map(fn($treatment) => "<li>{$treatment}</li>", $conditionData['treatment_options'])) . "
        </ul>

        <h3>Prognosis</h3>
        <p>{$conditionData['prognosis']}. Early detection and treatment are crucial for the best possible outcomes.</p>

        <h3>Legal Rights and Compensation</h3>
        <p>If you have been diagnosed with {$name} due to asbestos exposure, you may be entitled to compensation. This can include:</p>
        <ul>
            <li>Medical expenses and treatment costs</li>
            <li>Lost wages and future earnings</li>
            <li>Pain and suffering damages</li>
            <li>Travel expenses for treatment</li>
            <li>Compensation for family members</li>
        </ul>

        <h3>Getting Help</h3>
        <p>If you or a loved one has been diagnosed with {$name}, it's important to:</p>
        <ul>
            <li>Seek immediate medical attention from specialists</li>
            <li>Document your asbestos exposure history</li>
            <li>Contact an experienced asbestos attorney</li>
            <li>Preserve employment and medical records</li>
            <li>Consider joining support groups</li>
        </ul>

        <p>Our experienced legal team can help you understand your rights and pursue the compensation you deserve while you focus on your health and treatment.</p>";
    }
}