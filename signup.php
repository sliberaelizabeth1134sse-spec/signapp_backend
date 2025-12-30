<?php
require "config.php";

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $raw = file_get_contents("php://input");
    $data = json_decode($raw, true);

    $name  = $data['name']     ?? null;
    $email = $data['email']    ?? null;
    $pass  = $data['password'] ?? null;

    if (!$name || !$email || !$pass) {
        echo json_encode([
            "status" => "error",
            "message" => "All fields are required."
        ]);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode([
            "status" => "error",
            "message" => "Invalid email format."
        ]);
        exit;
    }

    if (strlen($pass) < 6) {
        echo json_encode([
            "status" => "error",
            "message" => "Password must be at least 6 characters."
        ]);
        exit;
    }

    // ✅ Check if email already exists
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        echo json_encode([
            "status" => "error",
            "message" => "Email already exists."
        ]);
        exit;
    }

    $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        echo json_encode([
            "status" => "error",
            "message" => "Database error: " . $conn->error
        ]);
        exit;
    }

    $stmt->bind_param("sss", $name, $email, $hashed_pass);

    if ($stmt->execute()) {
        echo json_encode([
            "status" => "success",
            "message" => "Signup successful!"
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => $stmt->error
        ]);
    }

} else {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid request method."
    ]);
}
?>
