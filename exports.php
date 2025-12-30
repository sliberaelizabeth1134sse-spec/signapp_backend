<?php
header("Content-Type: application/json");
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ---------------------------
// DB CONNECT
// ---------------------------
$conn = new mysqli("localhost", "root", "", "sign_app");

if ($conn->connect_error) {
    echo json_encode(["status"=>0, "error"=>"DB connection failed: ".$conn->connect_error]);
    exit;
}

// ---------------------------
// CHECK REQUEST METHOD
// ---------------------------
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["status"=>0, "message"=>"Invalid Request Method"]);
    exit;
}

// ---------------------------
// READ RAW JSON (FOR POSTMAN raw → JSON)
// ---------------------------
$rawInput = file_get_contents("php://input");
$jsonData = json_decode($rawInput, true);

// ---------------------------
// CREATE EXPORT DIRECTORY
// ---------------------------
$upload_dir = __DIR__ . "/exports/";
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// ---------------------------
// GET INPUT VALUES (POST OR JSON)
// ---------------------------
$format = $_POST["format"] ?? $jsonData["format"] ?? null;
$description = $_POST["description"] ?? $jsonData["description"] ?? "";

if (!$format) {
    echo json_encode(["status"=>0, "message"=>"Format missing"]);
    exit;
}

$filename = "";
$filepath = "";

// ---------------------------
// AUDIO EXPORT (MP3)
// ---------------------------
if ($format === "audio") {

    if (!isset($_FILES['audio'])) {
        echo json_encode(["status"=>0, "message"=>"Audio file not received"]);
        exit;
    }

    if ($_FILES["audio"]["error"] !== UPLOAD_ERR_OK) {
        echo json_encode([
            "status"=>0,
            "message"=>"File upload error",
            "code"=>$_FILES["audio"]["error"]
        ]);
        exit;
    }

    $ext = pathinfo($_FILES["audio"]["name"], PATHINFO_EXTENSION);
    $filename = "audio_" . time() . "." . $ext;
    $filepath = $upload_dir . $filename;

    if (!move_uploaded_file($_FILES["audio"]["tmp_name"], $filepath)) {
        echo json_encode(["status"=>0, "message"=>"Could not save audio file"]);
        exit;
    }
}

// ---------------------------
// TEXT EXPORT (.TXT)
// ---------------------------
elseif ($format === "text") {

    $text = $_POST["textdata"] ?? $jsonData["textdata"] ?? null;

    if (!$text) {
        echo json_encode(["status"=>0, "message"=>"Text data missing"]);
        exit;
    }

    $filename = "note_" . time() . ".txt";
    $filepath = $upload_dir . $filename;

    file_put_contents($filepath, $text);
}

// ---------------------------
// INVALID FORMAT
// ---------------------------
else {
    echo json_encode(["status"=>0, "message"=>"Invalid format"]);
    exit;
}

// ---------------------------
// SAVE RECORD TO DATABASE
// ---------------------------
$stmt = $conn->prepare(
    "INSERT INTO exports (format, filename, description) VALUES (?, ?, ?)"
);
$stmt->bind_param("sss", $format, $filename, $description);

if (!$stmt->execute()) {
    echo json_encode([
        "status"=>0,
        "message"=>"SQL Error",
        "error"=>$stmt->error
    ]);
    exit;
}

// ---------------------------
// SUCCESS RESPONSE
// ---------------------------
echo json_encode([
    "status" => 1,
    "message" => "Export Successful",
    "file" => $filename,
    "file_url" => "exports/" . $filename
]);
exit;
