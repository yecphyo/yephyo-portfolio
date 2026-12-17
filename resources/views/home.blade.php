<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ye Phyo Ko | Laravel Backend Developer</title>
    <style>
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            background: #0f172a;
            color: #e2e8f0;
            font-family: Arial, sans-serif;
            line-height: 1.7;
        }
        a { color: #a78bfa; text-decoration: none; }
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            padding: 20px 8%;
            background: #111c33;
            position: sticky;
            top: 0;
        }
        nav strong { color: white; font-size: 20px; }
        nav div { display: flex; gap: 20px; flex-wrap: wrap; }
        main { max-width: 1000px; margin: auto; padding: 50px 22px; }
        section { padding: 55px 0; border-bottom: 1px solid #26334b; }
        .hero { padding-top: 85px; padding-bottom: 85px; }
        .tag { color: #a78bfa; font-weight: bold; }
        h1 { font-size: clamp(36px, 7vw, 60px); line-height: 1.2; }
        h2 { font-size: 30px; }
        .muted { color: #94a3b8; }
        .btn {
            display: inline-block;
            background: #7c3aed;
            color: white;
            padding: 12px 22px;
            border-radius: 8px;
            margin: 10px 10px 0 0;
        }
        .btn-outline {
            background: transparent;
            border: 1px solid #a78bfa;
        }
        .skills { display: flex; flex-wrap: wrap; gap: 12px; }
        .skills span {
            background: #1e293b;
            padding: 9px 16px;
            border-radius: 20px;
            color: #c4b5fd;
        }
        .card {
            background: #1e293b;
            padding: 22px;
            border-radius: 12px;
            margin: 18px 0;
        }
        footer {
            text-align: center;
            padding: 30px;
            color: #94a3b8;
        }
    </style>
</head>
<body>

<nav>
    <strong>Ye Phyo Ko</strong>
    <div>
        <a href="#about">About</a>
        <a href="#skills">Skills</a>
        <a href="/projects">Projects</a>
        <a href="#contact">Contact</a>
    </div>
</nav>

<main>
    <section class="hero">
        <p class="tag">HELLO, I'M</p>
        <h1>Ye Phyo Ko</h1>
        <h2>Laravel Backend Developer</h2>
        <p class="muted">
            I build reliable backend systems, RESTful APIs,
            and database-driven web applications using PHP and Laravel.
        </p>
        <a class="btn" href="/projects">View My Projects</a>
        <a class="btn btn-outline" href="#contact">Contact Me</a>
        <a class="btn btn-outline" href="/files/Ye_Phyo_Ko_CV.pdf" download>
            Download My CV
        </a>
    </section>

    <section id="about">
        <p class="tag">ABOUT ME</p>
        <h2>About Me</h2>
        <p>
            I am a PHP Laravel Backend Developer focused on building
            maintainable web applications and RESTful APIs.
            I enjoy solving technical problems, designing databases,
            and developing efficient backend solutions.
        </p>
    </section>

    <section id="skills">
        <p class="tag">TECHNICAL SKILLS</p>
        <h2>My Skills</h2>
        <div class="skills">
            <span>PHP</span>
            <span>Laravel</span>
            <span>MySQL</span>
            <span>JavaScript</span>
            <span>REST API</span>
            <span>Git</span>
            <span>Java</span>
            <span>Spring Boot</span>
            <span>Docker</span>
            <span>AWS Basics</span>
        </div>
    </section>

    <section id="projects">
        <p class="tag">MY WORK</p>
        <h2>Featured Projects</h2>
        <div class="card">
            <h3>The Branch</h3>
            <p class="muted">
                A web application developed with PHP, Laravel,
                MySQL and JavaScript, including backend features,
                API development and Google Authentication integration.
            </p>
            <a href="/projects">View Project Details →</a>
        </div>
        <a class="btn" href="/projects">View All Projects</a>
    </section>

    <section id="contact">
        <p class="tag">GET IN TOUCH</p>
        <h2>Contact Me</h2>
        <p class="muted">
            I am open to Laravel Backend Developer opportunities
            and international remote teams.
        </p>
        <a class="btn" href="mailto: yephyoko119@gmail.com">Email Me</a>
        <a class="btn btn-outline"
           href="https://github.com/yecphyo"
           target="_blank" rel="noopener">GitHub</a>
    </section>
</main>

<footer>
    © {{ date('Y') }} Ye Phyo Ko. All rights reserved.
</footer>

</body>
</html>
