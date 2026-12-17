<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Projects | Ye Phyo Ko</title>
    <style>
        body{margin:0;background:#0f172a;color:#e2e8f0;font-family:Arial,sans-serif;padding:35px 20px}
        main{max-width:900px;margin:auto}a{color:#a78bfa;text-decoration:none}
        .card{background:#1e293b;padding:22px;border-radius:12px;margin:18px 0}
        .tag{color:#c4b5fd}h1{font-size:34px}
    </style>
</head>
<body>
<main>
    <a href="/">← Home</a>
    <h1>My Projects</h1>
    <p>Backend development projects built with Laravel and related technologies.</p>

    @forelse($projects as $project)
        <div class="card">
            @if($project->is_featured)
                <p class="tag">★ Featured Project</p>
            @endif
            <h2>{{ $project->title }}</h2>
            <p>{{ $project->description }}</p>
            <p class="tag">{{ $project->technology }}</p>
            <a href="{{ route('projects.show', $project->slug) }}">View Details →</a>
        </div>
    @empty
        <div class="card">
            <h2>Projects coming soon</h2>
            <p>My portfolio projects will be displayed here.</p>
        </div>
    @endforelse
</main>
</body>
</html>
