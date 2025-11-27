<?php
session_start(); // KEEP this one session_start() at the very top

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
    exit;
}

$username = trim($_POST['username'] ?? ''); // Assumed to be the email
$password = $_POST['password'] ?? '';

if (empty($username) || empty($password)) {
    echo json_encode(['status' => 'error', 'message' => 'All fields are required.']);
    exit;
}

$xmlFile = 'users.xml';
if (!file_exists($xmlFile)) {
    echo json_encode(['status' => 'error', 'message' => 'No users registered yet.']);
    exit;
}

$xml = @simplexml_load_file($xmlFile);
if ($xml === false) {
    echo json_encode(['status' => 'error', 'message' => 'Failed to load user data.']);
    exit;
}

// Find user by email
$userFound = false;
foreach ($xml->user as $user) {
    // Note: We use strtolower for email comparison as a best practice
    if (strtolower((string)$user->email) === strtolower($username)) {
        // Only check password hash if the email is found
        if (password_verify($password, (string)$user->password)) {
            $userFound = true;
            // Store the authenticated email/username in the session
            $_SESSION['user'] = (string)$user->email;
            break;
        }
    }
}

if ($userFound) {
    // Session is already started, simply use it
    echo json_encode(['status' => 'success', 'message' => 'Login successful.']);
} else {
    // We provide a generic message to prevent user enumeration
    echo json_encode(['status' => 'error', 'message' => 'Invalid credentials.']);
}
?>