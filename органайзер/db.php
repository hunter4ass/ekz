<?php
$host = "localhost";
$user = "root"; // XAMPP по умолчанию
$pass = "";
$db   = "organizer_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Ошибка подключения: " . $conn->connect_error);
}
?>
