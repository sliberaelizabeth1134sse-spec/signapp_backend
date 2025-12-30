<?php
header("Content-Type: application/json");

// 1. Target directory
$targetDir = "uploads/";
if (!is_dir($targetDir)) {
    mkdir($targetDir, 0777, true);
}

// 2. Check if file is uploaded
if (!isset($_FILES['audio'])) {
    echo json_encode([
        "status" => "error",
        "message" => "No file uploaded"
    ]);
    exit;
}

$file = $_FILES['audio'];

// 3. Check for upload errors
if ($file['error'] !== UPLOAD_ERR_OK) {
    echo json_encode([
        "status" => "error",
        "message" => "Upload error code: " . $file['error']
    ]);
    exit;
}

// 4. Validate MIME type (MP3)
$allowedTypes = ['audio/mpeg', 'audio/mp3'];
if (!in_array($file['type'], $allowedTypes)) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid file type. Only MP3 allowed."
    ]);
    exit;
}

// 5. Sanitize and generate unique filename
$filename = time() . '_' . preg_replace('/\s+/', '_', basename($file['name']));
$targetFile = $targetDir . $filename;

// 6. Move uploaded file
if (move_uploaded_file($file['tmp_name'], $targetFile)) {
    // Return success + download URL
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
    $host = $_SERVER['HTTP_HOST'];
    $path = dirname($_SERVER['PHP_SELF']);
    $downloadUrl = $protocol . "://" . $host . $path . "/" . $targetFile;

    echo json_encode([
        "status" => "success",
        "message" => "File uploaded successfully",
        "file_name" => $filename,
        "download_url" => $downloadUrl
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Failed to save uploaded file"
    ]);
}
?>
