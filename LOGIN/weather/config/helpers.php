<?php
/**
 * Helper Functions
 * 
 * This file contains utility functions for security, session management,
 * and common operations used throughout the application.
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    // Session security settings
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    ini_set('session.cookie_samesite', 'Strict');
    session_start();
    
    // Regenerate session ID to prevent fixation
    if (!isset($_SESSION['initiated'])) {
        session_regenerate_id(true);
        $_SESSION['initiated'] = true;
    }
}

/**
 * Generate or validate CSRF token
 * 
 * @return string The CSRF token
 */
function csrf_token(): string
{
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Generate CSRF input field
 * 
 * @return string HTML hidden input with CSRF token
 */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

/**
 * Validate CSRF token from request
 * 
 * @param string|null $token The token to validate
 * @return bool True if valid, false otherwise
 */
function validate_csrf(?string $token): bool
{
    if (empty($token) || empty($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Escape output for XSS prevention
 * 
 * @param string|null $value The value to escape
 * @return string The escaped value
 */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Sanitize input string
 * 
 * @param string|null $value The value to sanitize
 * @return string The sanitized value
 */
function sanitize(?string $value): string
{
    return trim(strip_tags($value ?? ''));
}

/**
 * Set a flash message
 * 
 * @param string $type Message type (success, error, warning, info)
 * @param string $message The message content
 */
function flash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

/**
 * Get and clear flash message
 * 
 * @return array|null The flash message or null
 */
function get_flash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

/**
 * Check if user is logged in
 * 
 * @return bool True if logged in
 */
function is_logged_in(): bool
{
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Check if current user is admin
 * 
 * @return bool True if admin
 */
function is_admin(): bool
{
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

/**
 * Check if current user is student
 * 
 * @return bool True if student
 */
function is_student(): bool
{
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'student';
}

/**
 * Get current user ID
 * 
 * @return int|null The user ID or null
 */
function current_user_id(): ?int
{
    return $_SESSION['user_id'] ?? null;
}

/**
 * Get current user name
 * 
 * @return string|null The user name or null
 */
function current_user_name(): ?string
{
    return $_SESSION['user_name'] ?? null;
}

/**
 * Redirect to a URL
 * 
 * @param string $url The URL to redirect to
 */
function redirect(string $url): void
{
    header("Location: $url");
    exit;
}

/**
 * Require authentication
 * Redirects to login if not authenticated
 */
function require_auth(): void
{
    if (!is_logged_in()) {
        flash('error', 'Please login to continue.');
        redirect('/course-registration/auth/login.php');
    }
}

/**
 * Require admin role
 * Redirects if not admin
 */
function require_admin(): void
{
    require_auth();
    if (!is_admin()) {
        flash('error', 'Access denied. Admin privileges required.');
        redirect('/course-registration/');
    }
}

/**
 * Require student role
 * Redirects if not student
 */
function require_student(): void
{
    require_auth();
    if (!is_student()) {
        flash('error', 'Access denied. Student privileges required.');
        redirect('/course-registration/');
    }
}

/**
 * Return JSON response
 * 
 * @param array $data The data to encode
 * @param int $statusCode HTTP status code
 */
function json_response(array $data, int $statusCode = 200): void
{
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

/**
 * Get the base URL of the application
 * 
 * @return string The base URL
 */
function base_url(): string
{
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    return "$protocol://$host";
}

/**
 * Format date for display
 * 
 * @param string $date The date string
 * @param string $format The desired format
 * @return string Formatted date
 */
function format_date(string $date, string $format = 'M d, Y'): string
{
    return date($format, strtotime($date));
}
