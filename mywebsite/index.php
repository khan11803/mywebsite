<?php
$page_title = 'Portfolio';
$page_description = 'Aamir Muhammad — junior web developer building practical web applications with PHP, MySQL and frontend technologies.';
$public_page = true;
require_once 'includes/header.php';
?>

<section class="hero portfolio-hero mb-5" aria-labelledby="hero-title">
    <div class="hero-content">
        <p class="eyebrow mb-3">Web Developer · PHP · Front End</p>
        <h1 class="display-4 mb-3" id="hero-title">Hi, I’m Aamir Muhammad.</h1>
        <p class="lead mb-4">
            I build practical web applications with PHP, MySQL and frontend technologies —
            with a focus on useful interfaces, reliable workflows and thoughtful handling of user data.
        </p>
        <div class="d-flex flex-wrap gap-2">
            <a href="#projects" class="btn btn-light btn-lg">Explore my projects</a>
            <a href="https://github.com/khan11803" class="btn btn-outline-light btn-lg"
               target="_blank" rel="noopener noreferrer">Visit my GitHub</a>
        </div>
        <p class="availability-note mt-4 mb-0">
            Open to junior web developer, PHP developer and front-end developer opportunities.
        </p>
    </div>
    <div class="hero-mark" aria-hidden="true">&lt;/&gt;</div>
</section>

<section class="mb-5" aria-labelledby="about-title">
    <div class="section-heading">
        <p class="eyebrow text-primary mb-2">A little about me</p>
        <h2 class="h1 mb-3" id="about-title">Building by doing.</h2>
    </div>
    <div class="row g-4 align-items-stretch">
        <div class="col-lg-7">
            <div class="card h-100 shadow-sm">
                <div class="card-body p-4 p-lg-5">
                    <p class="lead mb-3">
                        I’m an early-career developer building hands-on projects that bring
                        together a clear user experience and dependable application logic.
                    </p>
                    <p class="text-muted mb-0">
                        My current work includes a PHP and MySQL account-management app and a
                        Python tool for matching resumes to job descriptions. I’m interested in
                        junior web, PHP and front-end roles where I can keep learning and contribute
                        to real products.
                    </p>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card h-100 shadow-sm">
                <div class="card-body p-4">
                    <h3 class="h5 mb-3">What I work with</h3>
                    <div class="skill-group">
                        <h4 class="small text-muted text-uppercase">Front end</h4>
                        <div class="d-flex flex-wrap gap-2">
                            <span class="skill-chip">HTML</span>
                            <span class="skill-chip">CSS</span>
                            <span class="skill-chip">JavaScript</span>
                            <span class="skill-chip">Bootstrap</span>
                        </div>
                    </div>
                    <div class="skill-group">
                        <h4 class="small text-muted text-uppercase">Back end &amp; data</h4>
                        <div class="d-flex flex-wrap gap-2">
                            <span class="skill-chip">PHP</span>
                            <span class="skill-chip">MySQL</span>
                            <span class="skill-chip">Python</span>
                            <span class="skill-chip">Flask</span>
                        </div>
                    </div>
                    <div class="skill-group mb-0">
                        <h4 class="small text-muted text-uppercase">Practices in my projects</h4>
                        <div class="d-flex flex-wrap gap-2">
                            <span class="skill-chip">Responsive layouts</span>
                            <span class="skill-chip">Server-side validation</span>
                            <span class="skill-chip">Prepared statements</span>
                            <span class="skill-chip">Password hashing</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="mb-5" id="projects" aria-labelledby="projects-title">
    <div class="section-heading d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <p class="eyebrow text-primary mb-2">Selected work</p>
            <h2 class="h1 mb-0" id="projects-title">Projects that show how I build.</h2>
        </div>
        <a href="https://github.com/khan11803" target="_blank" rel="noopener noreferrer"
           class="text-decoration-none">More on GitHub <span aria-hidden="true">&rarr;</span></a>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <article class="card project-card h-100 shadow-sm">
                <div class="project-accent" aria-hidden="true">
                    <span class="project-number">01</span>
                    <span class="project-symbol">MATCH</span>
                </div>
                <div class="card-body p-4">
                    <p class="eyebrow text-primary mb-2">Python · Flask · Resume tooling</p>
                    <h3 class="h4">AI Job-Match Automator</h3>
                    <p class="text-muted">
                        An offline web app that compares a resume with a job description, highlights
                        skill gaps and helps create an evidence-based tailored resume draft.
                    </p>
                    <ul class="project-points">
                        <li>Extracts text from PDFs and scanned images using OCR support.</li>
                        <li>Uses local matching logic; resume content stays on the user’s machine.</li>
                        <li>Provides a formatted resume preview and browser-based PDF output.</li>
                    </ul>
                    <div class="d-flex flex-wrap gap-2 mt-4">
                        <a class="btn btn-primary" href="https://github.com/khan11803/ai-job-match-automator"
                           target="_blank" rel="noopener noreferrer">View source on GitHub</a>
                    </div>
                </div>
            </article>
        </div>

        <div class="col-lg-6">
            <article class="card project-card h-100 shadow-sm">
                <div class="project-accent project-accent-secondary" aria-hidden="true">
                    <span class="project-number">02</span>
                    <span class="project-symbol">ACCOUNT</span>
                </div>
                <div class="card-body p-4">
                    <p class="eyebrow text-primary mb-2">PHP · MySQL · Bootstrap</p>
                    <h3 class="h4">Account Management Demo</h3>
                    <p class="text-muted">
                        A full-stack sample app for registration, login and self-service profile
                        management, with the account experience kept separate from this portfolio.
                    </p>
                    <ul class="project-points">
                        <li>Uses prepared statements, server-side validation and hashed passwords.</li>
                        <li>Includes session-based authentication and CSRF-protected account actions.</li>
                        <li>Limits the dashboard to the signed-in user’s own account details.</li>
                    </ul>
                    <div class="d-flex flex-wrap gap-2 mt-4">
                        <a class="btn btn-primary" href="app.php">Explore the app</a>
                        <a class="btn btn-outline-primary"
                           href="https://github.com/khan11803/mywebsite/tree/main/mywebsite"
                           target="_blank" rel="noopener noreferrer">View source</a>
                    </div>
                    <p class="small text-muted mt-3 mb-0">
                        The account demo requires PHP and MySQL; see the project README to run it locally.
                    </p>
                </div>
            </article>
        </div>
    </div>
</section>

<section class="contact-panel mb-4" id="contact" aria-labelledby="contact-title">
    <div>
        <p class="eyebrow mb-2">Let’s connect</p>
        <h2 class="h3 mb-2" id="contact-title">Interested in working together?</h2>
        <p class="mb-0">I’m open to entry-level opportunities across web development, PHP and front-end work.</p>
    </div>
    <a class="btn btn-light btn-lg flex-shrink-0" href="https://github.com/khan11803"
       target="_blank" rel="noopener noreferrer">Contact me on GitHub</a>
</section>

<?php require_once 'includes/footer.php'; ?>
