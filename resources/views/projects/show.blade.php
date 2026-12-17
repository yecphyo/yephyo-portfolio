<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $project->title }} | Ye Phyo Ko</title>
    <style>
        body{margin:0;background:#0f172a;color:#e2e8f0;font-family:Arial,sans-serif;padding:35px 20px}
        main{max-width:800px;margin:auto}a{color:#a78bfa;text-decoration:none}
        .card{background:#1e293b;padding:25px;border-radius:12px;margin-top:20px}
    </style>
</head>
<body>
<main>
    <a href="{{ route('projects.index') }}">← All Projects</a>
    <div class="card">
        <h1>{{ $project->title }}</h1>
        <p>{{ $project->description }}</p>
        <p><strong>Technology:</strong> {{ $project->technology }}</p>
        @if($project->github_url)
            <p><a href="{{ $project->github_url }}" target="_blank" rel="noopener">GitHub Repository</a></p>
        @endif
        @if($project->demo_url)
            <p><a href="{{ $project->demo_url }}" target="_blank" rel="noopener">Live Demo</a></p>
        @endif
    </div>
</main>
</body>
</html>
