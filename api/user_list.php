<?php
header('Content-Type: application/json; charset=utf-8');
require 'db.php';

if (!$conn) {
    echo json_encode([
        "success" => false,
        "error" => "Không kết nối DB"
    ]);
    exit;
}

$sql = "SELECT 
            u.user_id,
            u.username,
            u.full_name,
            r.role_name,
            u.status
        FROM users u
        LEFT JOIN roles r ON u.role_id = r.role_id";

$result = $conn->query($sql);

if (!$result) {
    echo json_encode([
        "success" => false,
        "error" => $conn->error
    ]);
    exit;
}

$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = [
        "user_id"   => $row["user_id"],
        "username"  => $row["username"],
        "full_name" => $row["full_name"],
        "role"      => $row["role_name"],
        "status"    => $row["status"] == 1 ? "Hoạt động" : "Khoá"
    ];
}

echo json_encode([
    "success" => true,
    "data" => $data
]);
