<?php
header("Content-Type: application/json");
error_reporting(E_ALL);
ini_set("display_errors", 1);

$conn = new mysqli("localhost", "root", "", "sign_app");

if ($conn->connect_error) {
    echo json_encode(["status"=>0,"message"=>"DB connection failed"]);
    exit;
}

$action = $_REQUEST['action'] ?? '';

/* ---------- GET OFFLINE SETTINGS ---------- */
if ($action === "get") {

    $res = $conn->query("SELECT * FROM offline_settings LIMIT 1");

    if (!$res || $res->num_rows === 0) {
        echo json_encode(["status"=>0,"message"=>"Offline settings not found"]);
        exit;
    }

    $row = $res->fetch_assoc();

    echo json_encode([
        "status" => 1,
        "offline_only_mode" => (int)$row['offline_only_mode'],
        "storage_used_mb" => (int)$row['storage_used_mb']
    ]);
    exit;
}

/* ---------- UPDATE OFFLINE MODE ---------- */
if ($action === "update") {

    $input = json_decode(file_get_contents("php://input"), true);
    $mode = intval($input['offline_only_mode'] ?? $_POST['offline_only_mode'] ?? 0);

    $conn->query("UPDATE offline_settings SET offline_only_mode=$mode");

    echo json_encode([
        "status" => 1,
        "message" => "Offline mode updated",
        "offline_only_mode" => $mode
    ]);
    exit;
}

/* ---------- INVALID ---------- */
echo json_encode(["status"=>0,"message"=>"Invalid action"]);
exit;
