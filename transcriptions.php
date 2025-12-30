<?php
header("Content-Type: application/json");
include "db.php";

// Allowed audio formats
$allowed = ["mp3", "wav", "m4a", "aac", "ogg", "amr"];

// Must be POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => "error", "message" => "Use POST method"]);
    exit;
}

// Check audio
if (!isset($_FILES['audio'])) {
    echo json_encode(["status" => "error", "message" => "Audio file missing"]);
    exit;
}

$audio = $_FILES['audio'];
$duration = $_POST['duration'] ?? null;

// Validate extension
$ext = strtolower(pathinfo($audio['name'], PATHINFO_EXTENSION));
if (!in_array($ext, $allowed)) {
    echo json_encode(["status" => "error", "message" => "Invalid audio format"]);
    exit;
}

// Upload folder
$folder = "uploads/";
if (!is_dir($folder)) mkdir($folder, 0777, true);

$fileName = "rec_" . time() . "." . $ext;
$path = $folder . $fileName;

// Move file
if (!move_uploaded_file($audio['tmp_name'], $path)) {
    echo json_encode(["status" => "error", "message" => "Upload failed"]);
    exit;
}

/*
----------------------------------------------
⚡ STEP 2: TRANSCRIPTION (PLACEHOLDER)
----------------------------------------------

You can replace this with:
- Whisper.cpp
- OpenAI Whisper API
- Google Speech-to-Text
- Deepgram API
----------------------------------------------
*/

// Temporary fake transcription for demo
$transcript = "This is a sample transcription text.";

// Insert into DB
$sql = "INSERT INTO transcriptions (audio_file, transcript, duration)
        VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $fileName, $transcript, $duration);
$stmt->execute();

// Response
echo json_encode([
    "status" => "success",
    "message" => "Audio processed",
    "audio_url" => $path,
    "transcript" => $transcript
]);
?>
