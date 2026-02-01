<?php
require 'db.php';

$id = $_POST['user_id'];

$stmt = $conn->prepare("DELETE FROM users WHERE user_id=?");
$stmt->bind_param("i", $id);

echo $stmt->execute() ? "success" : "error";
