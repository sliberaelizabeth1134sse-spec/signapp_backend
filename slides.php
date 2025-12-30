<?php
header("Content-Type: application/json");
ini_set('display_errors', 1);
error_reporting(E_ALL);

include "db.php";

// Receive fields
$emoji = $_POST['emoji'] ?? '';
$title = $_POST['title'] ?? '';
$slide_order = $_POST['slide_order'] ?? '';

// Validate inputs
if ($emoji === '' || $title === '' || $slide_order === '') {
    echo json_encode([
        "status" => "error",
        "message" => "Required fields missing"
    ]);
    exit;
}

// Handle audio upload
$audioPath = null;
$uploadDir = "uploads/";

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// Only process if audio exists
if (!empty($_FILES['audio']) && $_FILES['audio']['error'] === 0) {

    $ext = strtolower(pathinfo($_FILES['audio']['name'], PATHINFO_EXTENSION));

    // Allowed formats — add more if required
    $allowed = ["mp3", "wav", "m4a", "aac"];

    if (!in_array($ext, $allowed)) {
        echo json_encode([
            "status" => "error",
            "message" => "Invalid audio file type"
        ]);
        exit;
    }

    $filename = "audio_" . time() . "." . $ext;
    $targetFile = $uploadDir . $filename;

    if (move_uploaded_file($_FILES['audio']['tmp_name'], $targetFile)) {
        $audioPath = $targetFile; // Store audio path
    } else {
        // <-- CORRECT PHP ARRAY SYNTAX (use => not :)
        echo json_encode([
            "status" => "error",
            "message" => "Audio upload failed"
        ]);
        exit;
    }
}

// Insert into DB
$sql = "INSERT INTO slides (emoji, title, audio, slide_order) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode([
        "status" => "error",
        "message" => "SQL error: " . $conn->error
    ]);
    exit;
}

$stmt->bind_param("sssi", $emoji, $title, $audioPath, $slide_order);

if ($stmt->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "Slide added successfully",
        "slide_id" => $stmt->insert_id,
        "audio" => $audioPath
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => $stmt->error
    ]);
}
?>
