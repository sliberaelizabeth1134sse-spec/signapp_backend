<?php
header("Content-Type: application/json");

$uploadDir = "uploads/";

// Check if the uploads folder exists
if (!is_dir($uploadDir)) {
    echo json_encode([
        "status" => "error",
        "message" => "Uploads folder not found"
    ]);
    exit;
}

// Get all MP3 files in the uploads folder
$files = glob($uploadDir . "*.mp3");

$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$host = $_SERVER['HTTP_HOST'];
$path = dirname($_SERVER['PHP_SELF']);

$fileList = [];

foreach ($files as $file) {
    $filename = basename($file);
    $fileList[] = [
        "file_name" => $filename,
        "download_url" => $protocol . "://" . $host . $path . "/" . $file
    ];
}

echo json_encode([
    "status" => "success",
    "message" => "Uploaded files retrieved successfully",
    "files" => $fileList
]);
?>
