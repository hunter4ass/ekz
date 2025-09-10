<?php
require_once "db.php";

# === Добавление машины ===
if (isset($_POST['add_car'])) {
    $owner = $_POST['owner'];
    $number = $_POST['car_number'];
    $conn->query("INSERT INTO cars (owner, car_number) VALUES ('$owner', '$number')");
    header("Location: index.php");
    exit;
}

# === Добавление нарушения ===
if (isset($_POST['add_violation'])) {
    $car_id = $_POST['car_id'];
    $date = $_POST['violation_date'];
    $time = $_POST['violation_time'];
    $type = $_POST['violation_type'];
    $fine = $_POST['fine'];

    $conn->query("INSERT INTO violations (car_id, violation_date, violation_time, violation_type, fine) 
                  VALUES ($car_id,'$date','$time','$type',$fine)");
    header("Location: index.php");
    exit;
}

# === Оплата штрафа ===
if (isset($_GET['pay'])) {
    $id = $_GET['pay'];
    $conn->query("UPDATE violations SET paid=1 WHERE id=$id");

    # Проверка: если все штрафы оплачены — удалить машину
    $car_id = $conn->query("SELECT car_id FROM violations WHERE id=$id")->fetch_assoc()['car_id'];
    $unpaid = $conn->query("SELECT COUNT(*) as cnt FROM violations WHERE car_id=$car_id AND paid=0")->fetch_assoc()['cnt'];
    if ($unpaid == 0) {
        $conn->query("DELETE FROM cars WHERE id=$car_id");
    }
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Учёт нарушений ПДД</title>
    <style>
        body { font-family: Arial; margin: 30px; }
        h2 { margin-top: 40px; }
        table { border-collapse: collapse; width: 100%; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
        th { background: #eee; }
        .btn { padding: 4px 8px; border-radius: 3px; text-decoration: none; }
        .pay { background: #28a745; color: white; }
    </style>
</head>
<body>
<h1>Учёт нарушений ПДД</h1>

<!-- Добавить машину -->
<h2>Новая машина</h2>
<form method="POST">
    <input type="text" name="owner" placeholder="ФИО владельца" required>
    <input type="text" name="car_number" placeholder="Номер машины" required>
    <button type="submit" name="add_car">Добавить</button>
</form>

<!-- Добавить нарушение -->
<h2>Добавить нарушение</h2>
<form method="POST">
    <select name="car_id" required>
        <option value="">-- Выберите машину --</option>
        <?php
        $cars = $conn->query("SELECT * FROM cars");
        while ($c = $cars->fetch_assoc()) {
            echo "<option value='{$c['id']}'>{$c['car_number']} ({$c['owner']})</option>";
        }
        ?>
    </select>
    <input type="date" name="violation_date" required>
    <input type="time" name="violation_time" required>
    <input type="text" name="violation_type" placeholder="Вид нарушения" required>
    <input type="number" step="0.01" name="fine" placeholder="Сумма штрафа" required>
    <button type="submit" name="add_violation">Добавить</button>
</form>

<!-- Список машин и нарушений -->
<h2>Список нарушений</h2>
<?php
$cars = $conn->query("SELECT * FROM cars");
if ($cars->num_rows > 0) {
    while ($car = $cars->fetch_assoc()) {
        echo "<h3>Машина: {$car['car_number']} — Владелец: {$car['owner']}</h3>";
        $violations = $conn->query("SELECT * FROM violations WHERE car_id={$car['id']}");
        if ($violations->num_rows > 0) {
            echo "<table><tr><th>Дата</th><th>Время</th><th>Нарушение</th><th>Штраф</th><th>Статус</th><th>Действие</th></tr>";
            while ($v = $violations->fetch_assoc()) {
                $status = $v['paid'] ? "Оплачен" : "Не оплачен";
                $btn = $v['paid'] ? "" : "<a class='btn pay' href='?pay={$v['id']}'>Оплатить</a>";
                echo "<tr>
                        <td>{$v['violation_date']}</td>
                        <td>{$v['violation_time']}</td>
                        <td>{$v['violation_type']}</td>
                        <td>{$v['fine']} руб.</td>
                        <td>$status</td>
                        <td>$btn</td>
                      </tr>";
            }
            echo "</table>";
        } else {
            echo "Нет нарушений.<br>";
        }
    }
} else {
    echo "Нет машин в базе.";
}
?>
</body>
</html>
