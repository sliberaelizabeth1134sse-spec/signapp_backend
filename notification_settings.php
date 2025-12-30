<?php
header("Content-Type: application/json; charset=UTF-8");
error_reporting(E_ALL);
ini_set("display_errors", 1);

echo ""; // force output buffer start

$conn = new mysqli("localhost", "root", "", "sign_app");
if ($conn->connect_error) {
    echo json_encode(["status"=>0,"error"=>"DB connection failed"]);
    exit;
}

$action = $_REQUEST['action'] ?? '';

if ($action === '') {
    echo json_encode(["status"=>0,"error"=>"Action missing"]);
    exit;
}

/* ---------- GET ---------- */
if ($action === "get") {
    $user_id = intval($_GET['user_id'] ?? 0);
    if (!$user_id) {
        echo json_encode(["status"=>0,"error"=>"user_id missing"]);
        exit;
    }

    $res = $conn->query("SELECT * FROM notification_settings WHERE user_id=$user_id");
    if ($res->num_rows === 0) {
        $conn->query("INSERT INTO notification_settings (user_id) VALUES ($user_id)");
        $res = $conn->query("SELECT * FROM notification_settings WHERE user_id=$user_id");
    }

    echo json_encode(["status"=>1,"data"=>$res->fetch_assoc()]);
    exit;
}

/* ---------- UPDATE ---------- */
if ($action === "update") {
    echo json_encode([
        "status"=>1,
        "received"=>$_POST
    ]);
    exit;
}

echo json_encode(["status"=>0,"error"=>"Invalid action"]);
exit;
