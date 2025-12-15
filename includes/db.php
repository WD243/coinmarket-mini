<?php
$conn = new mysqli("localhost", "root", "", "coinmarket");
if ($conn->connect_error) {
    die("Lỗi kết nối CSDL");
}
?>
