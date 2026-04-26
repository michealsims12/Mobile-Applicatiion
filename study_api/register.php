<?php
include "db.php";

$full_name = $_POST['full_name'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $full_name, $email, $password);

echo $stmt->execute()
    ? json_encode(["status"=>"success"])
    : json_encode(["status"=>"error"]);
?>