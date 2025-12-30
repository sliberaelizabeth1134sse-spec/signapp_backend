<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header("Content-Type: application/json");

/* DB CONFIG */
$host = "localhost";
$user = "root";
$pass = "";
$db   = "help_support_app";

/* CONNECT */
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    echo json_encode([
        "status" => "error",
        "message" => "DB error: " . $conn->connect_error
    ]);
    exit;
}

/* FETCH HELP CONTENT */
$sql = "SELECT id, title, description FROM help_support";
$result = $conn->query($sql);

if (!$result) {
    echo json_encode([
        "status" => "error",
        "message" => $conn->error
    ]);
    exit;
}

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = [
        "id" => $row["id"],
        "question" => $row["title"],
        "answer" => $row["description"]
    ];
}

/* OUTPUT */
echo json_encode([
    "status" => "success",
    "count" => count($data),
    "data" => $data
]);

$conn->close();
?>
