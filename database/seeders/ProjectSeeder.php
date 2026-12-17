<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        Project::updateOrCreate(
            ['slug' => 'the-branch'],
            [
                'title' => 'The Branch',
                'description' => 'A web application developed using PHP, Laravel, MySQL and JavaScript. I worked on backend features, API development, database management and Google Authentication integration.',
                'technology' => 'PHP, Laravel, MySQL, JavaScript',
                'github_url' => null,
                'demo_url' => null,
                'is_featured' => true,
            ]
        );
    }
}
