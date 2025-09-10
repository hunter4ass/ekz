<?php
include "db.php";

$id = $_POST['id'];
$fio = $_POST['fio'];
$gender = $_POST['gender'];
$age = $_POST['age'];
$marital_status = $_POST['marital_status'];
$children = $_POST['children'];
$position = $_POST['position'];
$degree = $_POST['degree'];

$sql = "UPDATE employees SET 
        fio='$fio', gender='$gender', age=$age, 
        marital_status='$marital_status', children=$children, 
        position='$position', degree='$degree'
        WHERE id=$id";

if ($conn->query($sql)) {
    header("Location: index.php");
} else {
    echo "Ошибка: " . $conn->error;
}
?>
