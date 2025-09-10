<?php
require_once "db.php";

$message = "";

# === Регистрация въезда ===
if (isset($_POST['add_car'])) {
    $owner = $_POST['owner'];
    $car_model = $_POST['car_model'];
    $discount = $_POST['discount'] ?? 0;
    $time = date("Y-m-d H:i:s");

    $conn->query("INSERT INTO cars (owner, car_model, entry_time, discount) 
                  VALUES ('$owner','$car_model','$time',$discount)");
    header("Location: index.php");
    exit;
}

# === Выезд автомобиля (начисление оплаты) ===
if (isset($_GET['exit'])) {
    $id = $_GET['exit'];

    $car = $conn->query("SELECT * FROM cars WHERE id=$id")->fetch_assoc();
    $entry = new DateTime($car['entry_time']);
    $exit = new DateTime();
    $hours = max(1, $entry->diff($exit)->h + $entry->diff($exit)->days * 24);

    $rate = $car['hourly_rate'];
    $discount = $car['discount'];
    $cost = $hours * $rate * (1 - $discount/100);

    $conn->query("UPDATE cars SET exit_time='".$exit->format("Y-m-d H:i:s")."', 
                  debt = debt + $cost WHERE id=$id");

    $message = "✅ Начислено $cost руб. за $hours ч.";
}

# === Оплата задолженности ===
if (isset($_POST['pay'])) {
    $id = $_POST['car_id'];
    $amount = $_POST['amount'];

    $conn->query("UPDATE cars SET debt = GREATEST(debt - $amount, 0) WHERE id=$id");
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Автостоянка</title>
    <style>
        body { font-family: Arial; margin: 30px; }
        h2 { margin-top: 40px; }
        table { border-collapse: collapse; width: 100%; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
        th { background: #eee; }
        .msg { margin: 15px 0; padding: 10px; background: #f0f0f0; }
        .exit { background: #007bff; color: white; padding: 4px 8px; text-decoration: none; border-radius: 3px; }
    </style>
</head>
<body>
<h1>Автостоянка</h1>

<?php if ($message) echo "<div class='msg'>$message</div>"; ?>

<!-- Добавление автомобиля -->
<h2>Въезд автомобиля</h2>
<form method="POST">
    <input type="text" name="owner" placeholder="ФИО владельца" required>
    <input type="text" name="car_model" placeholder="Марка авто" required>
    <input type="number" name="discount" placeholder="Скидка (%)" value="0">
    <button type="submit" name="add_car">Зарегистрировать въезд</button>
</form>

<!-- Оплата -->
<h2>Оплата задолженности</h2>
<form method="POST">
    <select name="car_id" required>
        <option value="">-- Выберите авто --</option>
        <?php
        $cars = $conn->query("SELECT * FROM cars");
        while ($c = $cars->fetch_assoc()) {
            echo "<option value='{$c['id']}'>{$c['car_model']} ({$c['owner']}) - долг {$c['debt']} руб.</option>";
        }
        ?>
    </select>
    <input type="number" step="0.01" name="amount" placeholder="Сумма оплаты" required>
    <button type="submit" name="pay">Оплатить</button>
</form>

<!-- Таблица автомобилей -->
<h2>Список автомобилей</h2>
<?php
$cars = $conn->query("SELECT * FROM cars ORDER BY id DESC");
if ($cars->num_rows > 0) {
    echo "<table><tr><th>Владелец</th><th>Марка</th><th>Въезд</th><th>Выезд</th><th>Скидка</th><th>Задолженность</th><th>Действие</th></tr>";
    while ($c = $cars->fetch_assoc()) {
        $exit = $c['exit_time'] ? $c['exit_time'] : "-";
        echo "<tr>
                <td>{$c['owner']}</td>
                <td>{$c['car_model']}</td>
                <td>{$c['entry_time']}</td>
                <td>$exit</td>
                <td>{$c['discount']}%</td>
                <td>{$c['debt']} руб.</td>
                <td>";
        if (!$c['exit_time']) {
            echo "<a class='exit' href='?exit={$c['id']}'>Выезд</a>";
        }
        echo "</td></tr>";
    }
    echo "</table>";
} else {
    echo "Машин пока нет.";
}
?>
</body>
</html>
