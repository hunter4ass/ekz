<?php
include "db.php";

$id = $_GET['id'];

$sql = "DELETE FROM employees WHERE id=$id";

if ($conn->query($sql)) {
    header("Location: index.php");
} else {
    echo "Ошибка: " . $conn->error;
}
?>
