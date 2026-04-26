<?php
include(__DIR__ . "/db.php");

if (!isset($_GET['user_id'])) {
    echo json_encode(["error" => "user_id missing"]);
    exit;
}

$user_id = intval($_GET['user_id']);

$result = $conn->query("SELECT * FROM timetable_blocks WHERE user_id=$user_id");

$data = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

echo json_encode($data);
?>