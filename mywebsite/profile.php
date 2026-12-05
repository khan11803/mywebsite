<?php
/**
 * profile.php — View and update a profile, change password or delete account.
 */
$page_title = 'My Profile';
require_once 'includes/header.php';
require_login();

$user = current_user($conn);
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Security check failed. Please try again.';
    }

    // ---------- UPDATE PROFILE ----------
    if ($action === 'update' && !$errors) {
        $name     = trim($_POST['name'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $current  = $_POST['current_password'] ?? '';
        $new_pw   = $_POST['new_password'] ?? '';
        $confirm  = $_POST['confirm_password'] ?? '';

        if (strlen($name) < 2 || strlen($name) > 100) {
            $errors[] = 'Name must be between 2 and 100 characters long.';
        }
        if (strlen($email) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        }
        if ($current === '') {
            $errors[] = 'Enter your current password to save changes.';
        }

        // Verify the current password before allowing any change.
        $row = null;
        if (!$errors) {
            $stmt = mysqli_prepare($conn, "SELECT password FROM users WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "i", $user['id']);
            mysqli_stmt_execute($stmt);
            $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
            mysqli_stmt_close($stmt);
            if (!$row || !password_verify($current, $row['password'])) {
                $errors[] = 'Current password is incorrect.';
            }
        }

        // New password is optional; when given it must be confirmed.
        $change_pw = false;
        if (!$errors && $new_pw !== '') {
            if (strlen($new_pw) < 12) {
                $errors[] = 'New password must be at least 12 characters long.';
            } elseif (strlen($new_pw) > 72) {
                $errors[] = 'New password must not exceed 72 bytes.';
            } elseif ($new_pw !== $confirm) {
                $errors[] = 'New passwords do not match.';
            } else {
                $change_pw = true;
            }
        }

        // Email must stay unique (ignore the user's own row).
        if (!$errors && $email !== $user['email']) {
            $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ? AND id <> ?");
            mysqli_stmt_bind_param($stmt, "si", $email, $user['id']);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);
            if (mysqli_stmt_num_rows($stmt) > 0) {
                $errors[] = 'That email is already used by another account.';
            }
            mysqli_stmt_close($stmt);
        }

        if (!$errors) {
            if ($change_pw) {
                $hash = password_hash($new_pw, PASSWORD_DEFAULT);
                $stmt = mysqli_prepare($conn, "UPDATE users SET name = ?, email = ?, password = ? WHERE id = ?");
                mysqli_stmt_bind_param($stmt, "sssi", $name, $email, $hash, $user['id']);
            } else {
                $stmt = mysqli_prepare($conn, "UPDATE users SET name = ?, email = ? WHERE id = ?");
                mysqli_stmt_bind_param($stmt, "ssi", $name, $email, $user['id']);
            }
            if (mysqli_stmt_execute($stmt)) {
                $success = 'Profile updated successfully.';
                $user = current_user($conn); // refresh displayed data
            } else {
                $errors[] = 'Update failed. Please try again.';
            }
            mysqli_stmt_close($stmt);
        }
    }

    // ---------- DELETE ACCOUNT ----------
    if ($action === 'delete' && !$errors) {
        $confirm_text = trim($_POST['delete_confirm_text'] ?? '');
        $current      = $_POST['delete_password'] ?? '';

        $stmt = mysqli_prepare($conn, "SELECT password FROM users WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $user['id']);
        mysqli_stmt_execute($stmt);
        $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        mysqli_stmt_close($stmt);

        if ($confirm_text !== 'DELETE') {
            $errors[] = 'Type DELETE in the box to confirm account deletion.';
        } elseif (!$row || !password_verify($current, $row['password'])) {
            $errors[] = 'Password is incorrect. Account was not deleted.';
        } else {
            $stmt = mysqli_prepare($conn, "DELETE FROM users WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "i", $user['id']);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            session_unset();
            session_regenerate_id(true);
            set_flash('info', 'Your account has been deleted.');
            header("Location: register.php");
            exit;
        }
    }
}
?>

<div class="row g-4">
    <!-- Profile summary card -->
    <div class="col-md-4">
        <div class="card shadow-sm text-center">
            <div class="card-body">
                <div class="avatar mb-3"><?= e(strtoupper(substr($user['name'], 0, 1))) ?></div>
                <h4><?= e($user['name']) ?></h4>
                <p class="text-muted mb-1"><?= e($user['email']) ?></p>
                <p class="text-muted small">Member since <?= e(date('d M Y', strtotime($user['created_at']))) ?></p>
                <span class="badge bg-success">Active account</span>
            </div>
        </div>

        <div class="card shadow-sm mt-4 border-danger">
            <div class="card-header bg-danger text-white">Danger zone</div>
            <div class="card-body">
                <p class="small">Deleting your account removes it permanently. This cannot be undone.</p>
                <button type="button" class="btn btn-outline-danger w-100"
                        data-bs-toggle="modal" data-bs-target="#deleteModal">
                    Delete my account
                </button>
            </div>
        </div>
    </div>

    <!-- Update form -->
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Update profile</h5>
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
                <?php if ($success): ?>
                    <div class="alert alert-success"><?= e($success) ?></div>
                <?php endif; ?>

                <form method="POST" class="needs-validation" novalidate>
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <div class="mb-3">
                        <label for="name" class="form-label">Full name</label>
                        <input type="text" class="form-control" id="name" name="name"
                               value="<?= e($user['name']) ?>" required minlength="2" maxlength="100">
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email address</label>
                        <input type="email" class="form-control" id="email" name="email"
                               value="<?= e($user['email']) ?>" required maxlength="150">
                    </div>
                    <hr>
                    <div class="mb-3">
                        <label for="new_password" class="form-label">New password <span class="text-muted">(leave blank to keep the current one)</span></label>
                        <input type="password" class="form-control" id="password" name="new_password"
                               placeholder="12 to 72 bytes" minlength="12" maxlength="72">
                    </div>
                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Confirm new password</label>
                        <input type="password" class="form-control" id="confirm_password"
                               name="confirm_password" placeholder="Repeat the new password">
                    </div>
                    <div class="mb-3">
                        <label for="current_password" class="form-label">Current password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="current_password"
                               name="current_password" placeholder="Required to save changes" required>
                        <div class="form-text">We ask for your current password to confirm it is really you.</div>
                    </div>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Delete confirmation modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="deleteModalLabel">Delete your account?</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>This permanently deletes <strong><?= e($user['email']) ?></strong>. There is no undo.</p>
                    <div class="mb-3">
                        <label for="delete_password" class="form-label">Your password</label>
                        <input type="password" class="form-control" id="delete_password"
                               name="delete_password" placeholder="Enter your password" required>
                    </div>
                    <div class="mb-3">
                        <label for="delete_confirm_text" class="form-label">Type <code>DELETE</code> to confirm</label>
                        <input type="text" class="form-control" id="delete_confirm_text"
                               name="delete_confirm_text" placeholder="DELETE" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger" id="delete_account_btn" disabled>Delete account</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
