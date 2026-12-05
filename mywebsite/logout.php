<?php
/**
 * logout.php — End the session after validating the logout request.
 */
require_once 'includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit('Method not allowed.');
}

if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    set_flash('danger', 'Security check failed. Please try again.');
    header('Location: ' . (is_logged_in() ? 'dashboard.php' : 'login.php'));
    exit;
}

session_unset();
session_regenerate_id(true);
$_SESSION['flash'] = ['type' => 'info', 'msg' => 'You have been logged out.'];
header("Location: login.php");
exit;
