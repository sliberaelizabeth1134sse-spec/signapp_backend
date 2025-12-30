<?php
// FORCE JSON OUTPUT
header("Content-Type: application/json");

// SHOW ALL ERRORS (VERY IMPORTANT)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// DB CONNECTION
$conn = new mysqli("localhost", "root", "", "sign_app");

if ($conn->connect_error) {
    echo json_encode([
        "status" => 0,
        "error" => "DB Connection failed",
        "details" => $conn->connect_error
    ]);
    exit;
}

// CHECK REQUEST METHOD
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status"=>0, "message"=>"Invalid request method"]);
    exit;
}

// CHECK POST DATA
if (!isset($_POST['feedback'])) {
    echo json_encode(["status"=>0, "message"=>"Feedback not received"]);
    exit;
}

$feedback = trim($_POST['feedback']);
$email = $_POST['email'] ?? null;

// FILE UPLOAD
$filePath = null;

if (isset($_FILES['file']) && $_FILES['file']['error'] === 0) {

    $uploadDir = "uploads/";

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $fileName = time() . "_" . basename($_FILES['file']['name']);
    $filePath = $uploadDir . $fileName;

    if (!move_uploaded_file($_FILES['file']['tmp_name'], $filePath)) {
        echo json_encode(["status"=>0, "message"=>"File upload failed"]);
        exit;
    }
}

// INSERT INTO DATABASE
$stmt = $conn->prepare(
    "INSERT INTO feedback (feedback, email, file_path) VALUES (?, ?, ?)"
);

if (!$stmt) {
    echo json_encode([
        "status"=>0,
        "error"=>"Prepare failed",
        "details"=>$conn->error
    ]);
    exit;
}

$stmt->bind_param("sss", $feedback, $email, $filePath);

if ($stmt->execute()) {
    echo json_encode([
        "status"=>1,
        "message"=>"Feedback submitted successfully"
    ]);
} else {
    echo json_encode([
        "status"=>0,
        "error"=>"Execute failed",
        "details"=>$stmt->error
    ]);
}

$stmt->close();
$conn->close();

