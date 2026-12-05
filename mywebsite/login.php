<?php
/**
 * login.php — User sign-in and session regeneration.
 */
$page_title = 'Login';
require_once 'includes/header.php';
redirect_if_logged_in();

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $error = 'Security check failed. Please reload the page and try again.';
    } else {
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
            $error = 'Please enter a valid email and password.';
        } else {
            // Prepared statement: never put raw input into SQL.
            $stmt = mysqli_prepare($conn, "SELECT id, name, password FROM users WHERE email = ?");
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $row = mysqli_fetch_assoc($result);
            mysqli_stmt_close($stmt);

            if ($row && password_verify($password, $row['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_id']    = (int) $row['id'];
                $_SESSION['user_email'] = $email;
                set_flash('success', 'Welcome back, ' . $row['name'] . '!');
                header("Location: dashboard.php");
                exit;
            }
            $error = 'Invalid credentials. Please try again.';
        }
    }
}
?>

<div class="card auth-card shadow">
    <div class="card-header">
        <h4 class="mb-0">Log in to your account</h4>
    </div>
    <div class="card-body">
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST" class="needs-validation" novalidate>
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <div class="mb-3">
                <label for="email" class="form-label">Email address</label>
                <input type="email" class="form-control" id="email" name="email"
                       placeholder="you@example.com" value="<?= e($email) ?>" required>
                <div class="invalid-feedback">Please enter a valid email address.</div>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password"
                       placeholder="Your password" required>
                <div class="invalid-feedback">Please enter your password.</div>
            </div>
            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>
    </div>
    <div class="card-footer text-center">
        No account yet? <a href="register.php">Register</a>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
