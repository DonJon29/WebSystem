<?php
session_start(); 

// Check if the request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); // Method Not Allowed
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
    exit;
}

// Safely retrieve POST data (Note: 'fullName' now matches the HTML input)
$fullName = trim($_POST['fullName'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

// Basic input validation
if (empty($fullName) || empty($email) || empty($password)) {
    echo json_encode(['status' => 'error', 'message' => 'All fields are required.']);
    exit;
}

// Validate email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid email format.']);
    exit;
}

// Re-validate password on the server-side (Essential for security)
// You MUST check the same rules as the frontend here, or a hacker could bypass the JS
// Note: This assumes 16 chars, one uppercase, one special char
if (strlen($password) < 16 || !preg_match('/[A-Z]/', $password) || !preg_match('/[!@#$%^&*]/', $password)) {
    echo json_encode(['status' => 'error', 'message' => 'Password failed server-side security check.']);
    exit;
}


// Hash the password securely
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// XML file handling
$xmlFile = 'users.xml';

// Check if users.xml exists; if not, create it with root element
if (!file_exists($xmlFile)) {
    // Note: Use an error suppressor (@) for file operations if permissions might be an issue
    $xml = new SimpleXMLElement('<users></users>');
    if (!$xml->asXML($xmlFile)) {
        echo json_encode(['status' => 'error', 'message' => 'File creation failed. Check permissions.']);
        exit;
    }
}

// Load the existing XML
// Use @ to suppress PHP warnings if the file is being accessed concurrently (though XML is still unsafe)
$xml = @simplexml_load_file($xmlFile); 
if ($xml === false) {
    echo json_encode(['status' => 'error', 'message' => 'Failed to load user data. Check file structure.']);
    exit;
}

// Prevent duplicate emails: Iterate through existing users
$emailExists = false;
foreach ($xml->user as $user) {
    // Check for case-insensitive match (Good Practice)
    if (strtolower((string)$user->email) === strtolower($email)) {
        $emailExists = true;
        break;
    }
}

if ($emailExists) {
    echo json_encode(['status' => 'error', 'message' => 'Email already registered.']);
    exit;
}

// Add new user to XML
$user = $xml->addChild('user');
// Ensure proper HTML and XML escaping
$user->addChild('name', htmlspecialchars($fullName));
$user->addChild('email', htmlspecialchars($email));
$user->addChild('password', $hashedPassword); // Hashed password does not need htmlspecialchars

// Save the modified XML back to file
if ($xml->asXML($xmlFile)) {
    echo json_encode(['status' => 'success', 'message' => 'Registration successful.']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Failed to save user data. Check file permissions.']);
}
?>