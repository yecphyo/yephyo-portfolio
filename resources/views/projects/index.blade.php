<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Projects | Ye Phyo Ko</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #0b1120;
            color: #e2e8f0;
            font-family: Arial, sans-serif;
        }
        .navbar { background: #111827; }
        .hero { padding: 75px 0 45px; }
        .project-card {
            background: #151f32;
            border: 1px solid #29364d;
            border-radius: 16px;
            transition: .3s;
            height: 100%;
        }
        .project-card:hover {
            transform: translateY(-6px);
            border-color: #8b5cf6;
        }
        .text-purple { color: #a78bfa; }
        .btn-purple {
            background: #7c3aed;
            color: white;
            border: 0;
        }
        .btn-purple:hover {
            background: #6d28d9;
            color: white;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">Ye Phyo Ko</a>
        <a href="/" class="btn btn-outline-light btn-sm">Home</a>
    </div>
</nav>

<section class="hero text-center">
    <div class="container">
        <p class="text-purple fw-bold">MY WORK</p>
        <h1 class="display-4 fw-bold">Featured Projects</h1>
        <p class="text-secondary">Some projects I have worked on as a Backend Developer.</p>
    </div>
</section>

<section class="container pb-5">
    <div class="row g-4">
        @forelse($projects as $project)
            <div class="col-md-6 col-lg-4">
                <div class="project-card p-4">
                    <span class="badge bg-primary mb-3">Backend Development</span>
                    <h3 class="fw-bold">{{ $project->title }}</h3>
                    <p class="text-secondary">
                        {{ Str::limit($project->description, 120) }}
                    </p>
                    <p class="small text-purple">
                        {{ $project->technology }}
                    </p>
                    <a href="/projects/{{ $project->slug }}"
                       class="btn btn-purple w-100 mt-2">
                        View Project →
                    </a>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <h3>No projects yet</h3>
                <p class="text-secondary">Projects will be added soon.</p>
            </div>
        @endforelse
    </div>
</section>

<footer class="text-center text-secondary py-4 border-top border-secondary">
    © {{ date('Y') }} Ye Phyo Ko. All Rights Reserved.
</footer>

</body>
</html>
