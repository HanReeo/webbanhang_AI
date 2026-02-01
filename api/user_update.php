<?php
require 'db.php';

$id        = (int)$_POST['user_id'];
$username  = trim($_POST['username']);
$password  = trim($_POST['password']); // có thể rỗng
$full_name = trim($_POST['full_name']);
$role      = $_POST['role'];
$status    = (int)$_POST['status']; // 1 / 0

if ($id <= 0 || $username == "") {
    echo "Dữ liệu không hợp lệ";
    exit;
}

$role_id = ($role === 'Admin') ? 1 : 2;

if ($password !== "") {
    // CÓ đổi mật khẩu
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    $sql = "UPDATE users 
            SET username=?, password=?, full_name=?, role_id=?, status=?
            WHERE user_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "sssiii",
        $username,
        $password_hash,
        $full_name,
        $role_id,
        $status,
        $id
    );
} else {
    // KHÔNG đổi mật khẩu
    $sql = "UPDATE users 
            SET username=?, full_name=?, role_id=?, status=?
            WHERE user_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "ssiii",
        $username,
        $full_name,
        $role_id,
        $status,
        $id
    );
}

echo $stmt->execute() ? "success" : $stmt->error;
