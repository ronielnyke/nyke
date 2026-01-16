<?php
$conn = new mysqli("localhost", "root", "", "lambunao_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
