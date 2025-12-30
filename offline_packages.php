<?php
header("Content-Type: application/json");
error_reporting(E_ALL);
ini_set("display_errors", 1);

$conn = new mysqli("localhost", "root", "", "sign_app");

if ($conn->connect_error) {
    echo json_encode(["status" => 0, "message" => "DB connection failed"]);
    exit;
}

$action = $_REQUEST['action'] ?? '';

/* ---------- GET DATA ---------- */
if ($action === "get") {

    $settingsRes = $conn->query("SELECT * FROM offline_settings LIMIT 1");
    if (!$settingsRes) {
        echo json_encode(["status"=>0,"error"=>$conn->error]);
        exit;
    }
    $settings = $settingsRes->fetch_assoc();

    $packages = [];
    $res = $conn->query("SELECT * FROM offline_packages");
    while ($row = $res->fetch_assoc()) {
        $packages[] = $row;
    }

    echo json_encode([
        "status" => 1,
        "storage_used_mb" => (int)$settings['storage_used_mb'],
        "offline_only_mode" => (int)$settings['offline_only_mode'],
        "packages" => $packages
    ]);
    exit;
}

/* ---------- TOGGLE ---------- */
if ($action === "toggle") {

    $mode = intval($_POST['offline_only_mode'] ?? 0);
    $conn->query("UPDATE offline_settings SET offline_only_mode=$mode");

    echo json_encode([
        "status" => 1,
        "message" => "Offline mode updated",
        "offline_only_mode" => $mode
    ]);
    exit;
}

/* ---------- DOWNLOAD ---------- */
if ($action === "download") {

    $id = intval($_POST['package_id'] ?? 0);
    if (!$id) {
        echo json_encode(["status"=>0,"message"=>"package_id required"]);
        exit;
    }

    $pkg = $conn->query("SELECT size_mb FROM offline_packages WHERE id=$id")->fetch_assoc();
    $size = $pkg['size_mb'];

    $conn->query("UPDATE offline_packages SET is_downloaded=1 WHERE id=$id");
    $conn->query("UPDATE offline_settings SET storage_used_mb = storage_used_mb + $size");

    echo json_encode(["status"=>1,"message"=>"Package downloaded"]);
    exit;
}

/* ---------- REMOVE ---------- */
if ($action === "remove") {

    $id = intval($_POST['package_id'] ?? 0);
    if (!$id) {
        echo json_encode(["status"=>0,"message"=>"package_id required"]);
        exit;
    }

    $pkg = $conn->query("SELECT size_mb FROM offline_packages WHERE id=$id")->fetch_assoc();
    $size = $pkg['size_mb'];

    $conn->query("UPDATE offline_packages SET is_downloaded=0 WHERE id=$id");
    $conn->query("UPDATE offline_settings SET storage_used_mb = storage_used_mb - $size");

    echo json_encode(["status"=>1,"message"=>"Package removed"]);
    exit;
}

/* ---------- INVALID ---------- */
echo json_encode(["status"=>0,"message"=>"Invalid action"]);
exit;
