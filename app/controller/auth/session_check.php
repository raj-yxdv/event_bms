<?php
// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once(__DIR__ . '/../../config/config.php');

// Debug: Log session data on every page load
error_log("Session on page load: " . print_r($_SESSION, true));

// Session timeout (30 minutes)
$timeout = 1800;
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $timeout)) {
    session_unset();
    session_destroy();
    header("Location: " . PAGE_URL . "/login.php");
    exit;
}

// Update last activity
$_SESSION['last_activity'] = time();

function isLoggedIn()
{
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function requireLogin()
{
    if (!isLoggedIn()) {
        error_log("Redirecting to login: user_id not set");
        header("Location: " . PAGE_URL . "/login.php");
        exit;
    }
}
