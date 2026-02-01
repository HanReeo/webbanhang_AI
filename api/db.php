<?php
$conn = new mysqli(
    "127.0.0.1",  // hoặc "localhost"
    "root",
    "",
    "buoi5",
    4444          // PORT MySQL trong XAMPP
);

if ($conn->connect_error) {
    die("Kết nối DB lỗi: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
