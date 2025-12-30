<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Content-Type: application/json");

// ------------------
// DATABASE CONNECTION
// ------------------
$conn = new mysqli("localhost", "root", "", "sign_app");

if ($conn->connect_error) {
    echo json_encode([
        "status" => 0,
        "message" => "Database connection failed",
        "error" => $conn->connect_error
    ]);
    exit;
}

// ------------------
// SQL QUERY
// ------------------
$sql = "SELECT id, title, content_type, created_at 
        FROM history 
        ORDER BY created_at DESC";

$result = $conn->query($sql);

if (!$result) {
    echo json_encode([
        "status" => 0,
        "message" => "SQL query failed",
        "error" => $conn->error
    ]);
    exit;
}

$history = [];

while ($row = $result->fetch_assoc()) {
    $history[] = $row;
}

// ------------------
// SEND RESPONSE
// ------------------
echo json_encode([
    "status" => 1,
    "history" => $history
], JSON_PRETTY_PRINT);

$conn->close();
?>
