<?php
$conn = new mysqli("localhost", "root", "", "coinmarket");
if ($conn->connect_error) {
    die("Lỗi kết nối CSDL: " . $conn->connect_error);
}
// Set charset để hiển thị tiếng Việt nếu cần
$conn->set_charset("utf8mb4");
?>