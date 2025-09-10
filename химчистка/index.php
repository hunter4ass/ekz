<?php
require_once "db.php";

// === Добавление заявки ===
if (isset($_POST['add_order'])) {
    $owner = $_POST['owner'];
    $item = $_POST['item_desc'];
    $service = $_POST['service_type'];
    $date = $_POST['receive_date'];
    $price = $_POST['price'];

    $conn->query("INSERT INTO orders (owner, item_desc, service_type, receive_date, price) 
                  VALUES ('$owner','$item','$service','$date',$price)");
    header("Location: index.php");
    exit;
}

// === Удаление заявки ===
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM orders WHERE id=$id");
    header("Location: index.php");
    exit;
}

// === Изменение статуса на 'Готов' ===
if (isset($_GET['ready'])) {
    $id = $_GET['ready'];
    $conn->query("UPDATE orders SET status='Готов' WHERE id=$id");
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Химчистка</title>
    <style>
        body { font-family: Arial; margin: 30px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
        th { background: #eee; }
        .btn { padding: 5px 10px; border-radius: 4px; text-decoration: none; }
        .delete { background: #dc3545; color: white; }
        .ready { background: #28a745; color: white; }
        .print { background: #007bff; color: white; }
    </style>
</head>
<body>
<h1>Химчистка</h1>

<!-- Форма добавления -->
<h2>Новая заявка</h2>
<form method="POST">
    <input type="text" name="owner" placeholder="ФИО владельца" required>
    <input type="text" name="item_desc" placeholder="Описание изделия" required>
    <input type="text" name="service_type" placeholder="Вид услуги" required>
    <input type="date" name="receive_date" required>
    <input type="number" step="0.01" name="price" placeholder="Стоимость" required>
    <button type="submit" name="add_order">Добавить</button>
</form>

<!-- Список заявок -->
<h2>Заявки</h2>
<?php
$result = $conn->query("SELECT * FROM orders ORDER BY id DESC");
if ($result->num_rows > 0) {
    echo "<table><tr><th>ФИО</th><th>Изделие</th><th>Услуга</th><th>Дата</th><th>Стоимость</th><th>Статус</th><th>Действия</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['owner']}</td>
                <td>{$row['item_desc']}</td>
                <td>{$row['service_type']}</td>
                <td>{$row['receive_date']}</td>
                <td>{$row['price']} руб.</td>
                <td>{$row['status']}</td>
                <td>
                    <a class='btn ready' href='?ready={$row['id']}'>Готово</a>
                    <a class='btn print' href='receipt.php?id={$row['id']}' target='_blank'>Квитанция</a>
                    <a class='btn delete' href='?delete={$row['id']}' onclick=\"return confirm('Удалить заявку?');\">Удалить</a>
                </td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "Заявок пока нет.";
}
?>
</body>
</html>
