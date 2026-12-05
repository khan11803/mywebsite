<?php
$page_title = 'Dashboard';
require_once 'includes/header.php';
require_login();

$user = current_user($conn);
if (!$user) {
    session_unset();
    session_destroy();
    header('Location: login.php');
    exit;
}
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <p class="eyebrow text-primary mb-2">Account demo</p>
        <h1 class="h2 mb-0">Welcome, <?= e($user['name']) ?>.</h1>
    </div>
    <a href="profile.php" class="btn btn-primary">Manage your profile</a>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <section class="card stat-card shadow-sm h-100">
            <div class="card-body">
                <h2 class="h6 text-muted mb-2">Signed in as</h2>
                <p class="h5 mb-0 text-break"><?= e($user['email']) ?></p>
            </div>
        </section>
    </div>
    <div class="col-md-6">
        <section class="card stat-card shadow-sm h-100">
            <div class="card-body">
                <h2 class="h6 text-muted mb-2">Account created</h2>
                <p class="h5 mb-0"><?= e(date('d M Y', strtotime($user['created_at']))) ?></p>
            </div>
        </section>
    </div>
</div>

<section class="card shadow-sm mb-4" aria-labelledby="privacy-title">
    <div class="card-body p-4">
        <p class="eyebrow text-primary mb-2">Privacy by default</p>
        <h2 class="h4" id="privacy-title">Your account is yours to manage.</h2>
        <p class="text-muted mb-0">
            This dashboard only displays your own account details. Other members’ names and
            email addresses are not exposed here.
        </p>
    </div>
</section>

<div class="d-flex flex-wrap gap-2">
    <a href="profile.php" class="btn btn-outline-primary">Update your details</a>
    <a href="index.php#projects" class="btn btn-outline-secondary">Back to portfolio</a>
</div>

<?php require_once 'includes/footer.php'; ?>
