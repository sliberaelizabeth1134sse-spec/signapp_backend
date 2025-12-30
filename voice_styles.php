<?php
header("Content-Type: application/json");
include "db.php";

$user_id = $_POST['user_id'] ?? null;
$style_id = $_POST['style_id'] ?? null;
$preset_id = $_POST['preset_id'] ?? null;
$pitch = $_POST['pitch'] ?? 1.0;
$speed = $_POST['speed'] ?? 1.0;

if (!$user_id) {
    echo json_encode(["status" => 0, "msg" => "User ID required"]);
    exit;
}


$sql = "INSERT INTO user_voice_settings (user_id, selected_style, selected_preset, pitch, speed)
        VALUES (?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
            selected_style = VALUES(selected_style),
            selected_preset = VALUES(selected_preset),
            pitch = VALUES(pitch),
            speed = VALUES(speed)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("iiidd", $user_id, $style_id, $preset_id, $pitch, $speed);
$stmt->execute();

echo json_encode(["status" => 1, "msg" => "Settings saved"]);
exit;
?>
