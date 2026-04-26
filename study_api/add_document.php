<?phpinclude 'db.php';
$json = file_get_contents('php://input');
$data = json_decode($json, true);

if (!empty($data)) {
    foreach ($data as $item) {
        $stmt = $conn->prepare("INSERT INTO documents (id, user_id, file_name, file_path, total_pages, last_page_read, total_reading_minutes, date_added, last_opened) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?) 
            ON DUPLICATE KEY UPDATE last_page_read=VALUES(last_page_read), total_reading_minutes=VALUES(total_reading_minutes)");
        
        $stmt->bind_param("iissiiiss", $item['id'], $item['userId'], $item['fileName'], $item['filePath'], $item['totalPages'], $item['lastPageRead'], $item['totalReadingMinutes'], $item['dateAdded'], $item['lastOpened']);
        $stmt->execute();
    }
    echo json_encode(["status" => "success"]);
}
?>