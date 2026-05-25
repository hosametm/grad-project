<?php


require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/../models/User.php';

class AuthController
{
    private User $userModel;
    
    public function __construct()
    {
        $this->userModel = new User();
    }
    
    /**
     * Show login form
     */
    public function showLoginForm(): void
    {
        // If already logged in, redirect to appropriate dashboard
        if (is_logged_in()) {
            $this->redirectToDashboard();
            return;
        }
        
        require __DIR__ . '/../views/auth/login.php';
    }
    
    /**
     * Handle login submission
     */
    public function login(): void
    {
        // Already logged in check
        if (is_logged_in()) {
            $this->redirectToDashboard();
            return;
        }
        
        // Validate CSRF token
        if (!validate_csrf($_POST['csrf_token'] ?? '')) {
            flash('error', 'Invalid security token. Please try again.');
            redirect('/course-registration/auth/login.php');
            return;
        }
        
        // Get and validate input
        $email = sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        
        // Basic validation
        if (empty($email) || empty($password)) {
            flash('error', 'Please enter both email and password.');
            redirect('/course-registration/auth/login.php');
            return;
        }
        
        // Validate email format
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash('error', 'Please enter a valid email address.');
            redirect('/course-registration/auth/login.php');
            return;
        }
        
        // Authenticate user
        $user = $this->userModel->authenticate($email, $password);
        
        if ($user) {
            // Regenerate session ID to prevent session fixation
            session_regenerate_id(true);
            
            // Store user data in session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];
            
            flash('success', "Welcome back, {$user['name']}!");
            $this->redirectToDashboard();
        } else {
            flash('error', 'Invalid email or password.');
            redirect('/course-registration/auth/login.php');
        }
    }
    
    /**
     * Handle logout
     */
    public function logout(): void
    {
        // Clear session data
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
        
        // Destroy session
        session_destroy();
        
        // Start new session for flash message
        session_start();
        flash('success', 'You have been logged out successfully.');
        redirect('/course-registration/auth/login.php');
    }
    
    /**
     * Redirect to appropriate dashboard based on role
     */
    private function redirectToDashboard(): void
    {
        if (is_admin()) {
            redirect('/course-registration/views/admin/dashboard.php');
        } else {
            redirect('/course-registration/views/student/dashboard.php');
        }
    }
}

// Handle requests
if (basename($_SERVER['PHP_SELF']) === 'login.php') {
    $controller = new AuthController();
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $controller->login();
    } else {
        $controller->showLoginForm();
    }
}
