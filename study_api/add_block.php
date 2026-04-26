<?php
include 'db.php';
$json = file_get_contents('php://input');
$data = json_decode($json, true);

if (!empty($data)) {
    foreach ($data as $item) {
        $completed = $item['isCompleted'] ? 1 : 0;
        $stmt = $conn->prepare("INSERT INTO timetable_blocks (id, user_id, title, category, day_of_week, start_time, end_time, duration_minutes, notes, color, is_completed) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?) 
            ON DUPLICATE KEY UPDATE is_completed=VALUES(is_completed), title=VALUES(title)");
        
        $stmt->bind_param("iisssssissi", $item['id'], $item['userId'], $item['title'], $item['category'], $item['dayOfWeek'], $item['startTime'], $item['endTime'], $item['durationMinutes'], $item['notes'], $item['color'], $completed);
        $stmt->execute();
    }
    echo json_encode(["status" => "success"]);
}
?>