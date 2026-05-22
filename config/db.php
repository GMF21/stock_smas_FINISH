<?php
$conn = new mysqli("localhost", "root", "", "stock_system");

if ($conn->connect_error) {
    die("Erro na ligação: " . $conn->connect_error);
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>