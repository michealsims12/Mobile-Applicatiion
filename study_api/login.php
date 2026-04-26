<?php
include(__DIR__ . "/db.php");

$email = $_POST['email'];
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT id, password FROM users WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    if ($password === $user['password'] || password_verify($password, $user['password'])) {
        echo json_encode([
            "status"=>"success",
            "user_id"=>$user['id']
        ]);
    } else {
        echo json_encode(["status"=>"wrong_password"]);
    }
}
?>