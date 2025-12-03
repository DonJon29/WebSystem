<?php
session_start(); // KEEP this one session_start() at the very top
header('Content-Type: application/json'); // Ensure JSON response

// 1. Enforce POST request method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
    exit;
}

$username = trim($_POST['username'] ?? ''); // Assumed to be the email
$password = $_POST['password'] ?? '';

// 2. Input Validation
if (empty($username) || empty($password)) {
    echo json_encode(['status' => 'error', 'message' => 'All fields are required.']);
    exit;
}

$xmlFile = 'users.xml';

// 3. XML File Checks
if (!file_exists($xmlFile)) {
    echo json_encode(['status' => 'error', 'message' => 'No users registered yet.']);
    exit;
}

$xml = @simplexml_load_file($xmlFile);
if ($xml === false) {
    echo json_encode(['status' => 'error', 'message' => 'Failed to load user data.']);
    exit;
}

// 4. Find user and verify password
$userFound = false;
foreach ($xml->user as $user) {
    // Case-insensitive email comparison
    if (strtolower((string)$user->email) === strtolower($username)) {
        // Secure password verification against the stored hash
        if (password_verify($password, (string)$user->password)) {
            $userFound = true;
            // Store the authenticated email/username in the session
            $_SESSION['user'] = (string)$user->email;
            break;
        }
    }
}

// 5. Respond to the client
if ($userFound) {
    echo json_encode(['status' => 'success', 'message' => 'Login successful.']);
} else {
    // Generic message to prevent user enumeration
    echo json_encode(['status' => 'error', 'message' => 'Invalid credentials.']);
}
?>