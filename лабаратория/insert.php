<?php
include "db.php";

$fio = $_POST['fio'];
$gender = $_POST['gender'];
$age = $_POST['age'];
$marital_status = $_POST['marital_status'];
$children = $_POST['children'];
$position = $_POST['position'];
$degree = $_POST['degree'];

$sql = "INSERT INTO employees (fio, gender, age, marital_status, children, position, degree)
        VALUES ('$fio', '$gender', $age, '$marital_status', $children, '$position', '$degree')";

if ($conn->query($sql)) {
    header("Location: index.php");
} else {
    echo "Ошибка: " . $conn->error;
}
?>
