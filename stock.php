<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include(__DIR__ . "/config/db.php");

if (isset($_POST['login'])) {

    $user = $_POST['username'];
    $pass = md5($_POST['password']);

    $sql = "
        SELECT * 
        FROM users 
        WHERE username='$user' 
        AND password='$pass'
    ";

    $res = $conn->query($sql);

    if ($res && $res->num_rows > 0) {

        $_SESSION['user'] = $user;

        header("Location: stock.php?page=dashboard");
        exit();

    } else {

        $erro = "Login inválido!";
    }
}

$page = $_GET['page'] ?? 'dashboard';

if (!isset($_SESSION['user'])) {

    include(__DIR__ . "/auth/login.php");
    exit();
}

$allowed = [
    'dashboard',
    'produtos',
    'movimento',
    'historico'
];

if (!in_array($page, $allowed)) {
    $page = 'dashboard';
}

include(__DIR__ . "/pages/$page.php");

?>