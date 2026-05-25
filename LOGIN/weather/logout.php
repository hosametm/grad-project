<?php
/**
 * Logout Handler
 * 
 * Destroys session and redirects to login.
 */

require_once __DIR__ . '/config/helpers.php';

// Clear all session data
$_SESSION = [];

// Destroy session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Destroy the session
session_destroy();

// Start new session for flash message
session_start();
flash('success', 'You have been logged out successfully.');

// Redirect to login
redirect('/');
