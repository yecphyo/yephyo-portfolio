<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ye Phyo Ko | Laravel Backend Developer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --bg: #0b1220;
            --surface: #131f33;
            --border: #263750;
            --text: #f1f5f9;
            --muted: #b8c5d8;
            --blue: #38bdf8;
        }

        html { scroll-behavior: smooth; }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: Arial, sans-serif;
            line-height: 1.7;
        }

        .navbar {
            background: rgba(11,18,32,.96);
            border-bottom: 1px solid var(--border);
        }

        .navbar-brand { color: var(--blue) !important; font-weight: 700; }
        .nav-link { color: #dce6f3 !important; }
        .nav-link:hover { color: var(--blue) !important; }

        .hero {
            min-height: 560px;
            display: flex;
            align-items: center;
            padding: 100px 0;
        }

        .hero h1 {
            font-size: clamp(2.5rem, 7vw, 4.5rem);
            font-weight: 800;
            line-height: 1.15;
        }

        .accent { color: var(--blue); }
        .muted { color: var(--muted) !important; }

        .section {
            padding: 85px 0;
            scroll-margin-top: 65px;
        }

        .section-label {
            color: var(--blue);
            font-size: .9rem;
            font-weight: 700;
            letter-spacing: 2px;
        }

        .section-title {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .panel {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 28px;
            height: 100%;
        }

        .panel h3, .panel h4 {
            color: #fff;
            font-weight: 700;
        }

        .panel p { color: var(--muted); }

        .skill-tag {
            display: inline-block;
            background: #1d304b;
            border: 1px solid #344c6b;
            color: #e6f2ff;
            border-radius: 8px;
            padding: 8px 13px;
            margin: 5px 4px 5px 0;
            font-size: .92rem;
        }

        .btn-primary-custom {
            background: var(--blue);
            color: #07111f;
            border: 1px solid var(--blue);
            font-weight: 700;
            padding: 11px 22px;
        }

        .btn-primary-custom:hover {
            background: #7dd3fc;
            color: #07111f;
        }

        .btn-outline-custom {
            color: #eaf4ff;
            border: 1px solid #71849e;
            padding: 11px 22px;
        }

        .btn-outline-custom:hover {
            background: #263750;
            color: white;
        }

        @media(max-width: 768px) {
            .hero { min-height: auto; padding: 85px 0; }
            .section { padding: 60px 0; }
            .panel { padding: 22px; }
        }
    </style>
</head>

<body>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand" href="/">Ye Phyo Ko</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="#skills">Skills</a></li>
                <li class="nav-item"><a class="nav-link" href="#experience">Experience</a></li>
                <li class="nav-item"><a class="nav-link" href="#projects">Projects</a></li>
                <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero -->
<section class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-9">
                <p class="section-label mb-3">HELLO, I'M</p>
                <h1>Ye Phyo Ko</h1>
                <h2 class="accent fw-bold mt-3">Senior PHP / Laravel Backend Developer</h2>
                <p class="muted fs-5 mt-4 mb-4">
                    Backend developer with 8+ years of software development experience,
                    specializing in PHP, Laravel, REST APIs and database-driven applications.
                </p>
                <a href="#projects" class="btn btn-primary-custom me-2">View My Projects</a>
                <a href="/files/Ye_Phyo_Ko_CV.pdf" class="btn btn-outline-custom" target="_blank">Download CV</a>
            </div>
        </div>
    </div>
</section>

<!-- About -->
<section id="about" class="section">
    <div class="container">
        <p class="section-label">INTRODUCTION</p>
        <h2 class="section-title">About Me</h2>
        <div class="panel">
            <p class="mb-0">
                I am a backend software developer with professional experience
                building web applications and backend systems. My main expertise
                is PHP and Laravel, including REST API development, database
                design, authentication, application maintenance and performance
                improvement. I also have experience working with Java and
                Spring Boot. I enjoy solving technical problems and building
                reliable software.
            </p>
        </div>
    </div>
</section>

<!-- Skills -->
<section id="skills" class="section">
    <div class="container">
        <p class="section-label">WHAT I USE</p>
        <h2 class="section-title">Technical Skills</h2>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="panel">
                    <h4><i class="bi bi-code-slash accent me-2"></i>Backend</h4>
                    <div class="mt-3">
                        <span class="skill-tag">PHP</span>
                        <span class="skill-tag">Laravel</span>
                        <span class="skill-tag">Java</span>
                        <span class="skill-tag">Spring Boot</span>
                        <span class="skill-tag">REST API</span>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="panel">
                    <h4><i class="bi bi-window-stack accent me-2"></i>Frontend</h4>
                    <div class="mt-3">
                        <span class="skill-tag">JavaScript</span>
                        <span class="skill-tag">Vue.js</span>
                        <span class="skill-tag">React</span>
                        <span class="skill-tag">Livewire</span>
                        <span class="skill-tag">jQuery</span>
                        <span class="skill-tag">HTML</span>
                        <span class="skill-tag">CSS</span>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="panel">
                    <h4><i class="bi bi-database accent me-2"></i>Database & Tools</h4>
                    <div class="mt-3">
                        <span class="skill-tag">MySQL</span>
                        <span class="skill-tag">PostgreSQL</span>
                        <span class="skill-tag">Git</span>
                        <span class="skill-tag">Docker</span>
                        <span class="skill-tag">AWS Basics</span>
                        <span class="skill-tag">Unit Testing</span>
                        <span class="skill-tag">Agile</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Experience -->
<section id="experience" class="section">
    <div class="container">
        <p class="section-label">CAREER JOURNEY</p>
        <h2 class="section-title">Work Experience</h2>

        <div class="row g-4">
            <div class="col-md-8">
                <div class="panel">
                    <p class="section-label mb-2">2019 – JULY 2026</p>
                    <h3>Senior Software Developer</h3>
                    <h5 class="accent">Innovasia MJ</h5>
                    <p class="mt-3">
                        Developed and maintained web applications using
                        PHP and Laravel, focusing on backend architecture,
                        business logic and reliable application functionality.
                    </p>
                    <ul class="muted mt-3">
                        <li>Designed and developed RESTful APIs for application features and integrations.</li>
                        <li>Implemented backend business logic, authentication and authorization.</li>
                        <li>Designed and maintained relational databases using MySQL and PostgreSQL.</li>
                        <li>Investigated bugs, identified root causes and delivered reliable fixes.</li>
                        <li>Improved application performance and maintained existing systems.</li>
                        <li>Collaborated with team members throughout development and code review.</li>
                    </ul>
                    <div>
                        <span class="skill-tag">PHP</span>
                        <span class="skill-tag">Laravel</span>
                        <span class="skill-tag">MySQL</span>
                        <span class="skill-tag">REST API</span>
                        <span class="skill-tag">JavaScript</span>
                        <span class="skill-tag">Git</span>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="panel">
                    <p class="section-label mb-2">2018 – 2019</p>
                    <h3>Java Developer</h3>
                    <h5 class="accent">Shingenki Ltd.</h5>
                    <p class="mt-3">
                        Developed web applications and RESTful backend
                        services using Java, Spring Boot, and Vue.js.
                    </p>
                    <ul class="muted mt-3">
                        <li>Developed web applications using Java, Spring Boot, and Vue.js.</li>
                        <li>Integrated backend services with frontend applications.</li>
                        <li>Worked with application data using MySQL.</li>
                        <li>Participated in requirements gathering, development, testing, deployment, and maintenance.</li>
                    </ul>
                    <div>
                        <span class="skill-tag">Java</span>
                        <span class="skill-tag">Spring Boot</span>
                        <span class="skill-tag">Vue.js</span>
                        <span class="skill-tag">REST API</span>
                        <span class="skill-tag">MySQL</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Projects -->
<section id="projects" class="section">
    <div class="container">
        <p class="section-label">SELECTED WORK</p>
        <h2 class="section-title">Featured Projects</h2>
        <p class="muted mb-4">
            Applications and systems I have contributed to developing.
        </p>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="panel">
                    <span class="section-label">01 / LARAVEL</span>
                    <h3 class="mt-3">The Branch</h3>
                    <h6 class="muted">Room Rental & Booking System</h6>
                    <p class="mt-3">
                        Room availability, reservation workflows,
                        booking business logic, database structures
                        and REST API development.
                    </p>
                    <div class="mb-3">
                        <span class="skill-tag">PHP</span>
                        <span class="skill-tag">Laravel</span>
                        <span class="skill-tag">MySQL</span>
                        <span class="skill-tag">JavaScript</span>
                    </div>
                    <a href="/projects/the-branch" class="btn btn-outline-custom">
                        View Project Details
                    </a>
                </div>
            </div>

            <div class="col-md-6">
                <div class="panel">
                    <span class="section-label">02 / LARAVEL</span>
                    <h3 class="mt-3">Real-time Messaging</h3>
                    <h6 class="muted">Chat System</h6>
                    <p class="mt-3">
                        A messaging application with backend messaging
                        features and real-time communication functionality.
                    </p>
                    <div class="mb-3">
                        <span class="skill-tag">PHP</span>
                        <span class="skill-tag">Laravel</span>
                        <span class="skill-tag">JavaScript</span>
                        <span class="skill-tag">MySQL</span>
                    </div>
                    <a href="/projects/real-time-messaging-chat-system" class="btn btn-outline-custom">
                        View Project Details
                    </a>
                </div>
            </div>

            <div class="col-md-6">
                <div class="panel">
                    <span class="section-label">03 / JAVA</span>
                    <h3 class="mt-3">Hostel Booking System</h3>
                    <h6 class="muted">Booking & Management System</h6>
                    <p class="mt-3">
                        A hostel booking and management application
                        developed with Java backend technologies.
                    </p>
                    <div class="mb-3">
                        <span class="skill-tag">Java</span>
                        <span class="skill-tag">Spring Boot</span>
                        <span class="skill-tag">Vue.js</span>
                        <span class="skill-tag">MySQL</span>
                    </div>
                    <a href="/projects/hostel-booking-management-system" class="btn btn-outline-custom">
                        View Project Details
                    </a>
                </div>
            </div>

            <div class="col-md-6">
                <div class="panel">
                    <span class="section-label">04 / LARAVEL</span>
                    <h3 class="mt-3">Good Asahi</h3>
                    <h6 class="muted">Social Interaction Application</h6>
                    <p class="mt-3">
                        Implemented authentication and authorization,
                        image uploads, comments and likes with API
                        integration and JavaScript updates.
                    </p>
                    <div class="mb-3">
                        <span class="skill-tag">PHP</span>
                        <span class="skill-tag">Laravel</span>
                        <span class="skill-tag">REST API</span>
                        <span class="skill-tag">JavaScript</span>
                    </div>
                    <a href="/projects/good-asahi" class="btn btn-outline-custom">
                        View Project Details
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact -->
<section id="contact" class="section">
    <div class="container">
        <div class="panel text-center p-4 p-md-5">
            <p class="section-label">GET IN TOUCH</p>
            <h2 class="section-title">Let's Work Together</h2>
            <p class="muted">
                I am open to PHP / Laravel Backend Developer opportunities.
            </p>

            <div class="d-flex justify-content-center flex-wrap gap-3 mt-4">
                <a href="mailto:yephyoko199@gmail.com"
                   class="btn btn-primary-custom">
                    <i class="bi bi-envelope me-2"></i>Email Me
                </a>

                <a href="https://github.com/yecphyo"
                   target="_blank"
                   class="btn btn-outline-custom">
                    <i class="bi bi-github me-2"></i>GitHub
                </a>

                <a href="/files/Ye_Phyo_Ko_CV.pdf"
                   target="_blank"
                   class="btn btn-outline-custom">
                    <i class="bi bi-file-earmark-pdf me-2"></i>Download CV
                </a>
            </div>

            <p class="muted mt-4 mb-0">
                Yangon, Myanmar · yephyoko199@gmail.com
            </p>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="py-4 text-center border-top"
        style="border-color: var(--border) !important;">
    <p class="muted mb-0">
        © {{ date('Y') }} Ye Phyo Ko. Built with Laravel & Bootstrap.
    </p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
