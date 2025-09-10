<?php
require_once "db.php";

$id = $_GET['id'];
$order = $conn->query("SELECT * FROM orders WHERE id=$id")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Квитанция</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        .receipt { border: 1px solid #000; padding: 20px; width: 400px; }
        h2 { text-align: center; }
    </style>
</head>
<body onload="window.print()">
<div class="receipt">
    <h2>Квитанция</h2>
    <p><b>Номер заказа:</b> <?= $order['id'] ?></p>
    <p><b>ФИО владельца:</b> <?= $order['owner'] ?></p>
    <p><b>Изделие:</b> <?= $order['item_desc'] ?></p>
    <p><b>Услуга:</b> <?= $order['service_type'] ?></p>
    <p><b>Дата приёма:</b> <?= $order['receive_date'] ?></p>
    <p><b>Стоимость:</b> <?= $order['price'] ?> руб.</p>
    <p><b>Статус:</b> <?= $order['status'] ?></p>
    <hr>
    <p>Спасибо за обращение!</p>
</div>
</body>
</html>
