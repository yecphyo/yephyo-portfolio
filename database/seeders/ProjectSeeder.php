<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'title' => 'The Branch',
                'slug' => 'the-branch',
                'description' => 'A room rental and booking web application developed using PHP, Laravel, MySQL and JavaScript. Worked on REST API development, booking business logic, database management and Google Authentication integration.',
                'technology' => 'PHP, Laravel, MySQL, JavaScript',
            ],
            [
                'title' => 'Real-time Messaging / Chat System',
                'slug' => 'real-time-messaging-chat-system',
                'description' => 'A real-time messaging application developed using Laravel, JavaScript and MySQL. Focused on backend functionality, messaging features and database management.',
                'technology' => 'PHP, Laravel, JavaScript, MySQL',
            ],
            [
                'title' => 'Hostel Booking & Management System',
                'slug' => 'hostel-booking-management-system',
                'description' => 'A hostel booking and management application developed using Java, Spring Boot, Vue.js and MySQL.',
                'technology' => 'Java, Spring Boot, Vue.js, MySQL',
            ],
            [
                'title' => 'Good Asahi',
                'slug' => 'good-asahi',
                'description' => 'A social interaction web application with user authentication and authorization, image uploads, commenting and liking features. Developed backend APIs for likes and comments and integrated them with JavaScript to update interactions and counts dynamically without page reloads.',
                'technology' => 'PHP, Laravel, MySQL, JavaScript, REST API',
            ],
        ];

        foreach ($projects as $project) {
            Project::updateOrCreate(
                ['slug' => $project['slug']],
                array_merge($project, [
                    'github_url' => null,
                    'demo_url' => null,
                    'is_featured' => true,
                ])
            );
        }
    }
}
