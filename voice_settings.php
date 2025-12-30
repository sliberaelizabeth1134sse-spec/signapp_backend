<?php
header("Content-Type: application/json");
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ---------- CHECK METHOD ----------
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid API method"
    ]);
    exit;
}

// ---------- CHECK IF audio FIELD EXISTS ----------
if (!isset($_FILES['audio'])) {
    echo json_encode([
        "status" => "error",
        "message" => "No audio file received"
    ]);
    exit;
}

// ---------- VALIDATE UPLOAD ----------
$file = $_FILES['audio'];

if ($file['error'] !== UPLOAD_ERR_OK) {
    echo json_encode([
        "status" => "error",
        "message" => "Upload failed. Error Code: " . $file['error']
    ]);
    exit;
}

// ---------- VALIDATE FILE TYPE ----------
$allowedTypes = ['audio/mpeg', 'audio/mp3'];
if (!in_array($file['type'], $allowedTypes)) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid file type. Only MP3 supported."
    ]);
    exit;
}

// ---------- SAVE FILE ----------
$targetDir = "uploads/";
if (!is_dir($targetDir)) {
    mkdir($targetDir, 0777, true);
}

$filename = time() . '_' . preg_replace('/\s+/', '_', $file['name']);
$targetFile = $targetDir . $filename;

if (!move_uploaded_file($file['tmp_name'], $targetFile)) {
    echo json_encode([
        "status" => "error",
        "message" => "Failed to save uploaded file"
    ]);
    exit;
}

// ---------- BUILD DOWNLOAD URL ----------
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
$host = $_SERVER['HTTP_HOST'];
$path = dirname($_SERVER['PHP_SELF']);

$downloadUrl = $protocol . "://" . $host . $path . "/" . $targetFile;

// ---------- SUCCESS ----------
echo json_encode([
    "status" => "success",
    "message" => "Audio uploaded successfully",
    "file_name" => $filename,
    "download_url" => $downloadUrl
]);

exit;
?>
