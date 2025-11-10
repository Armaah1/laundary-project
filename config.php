<?php
// Database configuration for FreshFold Laundry Contact Form
define('DB_HOST', 'localhost');
define('DB_NAME', 'freshfold_laundry');
define('DB_USER', 'root');  // Change this to your MySQL username
define('DB_PASS', '');      // Change this to your MySQL password

// Email configuration
define('ADMIN_EMAIL', 'armaahjoel2002@gmail.com');
define('SITE_NAME', 'FreshFold Laundry');

// Security settings
define('CSRF_TOKEN_SECRET', 'your-secret-key-here-change-this');

// Database connection function
function getDBConnection() {
    try {
        $pdo = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );
        return $pdo;
    } catch (PDOException $e) {
        error_log("Database connection failed: " . $e->getMessage());
        return false;
    }
}

// CSRF token generation
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// CSRF token validation
function validateCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Sanitize input data
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

// Validate email
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Send email notification
function sendEmailNotification($contactData) {
    $to = ADMIN_EMAIL;
    $subject = "New Contact Form Submission - " . SITE_NAME;
    
    $message = "New contact form submission received:\n\n";
    $message .= "Name: " . $contactData['name'] . "\n";
    $message .= "Email: " . $contactData['email'] . "\n";
    $message .= "Phone: " . $contactData['phone'] . "\n";
    $message .= "Service: " . $contactData['service'] . "\n";
    $message .= "Message: " . $contactData['message'] . "\n";
    $message .= "Date: " . date('Y-m-d H:i:s') . "\n";
    
    $headers = "From: " . $contactData['email'] . "\r\n";
    $headers .= "Reply-To: " . $contactData['email'] . "\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();
    
    return mail($to, $subject, $message, $headers);
}
?> 