<?php
include 'db.php';$json = file_get_contents('php://input');
$data = json_decode($json, true);

if (!empty($data)) {
    foreach ($data as $item) {
        $completed = $item['isCompleted'] ? 1 : 0;
        $stmt = $conn->prepare("INSERT INTO session_tasks (id, block_id, task_title, is_completed, order_index) 
            VALUES (?, ?, ?, ?, ?) 
            ON DUPLICATE KEY UPDATE is_completed=VALUES(is_completed)");
        
        $stmt->bind_param("iisii", $item['id'], $item['blockId'], $item['taskTitle'], $completed, $item['orderIndex']);
        $stmt->execute();
    }
    echo json_encode(["status" => "success"]);
}
?>
