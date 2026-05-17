<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Internship;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create a Test Student User
        User::updateOrCreate(
            ['email' => 'student@example.com'],
            [
                'name' => 'Test Student',
                'password' => Hash::make('password'),
                'role' => 'student',
            ]
        );

        // 2. Companies & Internships to seed
        $companiesData = [
            [
                'name' => 'Morocco AI Techlabs',
                'email' => 'techlabs@example.com',
                'internships' => [
                    [
                        'title' => 'Software Engineering Intern',
                        'location' => 'Casablanca',
                        'salary' => 4500,
                        'description' => 'Develop core Python AI models, integrate REST APIs, and coordinate local pipelines.'
                    ],
                    [
                        'title' => 'Junior Data Analyst',
                        'location' => 'Casablanca',
                        'salary' => 3500,
                        'description' => 'Query Postgres DB instances, analyze cohort performance metrics, and assemble executive summary tables.'
                    ],
                    [
                        'title' => 'Cloud Operations Assistant',
                        'location' => 'Casablanca',
                        'salary' => 4000,
                        'description' => 'Assist in deploying Docker containers, configure environment variables, and monitor server logs.'
                    ],
                ]
            ],
            [
                'name' => 'PixelCraft Studios',
                'email' => 'pixelcraft@example.com',
                'internships' => [
                    [
                        'title' => 'UI/UX Creative Intern',
                        'location' => 'Rabat',
                        'salary' => 3000,
                        'description' => 'Design luxury product user journeys, prototype in Figma, and build custom brand design assets.'
                    ],
                    [
                        'title' => 'Motion Graphics Designer',
                        'location' => 'Rabat',
                        'salary' => 3500,
                        'description' => 'Create fluid promo video transitions, craft micro-animations, and coordinate digital assets.'
                    ],
                    [
                        'title' => 'Content Copywriter Intern',
                        'location' => 'Rabat',
                        'salary' => 2500,
                        'description' => 'Write editorial copy for partner channels, curate social blog content, and proofread landing pages.'
                    ],
                ]
            ],
            [
                'name' => 'Moroccan Growth Partners',
                'email' => 'growth@example.com',
                'internships' => [
                    [
                        'title' => 'Digital Marketing Intern',
                        'location' => 'Marrakech',
                        'salary' => 3000,
                        'description' => 'Conduct SEO analysis, launch target organic social campaigns, and track click metrics.'
                    ],
                    [
                        'title' => 'Junior Business Developer',
                        'location' => 'Marrakech',
                        'salary' => 3500,
                        'description' => 'Identify partner enterprises, coordinate client outreach pipelines, and host initial calls.'
                    ],
                    [
                        'title' => 'Product Marketing Assistant',
                        'location' => 'Marrakech',
                        'salary' => 3200,
                        'description' => 'Design market research queries, gather product feedback from graduates, and organize focus groups.'
                    ],
                ]
            ],
            [
                'name' => 'Atlas Web & Mobile',
                'email' => 'atlas@example.com',
                'internships' => [
                    [
                        'title' => 'Full-Stack Web Developer',
                        'location' => 'Tangier',
                        'salary' => 4200,
                        'description' => 'Build responsive blade layouts, construct PHP controllers, and configure database queries.'
                    ],
                    [
                        'title' => 'Mobile Application Intern',
                        'location' => 'Tangier',
                        'salary' => 4500,
                        'description' => 'Design cross-platform UI views, write clean Dart code, and integrate device local caches.'
                    ],
                    [
                        'title' => 'Front-End Engineer Intern',
                        'location' => 'Tangier',
                        'salary' => 3800,
                        'description' => 'Code modular CSS components, style visual layout systems, and implement custom interactive grids.'
                    ],
                ]
            ],
            [
                'name' => 'Oasis Creative Network',
                'email' => 'oasis@example.com',
                'internships' => [
                    [
                        'title' => 'Brand Identity Intern',
                        'location' => 'Marrakech',
                        'salary' => 2800,
                        'description' => 'Develop corporate guidelines, draft typographical palettes, and coordinate logo vector prints.'
                    ],
                    [
                        'title' => 'Junior Video Editor',
                        'location' => 'Marrakech',
                        'salary' => 3200,
                        'description' => 'Assemble candidate success stories, edit video reels, and manage audio sound design tracks.'
                    ],
                    [
                        'title' => 'Social Media Coordinator',
                        'location' => 'Marrakech',
                        'salary' => 2700,
                        'description' => 'Schedule community threads, capture behind-the-scenes startup snapshots, and answer hub DMs.'
                    ],
                ]
            ],
        ];

        foreach ($companiesData as $companyInfo) {
            // Create or update company user
            $companyUser = User::updateOrCreate(
                ['email' => $companyInfo['email']],
                [
                    'name' => $companyInfo['name'],
                    'password' => Hash::make('password'),
                    'role' => 'company',
                ]
            );

            // Seed internships
            foreach ($companyInfo['internships'] as $internshipData) {
                Internship::updateOrCreate(
                    [
                        'user_id' => $companyUser->id,
                        'title' => $internshipData['title'],
                    ],
                    [
                        'company_name' => $companyInfo['name'],
                        'location' => $internshipData['location'],
                        'salary' => $internshipData['salary'],
                        'description' => $internshipData['description'],
                    ]
                );
            }
        }
    }
}
