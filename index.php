<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Troilus A. Sedoguio - Full Stack Developer specializing in PHP, Laravel, and modern web development">
    <title>Troilus A. Sedoguio | Full Stack Developer</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg-primary: #0a0e27;
            --bg-secondary: #141b3d;
            --bg-card: #1a2347;
            --text-primary: #e4e6eb;
            --text-secondary: #b0b3c1;
            --accent: #6366f1;
            --accent-hover: #818cf8;
            --gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
        }

        [data-theme="light"] {
            --bg-primary: #f8f9fa;
            --bg-secondary: #ffffff;
            --bg-card: #ffffff;
            --text-primary: #1a1a1a;
            --text-secondary: #4a5568;
            --accent: #5b21b6;
            --accent-hover: #7c3aed;
            --shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--bg-primary);
            color: var(--text-primary);
            line-height: 1.6;
            transition: background 0.3s ease, color 0.3s ease;
        }

        /* Navigation */
        .navbar {
            background: var(--bg-secondary);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nav-link {
            color: var(--text-secondary);
            font-weight: 500;
            margin: 0 0.5rem;
            transition: color 0.3s ease;
        }

        .nav-link:hover {
            color: var(--accent);
        }

        .theme-toggle {
            background: var(--bg-card);
            border: none;
            color: var(--text-primary);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .theme-toggle:hover {
            transform: scale(1.1);
            background: var(--accent);
        }

        /* Hero Section */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: var(--gradient);
            border-radius: 50%;
            filter: blur(100px);
            opacity: 0.15;
            top: -200px;
            right: -200px;
            animation: float 20s infinite ease-in-out;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0); }
            50% { transform: translate(-50px, 50px); }
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .hero h1 {
            font-size: clamp(2.5rem, 8vw, 4.5rem);
            font-weight: 800;
            margin-bottom: 1rem;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: fadeInUp 1s ease;
        }

        .hero h2 {
            font-size: clamp(1.5rem, 4vw, 2rem);
            font-weight: 600;
            color: var(--accent);
            margin-bottom: 1rem;
            animation: fadeInUp 1s ease 0.2s backwards;
        }

        .hero p {
            font-size: clamp(1rem, 2vw, 1.25rem);
            color: var(--text-secondary);
            max-width: 600px;
            animation: fadeInUp 1s ease 0.4s backwards;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .cta-buttons {
            margin-top: 2rem;
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            animation: fadeInUp 1s ease 0.6s backwards;
        }

        .btn-primary-custom {
            background: var(--gradient);
            border: none;
            padding: 0.875rem 2rem;
            font-weight: 600;
            border-radius: 50px;
            color: white;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
            color: white;
        }

        .btn-outline-custom {
            border: 2px solid var(--accent);
            padding: 0.875rem 2rem;
            font-weight: 600;
            border-radius: 50px;
            color: var(--accent);
            background: transparent;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-outline-custom:hover {
            background: var(--accent);
            color: white;
            transform: translateY(-2px);
        }

        /* Section Styles */
        section {
            padding: 5rem 0;
            position: relative;
        }

        .section-title {
            font-size: clamp(2rem, 5vw, 3rem);
            font-weight: 700;
            margin-bottom: 3rem;
            text-align: center;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 4px;
            background: var(--gradient);
            border-radius: 2px;
        }

        /* About Section */
        .about-content {
            max-width: 800px;
            margin: 0 auto;
            background: var(--bg-card);
            padding: 3rem;
            border-radius: 20px;
            box-shadow: var(--shadow);
            transition: transform 0.3s ease;
        }

        .about-content:hover {
            transform: translateY(-5px);
        }

        .about-content p {
            color: var(--text-secondary);
            font-size: 1.1rem;
            line-height: 1.8;
        }

        /* Skills Section */
        .skills-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 2rem;
            max-width: 900px;
            margin: 0 auto;
        }

        .skill-card {
            background: var(--bg-card);
            padding: 2rem 1rem;
            border-radius: 15px;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: var(--shadow);
        }

        .skill-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 50px rgba(99, 102, 241, 0.2);
        }

        .skill-card i {
            font-size: 3rem;
            margin-bottom: 1rem;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .skill-card h4 {
            font-size: 1rem;
            font-weight: 600;
            color: var(--text-primary);
        }

        .skill-badge {
            display: inline-block;
            font-size: 0.75rem;
            color: var(--accent);
            background: rgba(99, 102, 241, 0.1);
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            margin-top: 0.5rem;
        }

        /* Projects Section */
        .project-card {
            background: var(--bg-card);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .project-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 60px rgba(99, 102, 241, 0.3);
        }

        .project-header {
            background: var(--gradient);
            padding: 2rem;
            min-height: 120px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .project-header i {
            font-size: 3rem;
            color: white;
        }

        .project-body {
            padding: 2rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .project-card h3 {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: var(--text-primary);
        }

        .project-card p {
            color: var(--text-secondary);
            margin-bottom: 1.5rem;
            flex-grow: 1;
        }

        .tech-stack {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .tech-tag {
            background: rgba(99, 102, 241, 0.1);
            color: var(--accent);
            padding: 0.375rem 0.875rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .project-link {
            color: var(--accent);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .project-link:hover {
            color: var(--accent-hover);
            gap: 0.75rem;
        }

        /* Contact Section */
        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            max-width: 900px;
            margin: 0 auto;
        }

        .contact-card {
            background: var(--bg-card);
            padding: 2.5rem;
            border-radius: 20px;
            text-align: center;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
        }

        .contact-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 50px rgba(99, 102, 241, 0.2);
        }

        .contact-card i {
            font-size: 3rem;
            margin-bottom: 1rem;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .contact-card h4 {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--text-primary);
        }

        .contact-card a {
            color: var(--text-secondary);
            text-decoration: none;
            transition: color 0.3s ease;
            word-break: break-all;
        }

        .contact-card a:hover {
            color: var(--accent);
        }

        /* Footer */
        footer {
            background: var(--bg-secondary);
            padding: 2rem 0;
            text-align: center;
            color: var(--text-secondary);
            margin-top: 5rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .navbar-collapse {
                background: var(--bg-card);
                padding: 1rem;
                border-radius: 10px;
                margin-top: 1rem;
            }

            .cta-buttons {
                flex-direction: column;
            }

            .btn-primary-custom,
            .btn-outline-custom {
                width: 100%;
                text-align: center;
            }

            .about-content {
                padding: 2rem;
            }

            .skills-grid {
                grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
                gap: 1rem;
            }
        }

        /* Smooth scroll */
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>
<body data-theme="dark">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="#home">TS</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#skills">Skills</a></li>
                    <li class="nav-item"><a class="nav-link" href="#projects">Projects</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                    <li class="nav-item ms-3">
                        <button class="theme-toggle" id="themeToggle" aria-label="Toggle theme">
                            <i class="fas fa-sun"></i>
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 hero-content">
                    <h1>Troilus A. Sedoguio</h1>
                    <h2>Full Stack Developer</h2>
                    <p>Designing and developing modern, scalable web systems</p>
                    <div class="cta-buttons">
                        <a href="#projects" class="btn-primary-custom">View My Work</a>
                        <a href="#contact" class="btn-outline-custom">Get In Touch</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about">
        <div class="container">
            <h2 class="section-title">About Me</h2>
            <div class="about-content">
                <p>I am a Full Stack Web Developer with 1–2 years of experience building web applications using vanilla PHP with an OOP and MVC architecture. I have hands-on experience designing structured, maintainable codebases and developing dynamic, database-driven applications.</p>
                <p>Currently, I am expanding my skill set by learning Laravel, with a strong focus on modern backend development practices, clean architecture, and scalable application design. I have been working with MySQL throughout my development journey, handling database design, queries, and integrations efficiently.</p>
                <p>I am passionate about writing clean, readable code, continuously improving my skills, and building reliable web applications that solve real-world problems.</p>
            </div>
        </div>
    </section>

    <!-- Skills Section -->
    <section id="skills">
        <div class="container">
            <h2 class="section-title">Skills & Technologies</h2>
            <div class="skills-grid">
                <div class="skill-card">
                    <i class="fab fa-html5"></i>
                    <h4>HTML5</h4>
                </div>
                <div class="skill-card">
                    <i class="fab fa-css3-alt"></i>
                    <h4>CSS3</h4>
                </div>
                <div class="skill-card">
                    <i class="fab fa-js"></i>
                    <h4>JavaScript</h4>
                </div>
                <div class="skill-card">
                    <i class="fab fa-php"></i>
                    <h4>PHP</h4>
                </div>
                <div class="skill-card">
                    <i class="fab fa-laravel"></i>
                    <h4>Laravel</h4>
                    <span class="skill-badge">Learning</span>
                </div>
                <div class="skill-card">
                    <i class="fas fa-database"></i>
                    <h4>MySQL</h4>
                </div>
                <div class="skill-card">
                    <i class="fab fa-bootstrap"></i>
                    <h4>Bootstrap 5</h4>
                </div>
                <div class="skill-card">
                    <i class="fab fa-git-alt"></i>
                    <h4>Git</h4>
                </div>
                <div class="skill-card">
                    <i class="fas fa-code"></i>
                    <h4>jQuery</h4>
                </div>
            </div>
        </div>
    </section>

    <!-- Projects Section -->
    <section id="projects">
        <div class="container">
            <h2 class="section-title">Featured Projects</h2>
            <div class="row g-4">
                <div class="col-md-6 col-lg-6">
                    <div class="project-card">
                        <div class="project-header">
                            <i class="fas fa-hand-holding-usd"></i>
                        </div>
                        <div class="project-body">
                            <h3>Lending System</h3>
                            <p>A web-based lending system designed to manage loans, borrowers, and repayment records efficiently. The system includes user authentication, loan management, payment tracking, and basic reporting to ensure accurate and organized financial records.</p>
                            <div class="tech-stack">
                                <span class="tech-tag">PHP OOP</span>
                                <span class="tech-tag">MySQL</span>
                                <span class="tech-tag">Bootstrap 5</span>
                                <span class="tech-tag">jQuery</span>
                            </div>
                            <a href="#contact" class="project-link">
                                Request Live Demo <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <!-- Placeholder for future projects -->
                <div class="col-md-6 col-lg-6">
                    <div class="project-card">
                        <div class="project-header">
                            <i class="fas fa-rocket"></i>
                        </div>
                        <div class="project-body">
                            <h3>More Projects Coming Soon</h3>
                            <p>I'm continuously working on new projects and learning new technologies. Check back soon to see what I've been building with Laravel and other modern frameworks.</p>
                            <div class="tech-stack">
                                <span class="tech-tag">Laravel</span>
                                <span class="tech-tag">Vue.js</span>
                                <span class="tech-tag">API Development</span>
                            </div>
                            <a href="https://github.com/troilussedoguio" target="_blank" class="project-link">
                                View GitHub <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact">
        <div class="container">
            <h2 class="section-title">Get In Touch</h2>
            <div class="contact-grid">
                <div class="contact-card">
                    <i class="fas fa-envelope"></i>
                    <h4>Email</h4>
                    <a href="mailto:troilussedoguio@gmail.com">troilussedoguio@gmail.com</a>
                </div>
                <div class="contact-card">
                    <i class="fab fa-github"></i>
                    <h4>GitHub</h4>
                    <a href="https://github.com/troilussedoguio" target="_blank">github.com/troilussedoguio</a>
                </div>
                <div class="contact-card">
                    <i class="fab fa-linkedin"></i>
                    <h4>LinkedIn</h4>
                    <a href="https://www.linkedin.com/in/troilus-sedoguio-435892165/" target="_blank">Connect with me</a>
                </div>
                <div class="contact-card">
                    <i class="fas fa-phone"></i>
                    <h4>Phone No.</h4>
                    <a href="viber://chat?number=%2B639474818043" target="_blank">Contact/Message me</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; 2024 Troilus A. Sedoguio. Built with passion and code.</p>
        </div>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script>
        // Theme Toggle
        const themeToggle = document.getElementById('themeToggle');
        const body = document.body;
        const icon = themeToggle.querySelector('i');

        themeToggle.addEventListener('click', () => {
            const currentTheme = body.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            
            body.setAttribute('data-theme', newTheme);
            icon.className = newTheme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
            
            localStorage.setItem('theme', newTheme);
        });

        // Load saved theme
        const savedTheme = localStorage.getItem('theme') || 'dark';
        body.setAttribute('data-theme', savedTheme);
        icon.className = savedTheme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';

        // Smooth scroll for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                    // Close mobile menu if open
                    const navbarCollapse = document.querySelector('.navbar-collapse');
                    if (navbarCollapse.classList.contains('show')) {
                        bootstrap.Collapse.getInstance(navbarCollapse).hide();
                    }
                }
            });
        });

        // Add animation on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        document.querySelectorAll('.skill-card, .project-card, .contact-card, .about-content').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(el);
        });
    </script>
</body>
</html>