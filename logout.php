<?php
// Start the session to access session variables
session_start();

// Check if the user is actually logged in
if (isset($_SESSION['user'])) {
    // 1. Unset all of the session variables
    $_SESSION = array();

    // 2. Destroy the session cookie
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }

    // 3. Destroy the session
    session_destroy();
    
    echo json_encode(['status' => 'success', 'message' => 'You have been logged out.']);
} else {
    // If the user wasn't logged in, still send a success response (to clear client-side state)
    echo json_encode(['status' => 'success', 'message' => 'No active session found.']);
}
exit;
?>