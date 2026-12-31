<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\ApplicationAttachment;
use App\Models\ApplicationEvent;
use App\Models\ApplicationQuestion;
use App\Models\CandidateProfile;
use App\Models\Certification;
use App\Models\Company;
use App\Models\CompanyContact;
use App\Models\Cv;
use App\Models\CvCategory;
use App\Models\CvHighlight;
use App\Models\EducationEntry;
use App\Models\Interest;
use App\Models\JobOffer;
use App\Models\JobOfferSnapshot;
use App\Models\PreparedAnswer;
use App\Models\ProfileLink;
use App\Models\Project;
use App\Models\Skill;
use App\Models\SpokenLanguage;
use App\Models\SubmittedAnswer;
use App\Models\User;
use App\Models\WorkExperience;
use Illuminate\Database\Seeder;

class DemoPortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::query()->where('email', 'test@example.com')->firstOrFail();

        $profile = CandidateProfile::query()->firstOrCreate(
            ['email' => 'alex.martin@example.test'],
            [
                'full_name' => 'Alex Martin',
                'role' => 'Développeur backend',
                'location' => 'Lyon, France',
                'phone' => '+33 6 12 34 56 78',
                'website' => 'https://alex-martin.example.test',
                'mobility' => 'Lyon et alentours',
                'driving_license' => 'B',
                'work_schedule' => 'Temps plein',
            ],
        );

        $categories = collect([
            'Informatique / Tech',
            'Santé / Médical',
            'Comptabilité / Administratif',
            'Autre / Général',
        ])->mapWithKeys(fn (string $name): array => [
            $name => CvCategory::query()->firstOrCreate(['name' => $name]),
        ]);

        $technicalSkills = collect([
            'PHP', 'Laravel', 'MySQL', 'Docker', 'REST APIs',
            'Redis', 'Vue.js', 'GitHub Actions', 'Linux', 'Product discovery',
        ])->mapWithKeys(fn (string $name): array => [
            $name => Skill::query()->firstOrCreate(
                ['name' => $name],
                ['category' => 'technical'],
            ),
        ]);

        foreach (['Communication claire', 'Autonomie', 'Esprit d’équipe'] as $name) {
            Skill::query()->firstOrCreate(
                ['name' => $name],
                ['category' => 'soft_skill'],
            );
        }

        $companies = collect([
            ['Atelier Luciole', 'Lyon', 'Software', 'Atelier Luciole'],
            ['Novaris Énergie', 'Nantes', 'Renewable energy', 'Novaris Énergie'],
            ['Maison Santé Numérique', 'Paris', 'Health technology', 'Maison Santé Numérique'],
            ['Hélios Mobilité', 'Bordeaux', 'Mobility', 'Hélios Mobilité'],
        ])->mapWithKeys(function (array $data): array {
            [$name, $city, $industry, $websiteName] = $data;
            $company = Company::query()->firstOrCreate(
                ['name' => $name, 'city' => $city],
                [
                    'industry' => $industry,
                    'size' => '51-200',
                    'website' => 'https://'.strtolower(str_replace(' ', '-', $websiteName)).'.example.test',
                ],
            );

            return [$name => $company];
        });

        $contacts = [
            'atelier' => CompanyContact::query()->firstOrCreate(
                ['company_id' => $companies['Atelier Luciole']->id, 'name' => 'Camille Bernard'],
                ['role' => 'Engineering Manager'],
            ),
            'novaris' => CompanyContact::query()->firstOrCreate(
                ['company_id' => $companies['Novaris Énergie']->id, 'name' => 'Thomas Leroy'],
                ['role' => 'Talent Partner'],
            ),
            'sante' => CompanyContact::query()->firstOrCreate(
                ['company_id' => $companies['Maison Santé Numérique']->id, 'name' => 'Sarah Petit'],
                ['role' => 'People Operations Manager'],
            ),
            'helios' => CompanyContact::query()->firstOrCreate(
                ['company_id' => $companies['Hélios Mobilité']->id, 'name' => 'Antoine Robert'],
                ['role' => 'Head of Engineering'],
            ),
        ];

        foreach ($contacts as $key => $contact) {
            $email = match ($key) {
                'atelier' => 'camille.bernard@atelier-luciole.example.test',
                'novaris' => 'thomas.leroy@novaris-energie.example.test',
                'sante' => 'sarah.petit@maison-sante.example.test',
                default => 'antoine.robert@helios-mobilite.example.test',
            };
            $contact->channels()->updateOrCreate(
                ['type' => 'email', 'value' => $email],
                ['label' => 'Email', 'sort_order' => 0],
            );
        }

        $workExperiences = [
            WorkExperience::query()->firstOrCreate(
                ['title' => 'Développeur backend', 'organization' => 'Atelier Luciole, Lyon'],
                [
                    'company_id' => $companies['Atelier Luciole']->id,
                    'date' => '2023 - 2026',
                    'location' => 'Lyon',
                    'employment_type' => 'CDI',
                    'bullets' => [
                        'Conception et maintenance d’API REST utilisées par plusieurs équipes produit.',
                        'Réduction des temps de traitement grâce au profilage et à l’optimisation SQL.',
                    ],
                    'technologies' => ['PHP', 'Laravel', 'MySQL', 'Docker'],
                ],
            ),
            WorkExperience::query()->firstOrCreate(
                ['title' => 'Développeur web', 'organization' => 'Studio Numérique, Grenoble'],
                [
                    'date' => '2021 - 2023',
                    'location' => 'Grenoble',
                    'employment_type' => 'CDD',
                    'bullets' => ['Développement de fonctionnalités web et automatisation de tests.'],
                    'technologies' => ['PHP', 'JavaScript', 'Git'],
                ],
            ),
        ];

        $education = EducationEntry::query()->firstOrCreate(
            ['title' => 'Master Informatique', 'school' => 'Université de Lyon'],
            ['year' => '2021', 'start_date' => '2018', 'end_date' => '2021'],
        );

        $languages = [
            SpokenLanguage::query()->firstOrCreate(['name' => 'Français']),
            SpokenLanguage::query()->firstOrCreate(['name' => 'Anglais']),
        ];

        $certification = Certification::query()->firstOrCreate(
            ['title' => 'AWS Cloud Practitioner', 'issuer' => 'Amazon Web Services'],
            ['year' => '2024'],
        );

        $interests = [
            Interest::query()->firstOrCreate(['name' => 'Randonnée']),
            Interest::query()->firstOrCreate(['name' => 'Photographie']),
        ];

        $projects = [
            Project::query()->firstOrCreate(
                ['title' => 'Civic Services Case Management'],
                [
                    'description' => 'Secure case-management portal for local service teams.',
                    'role' => 'Backend lead',
                    'technologies' => 'PHP, Laravel, MySQL, Docker',
                    'bullets' => ['Coordination des demandes.', 'Suivi de progression.'],
                    'demo_url' => 'https://projects.example.test/civic-services',
                    'repository_url' => 'https://github.example.test/alex-martin/civic-services',
                ],
            ),
            Project::query()->firstOrCreate(
                ['title' => 'Renewable Energy Metrics API'],
                [
                    'description' => 'API and scheduled data pipeline for energy metrics.',
                    'role' => 'Backend engineer',
                    'technologies' => 'PHP, Laravel, Redis, GitHub Actions',
                    'bullets' => ['Pipeline de données.', 'Métriques opérationnelles.'],
                    'demo_url' => 'https://projects.example.test/energy-metrics',
                ],
            ),
            Project::query()->firstOrCreate(
                ['title' => 'Accessible Appointment Planner'],
                [
                    'description' => 'Accessible appointment planning prototype.',
                    'role' => 'Product engineer',
                    'technologies' => 'Laravel, Vue.js, MySQL',
                    'bullets' => ['Navigation clavier.', 'Interface accessible.'],
                    'demo_url' => 'https://projects.example.test/appointment-planner',
                ],
            ),
        ];

        $profileLinks = [
            ProfileLink::query()->firstOrCreate(
                ['url' => 'https://profile.example.test/alex-martin/linkedin'],
                ['type' => 'linkedin', 'name' => 'LinkedIn', 'is_primary' => true, 'sort_order' => 1],
            ),
            ProfileLink::query()->firstOrCreate(
                ['url' => 'https://profile.example.test/alex-martin/github'],
                ['type' => 'github', 'name' => 'GitHub', 'sort_order' => 2],
            ),
            ProfileLink::query()->firstOrCreate(
                ['url' => 'https://profile.example.test/alex-martin'],
                ['type' => 'portfolio', 'name' => 'Portfolio', 'sort_order' => 3],
            ),
        ];

        $cvDefinitions = [
            'backend' => [
                'name' => 'Alex Martin - Backend Engineer - FR',
                'target_position' => 'Senior Backend Engineer',
                'role' => 'Développeur backend spécialisé en API',
                'summary' => 'Ingénieur logiciel orienté backend, avec cinq ans d’expérience dans la conception d’API fiables.',
                'category' => 'Informatique / Tech',
                'skills' => ['PHP', 'Laravel', 'MySQL', 'REST APIs', 'Docker'],
            ],
            'platform' => [
                'name' => 'Alex Martin - Platform Engineer - FR',
                'target_position' => 'Platform Engineer',
                'role' => 'Ingénieur plateforme',
                'summary' => 'Développeur backend habitué aux environnements cloud et à l’automatisation.',
                'category' => 'Informatique / Tech',
                'skills' => ['PHP', 'Docker', 'Redis', 'GitHub Actions', 'Linux'],
            ],
            'product' => [
                'name' => 'Alex Martin - Product Engineer - FR',
                'target_position' => 'Product Engineer',
                'role' => 'Développeur produit',
                'summary' => 'Développeur produit orienté expérience utilisateur et livraison mesurable.',
                'category' => 'Informatique / Tech',
                'skills' => ['PHP', 'Laravel', 'Vue.js', 'MySQL', 'Product discovery'],
            ],
        ];

        $cvs = [];
        foreach ($cvDefinitions as $key => $definition) {
            $cv = Cv::query()->withoutGlobalScopes()->firstOrCreate(
                ['name' => $definition['name']],
                [
                    'user_id' => $user->getKey(),
                    'candidate_profile_id' => $profile->id,
                    'cv_category_id' => $categories[$definition['category']]->id,
                    'target_position' => $definition['target_position'],
                    'role' => $definition['role'],
                    'availability' => 'Disponible sous un mois',
                    'mobility' => 'Lyon et alentours',
                    'work_schedule' => 'Temps plein',
                    'qr_code' => '',
                    'avatar_url' => '',
                    'summary' => $definition['summary'],
                    'settings' => [
                        'theme' => 'pdf',
                        'lang' => 'fr',
                        'accent' => '#2563eb',
                        'onePage' => true,
                        'showUrls' => false,
                        'hide' => [],
                        'order' => [],
                    ],
                    'theme' => 'pdf',
                    'accent' => '#2563eb',
                    'language' => 'fr',
                    'one_page' => true,
                ],
            );

            $cv->workExperiences()->syncWithoutDetaching([
                $workExperiences[0]->id => ['sort_order' => 0],
                $workExperiences[1]->id => ['sort_order' => 1],
            ]);
            $cv->educationEntries()->syncWithoutDetaching([$education->id => ['sort_order' => 0]]);
            $cv->spokenLanguages()->syncWithoutDetaching([
                $languages[0]->id => ['level' => 'Langue maternelle', 'sort_order' => 0],
                $languages[1]->id => ['level' => 'Professionnel', 'sort_order' => 1],
            ]);
            $cv->certifications()->syncWithoutDetaching([$certification->id => ['sort_order' => 0]]);
            foreach ($interests as $index => $interest) {
                $cv->interests()->syncWithoutDetaching([$interest->id => ['sort_order' => $index]]);
            }
            foreach ($projects as $index => $project) {
                $cv->projects()->syncWithoutDetaching([$project->id => ['sort_order' => $index]]);
            }
            foreach ($profileLinks as $index => $link) {
                $cv->profileLinks()->syncWithoutDetaching([$link->id => ['sort_order' => $index]]);
            }
            foreach (array_values($definition['skills']) as $index => $skillName) {
                $cv->skills()->syncWithoutDetaching([
                    $technicalSkills[$skillName]->id => [
                        'detail' => 'Professional experience',
                        'sort_order' => $index,
                    ],
                ]);
            }

            foreach (['Communication claire', 'Autonomie', 'Esprit d’équipe'] as $softIndex => $skillName) {
                $softSkill = Skill::query()->firstOrCreate(
                    ['name' => $skillName],
                    ['category' => 'soft_skill'],
                );
                $cv->skills()->syncWithoutDetaching([
                    $softSkill->id => [
                        'detail' => null,
                        'sort_order' => 100 + $softIndex,
                    ],
                ]);
            }

            CvHighlight::query()->firstOrCreate(
                ['cv_id' => $cv->id, 'value' => '5 ans'],
                ['label' => 'Expérience professionnelle', 'sort_order' => 0],
            );
            CvHighlight::query()->firstOrCreate(
                ['cv_id' => $cv->id, 'value' => '12'],
                ['label' => 'Services livrés', 'sort_order' => 1],
            );

            $cvs[$key] = $cv;
        }

        foreach ($cvs as $key => $cv) {
            $cv->update([
                'pdf_path' => 'cvs/demo/'.$key.'/cv.pdf',
                'preview_path' => 'cvs/demo/'.$key.'/preview.png',
                'studio_json' => $cv->formData(),
            ]);
        }

        foreach ($projects as $index => $project) {
            $names = match ($index) {
                0 => ['PHP', 'Laravel', 'MySQL'],
                1 => ['PHP', 'Laravel', 'Redis'],
                default => ['Laravel', 'Vue.js', 'MySQL'],
            };
            foreach (array_values($names) as $skillIndex => $skillName) {
                $project->skills()->syncWithoutDetaching([
                    $technicalSkills[$skillName]->id => ['sort_order' => $skillIndex],
                ]);
            }
        }

        $offerFixtures = [
            ['Atelier Luciole', 'Senior Backend Engineer', 'permanent', 'Lyon', '48,000-58,000 EUR gross/year'],
            ['Novaris Énergie', 'Platform Engineer - Data Services', 'permanent', 'Nantes', '50,000-62,000 EUR gross/year'],
            ['Maison Santé Numérique', 'Product Engineer - Digital Care', 'permanent', 'Paris', '46,000-56,000 EUR gross/year'],
            ['Hélios Mobilité', 'Backend Developer - Mobility Data', 'fixed_term', 'Bordeaux', '42,000-50,000 EUR gross/year'],
            ['Atelier Luciole', 'Product Developer - Public Services', 'permanent', 'Lyon', '44,000-54,000 EUR gross/year'],
        ];

        $offers = [];
        foreach ($offerFixtures as $index => $fixture) {
            [$companyName, $title, $contractType, $city, $salary] = $fixture;
            $offer = JobOffer::query()->firstOrCreate(
                ['company_id' => $companies[$companyName]->id, 'title' => $title],
                [
                    'contract_type' => $contractType,
                    'source' => 'Demo board',
                    'city' => $city,
                    'salary' => $salary,
                    'language' => 'fr',
                ],
            );
            JobOfferSnapshot::query()->firstOrCreate(
                ['job_offer_id' => $offer->id],
                [
                    'saved_at' => now()->subDays($index + 2),
                    'content' => 'Join our team to build reliable and accessible digital services.',
                ],
            );
            $offers[] = $offer;
        }

        $applicationDefinitions = [
            ['sent', 'backend', 24],
            ['interviewing', 'platform', 31],
            ['offer', 'product', 39],
            ['rejected', 'backend', 52],
            ['to_send', 'product', null],
        ];

        foreach ($applicationDefinitions as $index => $definition) {
            [$status, $cvKey, $daysAgo] = $definition;
            $application = Application::query()->firstOrCreate(
                ['job_offer_id' => $offers[$index]->id],
                [
                    'job_offer_snapshot_id' => $offers[$index]->snapshots()->first()->id,
                    'cv_id' => $cvKey === null ? null : $cvs[$cvKey]->id,
                    'status' => $status,
                    'sent_at' => $daysAgo === null ? null : now()->subDays($daysAgo),
                ],
            );

            ApplicationEvent::query()->firstOrCreate(
                ['application_id' => $application->id, 'occurred_at' => now()->subDays(max(1, $daysAgo ?? 2))],
                ['type' => 'submission', 'completed' => true, 'notes' => 'Demo application event'],
            );
            ApplicationAttachment::query()->firstOrCreate(
                ['application_id' => $application->id, 'path' => 'applications/demo-cv.pdf'],
                ['type' => 'cover_letter', 'original_name' => 'CV.pdf', 'mime_type' => 'application/pdf', 'size' => 1024],
            );
        }

        $question = ApplicationQuestion::query()->firstOrCreate(
            ['title' => 'Qu’est-ce qui vous motive pour ce poste ?'],
            ['category' => 'Motivation'],
        );
        PreparedAnswer::query()->firstOrCreate(
            ['application_question_id' => $question->id, 'language' => 'fr'],
            ['content' => 'Je souhaite rejoindre une équipe qui associe exigence technique et utilité concrète.'],
        );
        foreach (Application::query()->take(2)->get() as $application) {
            SubmittedAnswer::query()->firstOrCreate(
                ['application_id' => $application->id, 'question_text' => $question->title],
                [
                    'application_question_id' => $question->id,
                    'prepared_answer_id' => $question->preparedAnswers()->first()?->id,
                    'language' => 'fr',
                    'submitted_answer' => 'Réponse de démonstration.',
                ],
            );
        }

        foreach ($offers as $offer) {
            $offer->skills()->sync([]);
        }
    }
}
