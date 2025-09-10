<?php
function db() {
    $mysqli = new mysqli("localhost", "root", "", "autokassa");
    if ($mysqli->connect_errno) {
        die("Ошибка подключения: " . $mysqli->connect_error);
    }
    return $mysqli;
}
?>