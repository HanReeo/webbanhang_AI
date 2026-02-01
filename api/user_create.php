<?php
require 'db.php';

$username  = trim($_POST['username']);
$password  = trim($_POST['password']);
$full_name = trim($_POST['full_name']);
$role      = $_POST['role'];
$status    = (int)$_POST['status']; // 1 / 0

if ($username == "" || $password == "") {
    echo "Thiếu username hoặc password";
    exit;
}

$role_id = ($role === 'Admin') ? 1 : 2;
$password_hash = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (username, password, full_name, role_id, status)
        VALUES (?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssii",
    $username,
    $password_hash,
    $full_name,
    $role_id,
    $status
);

echo $stmt->execute() ? "success" : $stmt->error;
