<?php
/**
 * Login Page (Auth Directory Entry)
 * 
 * This file handles both displaying the login form and processing login submissions.
 */

require_once __DIR__ . '/../controllers/AuthController.php';

$controller = new AuthController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->login();
} else {
    $controller->showLoginForm();
}
