<?php
header("Content-Type: application/json");

if (!isset($_POST["token"]) || !isset($_POST["password"])) {
    echo json_encode([
        "status" => "error",
        "message" => "Missing required fields."
    ]);
    exit;
}

$token = $_POST["token"];
$newPassword = password_hash($_POST["password"], PASSWORD_DEFAULT);

// TODO: Look up which user has this token in your database
// $stmt = $db->prepare("SELECT id FROM users WHERE reset_token = ?");

// For demo:
$tokenValid = true;

if (!$tokenValid) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid or expired reset link."
    ]);
    exit;
}

// TODO: Update Pw in DB
// $stmt = $db->prepare("UPDATE users SET password = ?, reset_token = NULL WHERE reset_token = ?");

echo json_encode([
    "status" => "success",
    "message" => "Password updated successfully."
]);
exit;
?>
