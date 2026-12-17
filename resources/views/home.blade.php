
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Ye Phyo Ko | Laravel Backend Developer</title>

                <style>
                        * {
                                        margin: 0;
                                                    padding: 0;
                                                                box-sizing: border-box;
                        }

                                body {
                                                font-family: Arial, sans-serif;
                                                            background: #0b1120;
                                                                        color: #fff;
                                                                                    line-height: 1.6;
                                }

                                        nav {
                                                        display: flex;
                                                                    justify-content: space-between;
                                                                                align-items: center;
                                                                                            padding: 25px 8%;
                                                                                                        border-bottom: 1px solid #263147;
                                        }

                                                .logo {
                                                                font-size: 22px;
                                                                            font-weight: bold;
                                                                                        color: #a78bfa;
                                                }

                                                        nav a {
                                                                        color: #cbd5e1;
                                                                                    text-decoration: none;
                                                                                                margin-left: 20px;
                                                        }

                                                                .hero {
                                                                                min-height: 75vh;
                                                                                            display: flex;
                                                                                                        flex-direction: column;
                                                                                                                    justify-content: center;
                                                                                                                                padding: 80px 10%;
                                                                }

                                                                        .hero span {
                                                                                        color: #a78bfa;
                                                                        }

                                                                                .hero h1 {
                                                                                                font-size: clamp(36px, 7vw, 65px);
                                                                                                            margin: 15px 0;
                                                                                }

                                                                                        .hero h2 {
                                                                                                        color: #94a3b8;
                                                                                                                    font-size: 24px;
                                                                                        }

                                                                                                .hero p {
                                                                                                                color: #cbd5e1;
                                                                                                                            max-width: 600px;
                                                                                                                                        margin: 20px 0 30px;
                                                                                                }

                                                                                                        .btn {
                                                                                                                        display: inline-block;
                                                                                                                                    padding: 12px 25px;
                                                                                                                                                background: #8b5cf6;
                                                                                                                                                            color: white;
                                                                                                                                                                        text-decoration: none;
                                                                                                                                                                                    border-radius: 8px;
                                                                                                                                                                                                margin-right: 10px;
                                                                                                        }

                                                                                                                .btn-outline {
                                                                                                                                background: transparent;
                                                                                                                                            border: 1px solid #8b5cf6;
                                                                                                                }

                                                                                                                        .skills {
                                                                                                                                        padding: 50px 10%;
                                                                                                                                                    background: #111c30;
                                                                                                                        }

                                                                                                                                .skills h2 {
                                                                                                                                                margin-bottom: 25px;
                                                                                                                                }

                                                                                                                                        .skill-list {
                                                                                                                                                        display: flex;
                                                                                                                                                                    flex-wrap: wrap;
                                                                                                                                                                                gap: 12px;
                                                                                                                                        }

                                                                                                                                                .skill {
                                                                                                                                                                padding: 10px 20px;
                                                                                                                                                                            background: #263147;
                                                                                                                                                                                        border-radius: 6px;
                                                                                                                                                                                                    color: #c4b5fd;
                                                                                                                                                }

                                                                                                                                                        footer {
                                                                                                                                                                        padding: 30px;
                                                                                                                                                                                    text-align: center;
                                                                                                                                                                                                color: #94a3b8;
                                                                                                                                                        }

                                                                                                                                                                @media (max-width: 600px) {
                                                                                                                                                                                nav {
                                                                                                                                                                                                    padding: 20px 5%;
                                                                                                                                                                                }

                                                                                                                                                                                            nav a {
                                                                                                                                                                                                                margin-left: 8px;
                                                                                                                                                                                                                                font-size: 12px;
                                                                                                                                                                                            }

                                                                                                                                                                                                        .hero {
                                                                                                                                                                                                                            padding: 70px 7%;
                                                                                                                                                                                                        }
                                                                                                                                                                }
                                                                                                                                                                    </style>
                                                                                                                                                                    </head>

                                                                                                                                                                    <body>

                                                                                                                                                                        <nav>
                                                                                                                                                                                <div class="logo">Ye Phyo Ko</div>

                                                                                                                                                                                        <div>
                                                                                                                                                                                                    <a href="#home">Home</a>
                                                                                                                                                                                                                <a href="#skills">Skills</a>
                                                                                                                                                                                                                            <a href="#contact">Contact</a>
                                                                                                                                                                                                                                    </div>
                                                                                                                                                                                                                                        </nav>

                                                                                                                                                                                                                                            <section class="hero" id="home">

                                                                                                                                                                                                                                                    <span>Hello, I'm</span>

                                                                                                                                                                                                                                                            <h1>Ye Phyo Ko</h1>

                                                                                                                                                                                                                                                                    <h2>Laravel Backend Developer</h2>

                                                                                                                                                                                                                                                                            <p>
                                                                                                                                                                                                                                                                                        I am a Backend Developer specializing in
                                                                                                                                                                                                                                                                                                    PHP and Laravel. I build scalable web applications,
                                                                                                                                                                                                                                                                                                                RESTful APIs and database-driven systems.
                                                                                                                                                                                                                                                                                                                        </p>

                                                                                                                                                                                                                                                                                                                                <div>
                                                                                                                                                                                                                                                                                                                                            <a href="#skills" class="btn">
                                                                                                                                                                                                                                                                                                                                                            My Skills
                                                                                                                                                                                                                                                                                                                                                                        </a>

                                                                                                                                                                                                                                                                                                                                                                                    <a href="#contact" class="btn btn-outline">
                                                                                                                                                                                                                                                                                                                                                                                                    Contact Me
                                                                                                                                                                                                                                                                                                                                                                                                                </a>
                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                            </section>

                                                                                                                                                                                                                                                                                                                                                                                                                                <section class="skills" id="skills">

                                                                                                                                                                                                                                                                                                                                                                                                                                        <h2>Technical Skills</h2>

                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="skill-list">
                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="skill">PHP</div>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="skill">Laravel</div>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="skill">MySQL</div>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="skill">JavaScript</div>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="skill">REST API</div>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="skill">Git</div>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="skill">Docker</div>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="skill">Java</div>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </section>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <footer id="contact">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <p>Contact: your-email@example.com</p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p>© 2026 Ye Phyo Ko. All Rights Reserved.</p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </footer>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </body>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </html>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    
                                                                                                                                                                                }
                        }