<?php
include 'db.php';
$json = file_get_contents('php://input');
$data = json_decode($json, true);

if (!empty($data)) {
    foreach ($data as $item) {
        $stmt = $conn->prepare("INSERT INTO reading_sessions (id, document_id, user_id, start_time, end_time, duration_minutes, pages_read, date) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?) 
            ON DUPLICATE KEY UPDATE duration_minutes=VALUES(duration_minutes)");
        
        $stmt->bind_param("iiiisiis", $item['id'], $item['documentId'], $item['userId'], $item['startTime'], $item['endTime'], $item['durationMinutes'], $item['pagesRead'], $item['date']);
        $stmt->execute();
    }
    echo json_encode(["status" => "success"]);
}
?>