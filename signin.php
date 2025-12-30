<?php
require "config.php";

// DEBUG
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Content-Type: application/json");

// Only allow POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid request method."
    ]);
    exit;
}

// Read JSON Body First
$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

// If JSON empty, fallback to POST form-data/url-encoded
$email = $data['email'] ?? $_POST['email'] ?? null;
$pass  = $data['password'] ?? $_POST['password'] ?? null;

// Debug if still empty
if (!$email || !$pass) {
    echo json_encode([
        "status" => "error",
        "message" => "Email and password are required.",
        "debug_raw" => $raw   // REMOVE after testing
    ]);
    exit;
}

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid email format."
    ]);
    exit;
}

// Prepare query
$sql = "SELECT id, name, email, password FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode([
        "status" => "error",
        "message" => "SQL prepare failed: " . $conn->error
    ]);
    exit;
}

$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid email or password."
    ]);
    exit;
}

$user = $result->fetch_assoc();

// Verify password
if (!password_verify($pass, $user['password'])) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid email or password."
    ]);
    exit;
}

// SUCCESS
echo json_encode([
    "status" => "success",
    "message" => "Login successful!",
    "user" => [
        "id" => $user['id'],
        "name" => $user['name'],
        "email" => $user['email']
    ]
]);
?>
