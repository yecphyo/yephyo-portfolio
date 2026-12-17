<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $project->title }} | Ye Phyo Ko</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: #0f172a;
            color: #e2e8f0;
            font-family: Arial, sans-serif;
            line-height: 1.7;
        }
        main { max-width: 900px; margin: auto; padding: 35px 22px; }
        a { color: #a78bfa; text-decoration: none; }
        .back { display: inline-block; margin-bottom: 35px; }
        .tag { color: #a78bfa; font-weight: bold; }
        h1 { font-size: clamp(32px, 6vw, 48px); line-height: 1.2; }
        h2 { font-size: 23px; }
        .muted { color: #94a3b8; }
        .card {
            background: #1e293b;
            padding: 24px;
            border-radius: 12px;
            margin: 20px 0;
        }
        .skills { display: flex; flex-wrap: wrap; gap: 10px; }
        .skills span {
            background: #334155;
            color: #c4b5fd;
            padding: 8px 14px;
            border-radius: 20px;
            font-size: 14px;
        }
        .btn {
            display: inline-block;
            background: #7c3aed;
            color: white;
            padding: 11px 18px;
            border-radius: 8px;
            margin: 8px 8px 0 0;
        }
        footer {
            text-align: center;
            padding: 30px;
            color: #94a3b8;
        }
    </style>
</head>
<body>
<main>
    <a class="back" href="/projects">← Back to Projects</a>

    <p class="tag">PROJECT DETAILS</p>
    <h1>{{ $project->title }}</h1>
    <p class="muted">{{ $project->description }}</p>

    <div class="card">
        <p class="tag">OVERVIEW</p>
        <h2>Project Overview</h2>
        <p>
            A room rental and booking system designed to support
            room availability and reservation workflows for
            individual and group bookings.
        </p>
    </div>

    <div class="card">
        <p class="tag">BACKEND DEVELOPMENT</p>
        <h2>Backend Responsibilities</h2>
        <ul>
            <li>Developed backend business logic for booking workflows.</li>
            <li>Implemented room availability and reservation operations.</li>
            <li>Designed database structures for application data.</li>
            <li>Maintained backend functionality and application operations.</li>
        </ul>
    </div>

    <div class="card">
        <p class="tag">TECH STACK</p>
        <h2>Technologies Used</h2>
        <div class="skills">
            @foreach(explode(',', $project->technology) as $tech)
                <span>{{ trim($tech) }}</span>
            @endforeach
        </div>
    </div>

    @if($project->github_url || $project->demo_url)
        <div class="card">
            <h2>Project Links</h2>
            @if($project->github_url)
                <a class="btn" href="{{ $project->github_url }}" target="_blank" rel="noopener">GitHub Repository</a>
            @endif
            @if($project->demo_url)
                <a class="btn" href="{{ $project->demo_url }}" target="_blank" rel="noopener">Live Demo</a>
            @endif
        </div>
    @endif

    <a class="btn" href="/projects">View All Projects</a>
    <a class="btn" href="/">Back to Home</a>
</main>

<footer>
    © {{ date('Y') }} Ye Phyo Ko. All rights reserved.
</footer>
</body>
</html>
