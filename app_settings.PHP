<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header("Content-Type: application/json");

// ---------------------------
// DB CONNECTION
// ---------------------------
$conn = new mysqli("localhost", "root", "", "sign_app");

if ($conn->connect_error) {
    echo json_encode([
        "status" => "error",
        "message" => $conn->connect_error
    ]);
    exit;
}

// ---------------------------
// READ RAW JSON (for Postman raw)
// ---------------------------
$rawInput = file_get_contents("php://input");
$jsonData = json_decode($rawInput, true);

// =================================================
// GET APP SETTINGS
// =================================================
if ($_SERVER['REQUEST_METHOD'] === "GET") {

    $user_id = intval($_GET["user_id"] ?? 0);

    if ($user_id === 0) {
        echo json_encode([
            "status" => "error",
            "message" => "user_id required"
        ]);
        exit;
    }

    $stmt = $conn->prepare(
        "SELECT text_size, theme, high_contrast, language,
                voice_type, speech_speed, speech_pitch, offline_mode
         FROM app_settings
         WHERE user_id = ?"
    );
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $res = $stmt->get_result();

    // Return defaults if no row exists
    if ($res->num_rows === 0) {
        echo json_encode([
            "status" => "success",
            "settings" => [
                "text_size" => 16,
                "theme" => "light",
                "high_contrast" => 0,
                "language" => "english",
                "voice_type" => "natural",
                "speech_speed" => 1.0,
                "speech_pitch" => 1.0,
                "offline_mode" => 0
            ]
        ]);
        exit;
    }

    echo json_encode([
        "status" => "success",
        "settings" => $res->fetch_assoc()
    ]);
    exit;
}

// =================================================
// UPDATE / SAVE APP SETTINGS
// =================================================
if ($_SERVER['REQUEST_METHOD'] === "POST") {

    // Accept POST form-data OR raw JSON
    $user_id = intval($_POST["user_id"] ?? $jsonData["user_id"] ?? 0);
    $text_size = intval($_POST["text_size"] ?? $jsonData["text_size"] ?? 16);
    $theme = $_POST["theme"] ?? $jsonData["theme"] ?? "light";
    $high_contrast = intval($_POST["high_contrast"] ?? $jsonData["high_contrast"] ?? 0);
    $language = $_POST["language"] ?? $jsonData["language"] ?? "english";
    $voice_type = $_POST["voice_type"] ?? $jsonData["voice_type"] ?? "natural";
    $speech_speed = floatval($_POST["speech_speed"] ?? $jsonData["speech_speed"] ?? 1.0);
    $speech_pitch = floatval($_POST["speech_pitch"] ?? $jsonData["speech_pitch"] ?? 1.0);
    $offline_mode = intval($_POST["offline_mode"] ?? $jsonData["offline_mode"] ?? 0);

    if ($user_id === 0) {
        echo json_encode([
            "status" => "error",
            "message" => "user_id required"
        ]);
        exit;
    }

    $stmt = $conn->prepare(
        "INSERT INTO app_settings
        (user_id, text_size, theme, high_contrast, language,
         voice_type, speech_speed, speech_pitch, offline_mode)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
            text_size = VALUES(text_size),
            theme = VALUES(theme),
            high_contrast = VALUES(high_contrast),
            language = VALUES(language),
            voice_type = VALUES(voice_type),
            speech_speed = VALUES(speech_speed),
            speech_pitch = VALUES(speech_pitch),
            offline_mode = VALUES(offline_mode)"
    );

    $stmt->bind_param(
        "iisisdddi",
        $user_id,
        $text_size,
        $theme,
        $high_contrast,
        $language,
        $voice_type,
        $speech_speed,
        $speech_pitch,
        $offline_mode
    );

    if (!$stmt->execute()) {
        echo json_encode([
            "status" => "error",
            "message" => "SQL error",
            "error" => $stmt->error
        ]);
        exit;
    }

    echo json_encode([
        "status" => "success",
        "message" => "App settings saved successfully"
    ]);
    exit;
}

// ---------------------------
// INVALID METHOD
// ---------------------------
echo json_encode([
    "status" => "error",
    "message" => "Invalid request method"
]);
exit;
