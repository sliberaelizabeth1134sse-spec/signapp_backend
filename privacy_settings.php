<?php
header("Content-Type: application/json");
error_reporting(E_ALL);
ini_set("display_errors", 1);

// DB CONNECTION
$db = new mysqli("localhost", "root", "", "sign_app");

if ($db->connect_error) {
    echo json_encode([
        "status" => "error",
        "message" => "Database connection failed"
    ]);
    exit;
}

// ACCEPT ONLY POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        "status" => "error",
        "message" => "POST request required"
    ]);
    exit;
}

// READ INPUTS
$user_id        = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
$microphone     = isset($_POST['microphone']) ? $_POST['microphone'] : "";
$storage        = isset($_POST['storage']) ? $_POST['storage'] : "";
$privacy_policy = isset($_POST['privacy_policy']) ? $_POST['privacy_policy'] : "";

// VALIDATION
if (!$user_id) {
    echo json_encode([
        "status" => "error",
        "message" => "Missing user_id"
    ]);
    exit;
}

// INSERT OR UPDATE
$stmt = $db->prepare("
    INSERT INTO privacy_settings (user_id, microphone, storage, privacy_policy)
    VALUES (?, ?, ?, ?)
    ON DUPLICATE KEY UPDATE microphone = VALUES(microphone),
                            storage = VALUES(storage),
                            privacy_policy = VALUES(privacy_policy)
");

$stmt->bind_param("isss", $user_id, $microphone, $storage, $privacy_policy);

if ($stmt->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "Settings saved"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Database error",
        "error" => $stmt->error
    ]);
}

$stmt->close();
$db->close();
