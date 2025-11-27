<?php
header("Content-Type: application/json");

if (!isset($_POST["email"])) {
    echo json_encode([
        "status" => "error",
        "message" => "Email is required."
    ]);
    exit;
}

$email = trim($_POST["email"]);

// TODO: Replace with actual database lookup.
$userExists = true; // placeholder

if ($userExists) {
    // TODO: Send real reset email link.
    echo json_encode([
        "status" => "success",
        "message" => "If this email is registered, a reset link has been sent."
    ]);
} else {
    echo json_encode([
        "status" => "success",
        "message" => "If this email is registered, a reset link has been sent."
    ]);
}
