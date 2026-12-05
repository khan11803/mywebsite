<?php
$page_title = 'Account Management Demo';
$page_description = 'Explore a PHP and MySQL account-management sample with registration, login and profile management.';
$public_page = true;
require_once 'includes/header.php';
?>

<section class="hero app-hero mb-5" aria-labelledby="app-title">
    <div class="hero-content">
        <p class="eyebrow mb-3">Featured project · PHP &amp; MySQL</p>
        <h1 class="display-5 mb-3" id="app-title">Account Management Demo</h1>
        <p class="lead mb-4">
            A small full-stack sample demonstrating registration, secure sign-in,
            account updates and session-based navigation.
        </p>
        <div class="d-flex flex-wrap gap-2">
            <a href="register.php" class="btn btn-light btn-lg">Create a test account</a>
            <a href="index.php#projects" class="btn btn-outline-light btn-lg">Back to portfolio</a>
        </div>
    </div>
</section>

<section class="mb-5" aria-labelledby="features-title">
    <div class="section-heading mb-4">
        <p class="eyebrow text-primary mb-2">Inside the project</p>
        <h2 class="h1 mb-0" id="features-title">A complete account workflow.</h2>
    </div>
    <div class="row g-4">
        <div class="col-md-6 col-xl-3">
            <article class="card feature-card h-100 shadow-sm">
                <div class="card-body p-4">
                    <div class="feature-icon bg-primary mb-3" aria-hidden="true">&#9998;</div>
                    <h3 class="h5">Registration</h3>
                    <p class="card-text text-muted mb-0">
                        Validates submitted fields on the server and hashes passwords before storing them.
                    </p>
                </div>
            </article>
        </div>
        <div class="col-md-6 col-xl-3">
            <article class="card feature-card h-100 shadow-sm">
                <div class="card-body p-4">
                    <div class="feature-icon bg-success mb-3" aria-hidden="true">&#128272;</div>
                    <h3 class="h5">Authentication</h3>
                    <p class="card-text text-muted mb-0">
                        Uses prepared database queries, password verification and regenerated sessions.
                    </p>
                </div>
            </article>
        </div>
        <div class="col-md-6 col-xl-3">
            <article class="card feature-card h-100 shadow-sm">
                <div class="card-body p-4">
                    <div class="feature-icon bg-info mb-3" aria-hidden="true">&#128221;</div>
                    <h3 class="h5">Profile management</h3>
                    <p class="card-text text-muted mb-0">
                        Lets a signed-in user update their own profile and change their password.
                    </p>
                </div>
            </article>
        </div>
        <div class="col-md-6 col-xl-3">
            <article class="card feature-card h-100 shadow-sm">
                <div class="card-body p-4">
                    <div class="feature-icon bg-dark mb-3" aria-hidden="true">&#128274;</div>
                    <h3 class="h5">Request protection</h3>
                    <p class="card-text text-muted mb-0">
                        Applies CSRF tokens to sign-in, registration and account-changing actions.
                    </p>
                </div>
            </article>
        </div>
    </div>
</section>

<section class="card shadow-sm mb-4">
    <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <p class="eyebrow text-primary mb-2">Try it yourself</p>
            <h2 class="h4 mb-1">Create a fresh test account to explore the workflow.</h2>
            <p class="text-muted mb-0">This demo requires a configured PHP and MySQL environment.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="register.php" class="btn btn-primary">Register</a>
            <a href="login.php" class="btn btn-outline-primary">Log in</a>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
