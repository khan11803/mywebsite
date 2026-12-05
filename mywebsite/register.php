<?php
/**
 * register.php — User registration with validation and password hashing.
 */
$page_title = 'Register';
require_once 'includes/header.php';
redirect_if_logged_in();

$errors = [];
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Security check failed. Please reload the page and try again.';
    }

    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    // --- Server-side validation ---
    if (strlen($name) < 2 || strlen($name) > 100) {
        $errors[] = 'Name must be between 2 and 100 characters long.';
    }
    if (strlen($email) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if (strlen($password) < 12) {
        $errors[] = 'Password must be at least 12 characters long.';
    } elseif (strlen($password) > 72) {
        $errors[] = 'Password must not exceed 72 bytes.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }

    // --- Duplicate email check (prepared statement) ---
    if (!$errors) {
        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        if (mysqli_stmt_num_rows($stmt) > 0) {
            $errors[] = 'An account with this email already exists. Try logging in.';
        }
        mysqli_stmt_close($stmt);
    }

    // --- Insert with a hashed password (prepared statement) ---
    if (!$errors) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($conn, "INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sss", $name, $email, $hash);
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['user_id']    = mysqli_insert_id($conn);
            $_SESSION['user_email'] = $email;
            session_regenerate_id(true);
            mysqli_stmt_close($stmt);
            set_flash('success', 'Welcome, ' . $name . '! Your account was created.');
            header("Location: dashboard.php");
            exit;
        }
        $errors[] = 'Registration failed. Please try again.';
        mysqli_stmt_close($stmt);
    }
}
?>

<div class="card auth-card shadow">
    <div class="card-header">
        <h4 class="mb-0">Create your account</h4>
    </div>
    <div class="card-body">
        <?php if ($errors): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $err): ?>
                        <li><?= e($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" class="needs-validation" novalidate>
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <div class="mb-3">
                <label for="name" class="form-label">Full name</label>
                <input type="text" class="form-control" id="name" name="name"
                       placeholder="Your name" value="<?= e($name) ?>" required minlength="2" maxlength="100">
                <div class="invalid-feedback">Please enter your name.</div>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email address</label>
                <input type="email" class="form-control" id="email" name="email"
                       placeholder="you@example.com" value="<?= e($email) ?>" required maxlength="150">
                <div class="invalid-feedback">Please enter a valid email address.</div>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password"
                       placeholder="12 to 72 bytes" required minlength="12" maxlength="72">
                <div class="invalid-feedback">Use a password between 12 and 72 bytes.</div>
            </div>
            <div class="mb-3">
                <label for="confirm_password" class="form-label">Confirm password</label>
                <input type="password" class="form-control" id="confirm_password"
                       name="confirm_password" placeholder="Repeat your password" required>
                <div class="invalid-feedback">Passwords do not match.</div>
            </div>
            <button type="submit" class="btn btn-primary w-100">Register</button>
        </form>
    </div>
    <div class="card-footer text-center">
        Already have an account? <a href="login.php">Log in</a>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
