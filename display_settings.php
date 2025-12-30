<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "", "sign_app");

if ($conn->connect_error) {
    echo json_encode(["status"=>"error","message"=>$conn->connect_error]);
    exit;
}

/* =========================
   GET SETTINGS
   ========================= */
if ($_SERVER['REQUEST_METHOD'] === "GET") {

    $user_id = isset($_GET["user_id"]) ? intval($_GET["user_id"]) : 0;

    if ($user_id == 0) {
        echo json_encode(["status"=>"error","message"=>"user_id required"]);
        exit;
    }

    $stmt = $conn->prepare(
        "SELECT text_size, theme, high_contrast
         FROM display_settings
         WHERE user_id = ?"
    );
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows == 0) {
        echo json_encode([
            "status"=>"success",
            "settings"=>[
                "text_size"=>16,
                "theme"=>"light",
                "high_contrast"=>0
            ]
        ]);
        exit;
    }

    echo json_encode([
        "status"=>"success",
        "settings"=>$res->fetch_assoc()
    ]);
    exit;
}

/* =========================
   UPDATE SETTINGS (POST)
   ========================= */
if ($_SERVER['REQUEST_METHOD'] === "POST") {

    // <<<--- ADDED: Read raw JSON input instead of $_POST
    $data = json_decode(file_get_contents('php://input'), true);

    $user_id = intval($data['user_id'] ?? 0);
    $text_size = intval($data['text_size'] ?? 16);
    $theme = $data['theme'] ?? "light";
    $high_contrast = intval($data['high_contrast'] ?? 0);

    if ($user_id == 0) {
        echo json_encode(["status"=>"error","message"=>"user_id required"]);
        exit;
    }

    $stmt = $conn->prepare(
        "INSERT INTO display_settings (user_id, text_size, theme, high_contrast)
         VALUES (?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE
         text_size = VALUES(text_size),
         theme = VALUES(theme),
         high_contrast = VALUES(high_contrast)"
    );

    $stmt->bind_param("iisi", $user_id, $text_size, $theme, $high_contrast);
    $stmt->execute();

    echo json_encode([
        "status"=>"success",
        "message"=>"Display settings saved"
    ]);
    exit;
}
