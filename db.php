<?php
$conn = new mysqli("localhost", "root", "", "jwt_auth");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>