<?php
header("Content-Type: application/json");
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = new mysqli("localhost", "root", "", "sign_app");

if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "DB connection failed"]);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method === "POST") {

    $user_id = $_POST['user_id'] ?? null;
    $app_language = $_POST['app_language'] ?? 'English';
    $voice_language = $_POST['voice_language'] ?? 'English';

    if (!$user_id) {
        echo json_encode(["status" => "error", "message" => "user_id required"]);
        exit;
    }

    $stmt = $conn->prepare("
        INSERT INTO language_settings (user_id, app_language, voice_language)
        VALUES (?, ?, ?)
        ON DUPLICATE KEY UPDATE
            app_language = VALUES(app_language),
            voice_language = VALUES(voice_language)
    ");

    $stmt->bind_param("iss", $user_id, $app_language, $voice_language);

    if ($stmt->execute()) {
        echo json_encode([
            "status" => "success",
            "message" => "Language settings saved"
        ]);
        exit;
    } else {
        echo json_encode([
            "status" => "error",
            "message" => $stmt->error
        ]);
        exit;
    }
}

elseif ($method === "GET") {

    $user_id = $_GET['user_id'] ?? null;

    if (!$user_id) {
        echo json_encode(["status" => "error", "message" => "user_id required"]);
        exit;
    }

    $stmt = $conn->prepare("
        SELECT app_language, voice_language
        FROM language_settings
        WHERE user_id = ?
    ");

    $stmt->bind_param("i", $user_id);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo json_encode([
            "status" => "success",
            "language" => $result->fetch_assoc()
        ]);
        exit;
    } else {
        echo json_encode([
            "status" => "success",
            "language" => [
                "app_language" => "English",
                "voice_language" => "English"
            ]
        ]);
        exit;
    }
}

echo json_encode(["status" => "error", "message" => "Invalid request"]);
exit;
