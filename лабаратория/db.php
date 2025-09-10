<?php
$host = "localhost";
$user = "root"; // стандартный логин для XAMPP
$pass = "";     // стандартный пароль пустой
$db   = "laboratory_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Ошибка подключения: " . $conn->connect_error);
}
?>
