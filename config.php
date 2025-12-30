<?php
$host = "localhost";
$user = "root";          // your DB username
$pass = "";              // your DB password
$dbname = "sign_app";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
