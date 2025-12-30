<?php
header("Content-Type: application/json");
include "db.php";

$sql = "SELECT record_id, title, type, created_at 
        FROM records 
        ORDER BY created_at DESC 
        LIMIT 10";

$result = $conn->query($sql);

$data = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data[] = [
            "record_id" => $row["record_id"],
            "title"     => $row["title"],
            "type"      => $row["type"],
            "time"      => time_elapsed_string($row["created_at"])
        ];
    }
}

echo json_encode(["status" => "success", "data" => $data]);

// FUNCTION: Time formatting like "2 hours ago"
function time_elapsed_string($datetime) {
    $timestamp = strtotime($datetime);
    $difference = time() - $timestamp;

    if ($difference < 60) return "Just now";
    elseif ($difference < 3600) return floor($difference / 60) . " minutes ago";
    elseif ($difference < 86400) return floor($difference / 3600) . " hours ago";
    else return floor($difference / 86400) . " days ago";
}
?>
