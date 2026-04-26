<?php
$host = "localhost";
$user = "root";
$password = "";
$db = "study_planner";

$conn = new mysqli($host, $user, $password, $db);

if ($conn->connect_error) {
    die(json_encode([
        "error" => "Database connection failed",
        "details" => $conn->connect_error
    ]));
}
?>