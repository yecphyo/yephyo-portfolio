<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $project->title }} | Ye Phyo Ko</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #0b1120;
            color: #e2e8f0;
            font-family: Arial, sans-serif;
        }
        .navbar { background: #111827; }
        .detail-card {
            background: #151f32;
            border: 1px solid #29364d;
            border-radius: 18px;
        }
        .text-purple { color: #a78bfa; }
        .section-title {
            border-left: 4px solid #8b5cf6;
            padding-left: 12px;
        }
        .tech-badge {
            background: #292044;
            color: #c4b5fd;
            border: 1px solid #6d28d9;
            padding: 9px 14px;
            border-radius: 20px;
            display: inline-block;
            margin: 4px;
        }
        .btn-purple {
            background: #7c3aed;
            color: white;
            border: 0;
        }
        .btn-purple:hover { background: #6d28d9; color: white; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">Ye Phyo Ko</a>
        <a href="{{ route('projects.index') }}" class="btn btn-outline-light btn-sm">
            All Projects
        </a>
    </div>
</nav>

<main class="container py-5">
    <div class="mb-4">
        <a href="{{ route('projects.index') }}" class="text-purple text-decoration-none">
            ← Back to Projects
        </a>
    </div>

    <div class="detail-card p-4 p-md-5">
        <span class="badge bg-primary mb-3">PROJECT DETAILS</span>
        <h1 class="display-5 fw-bold mb-3">{{ $project->title }}</h1>
        <p class="text-secondary">Laravel Backend Development</p>

        <hr class="border-secondary my-4">

        <h3 class="section-title h4 mb-3">Project Overview</h3>
        <p class="text-secondary lh-lg">{{ $project->description }}</p>

        <h3 class="section-title h4 mt-5 mb-3">Backend Responsibilities</h3>
        <ul class="text-secondary lh-lg">
            <li>Developed backend application features.</li>
            <li>Worked on database management and structures.</li>
            <li>Implemented application business logic.</li>
            <li>Worked on API development and integration.</li>
            <li>Maintained and improved backend functionality.</li>
        </ul>

        <h3 class="section-title h4 mt-5 mb-3">Technologies Used</h3>
        <div>
            @foreach(explode(',', $project->technology) as $tech)
                <span class="tech-badge">{{ trim($tech) }}</span>
            @endforeach
        </div>

        @if($project->github_url || $project->demo_url)
            <h3 class="section-title h4 mt-5 mb-3">Project Links</h3>
            @if($project->github_url)
                <a href="{{ $project->github_url }}" target="_blank" rel="noopener"
                   class="btn btn-outline-light me-2">GitHub</a>
            @endif
            @if($project->demo_url)
                <a href="{{ $project->demo_url }}" target="_blank" rel="noopener"
                   class="btn btn-purple">Live Demo</a>
            @endif
        @endif
    </div>

    <div class="text-center mt-4">
        <a href="{{ route('projects.index') }}" class="btn btn-purple px-4">
            Back to All Projects
        </a>
    </div>
</main>

<footer class="text-center text-secondary py-4 border-top border-secondary">
    © {{ date('Y') }} Ye Phyo Ko. All Rights Reserved.
</footer>

</body>
</html>
