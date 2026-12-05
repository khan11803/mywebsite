<?php
/**
 * includes/config.php — Database configuration and connection.
 *
 * Database credentials can be supplied through environment variables.
 * The fallbacks are for a default local XAMPP development setup only.
 */

define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_NAME', getenv('DB_NAME') ?: 'mywebsite_db');

try {
    $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
} catch (mysqli_sql_exception $exception) {
    error_log('Database connection failed (' . $exception->getCode() . ').');
    http_response_code(500);
    exit('The account demo is temporarily unavailable. Please try again later.');
}

if (!$conn) {
    error_log('Database connection failed (' . mysqli_connect_errno() . ').');
    http_response_code(500);
    exit('The account demo is temporarily unavailable. Please try again later.');
}

mysqli_set_charset($conn, "utf8mb4");
