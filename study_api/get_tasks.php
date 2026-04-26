<?php
include(__DIR__ . "/db.php");

$block_id = $_GET['block_id'];

$result = $conn->query("SELECT * FROM session_tasks WHERE block_id=$block_id");

$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
?>