<?php
include(__DIR__ . "/db.php");

$user_id = $_GET['user_id'];

$result = $conn->query("SELECT * FROM reading_sessions WHERE user_id=$user_id");

$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
?>