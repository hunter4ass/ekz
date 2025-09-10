<?php
require_once "db.php";

# === Добавить автомобиль в базу ===
if (isset($_POST['add_car'])) {
    $brand = $_POST['brand'];
    $engine = $_POST['engine_volume'];
    $year = $_POST['release_year'];

    $conn->query("INSERT INTO cars (brand, engine_volume, release_year) 
                  VALUES ('$brand', $engine, $year)");
    header("Location: index.php");
    exit;
}

# === Заявка клиента ===
$message = "";
if (isset($_POST['add_client'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $brand = $_POST['desired_brand'];
    $engine = $_POST['desired_engine'];
    $year = $_POST['desired_year'];

    # Поиск машины
    $car = $conn->query("SELECT * FROM cars 
                         WHERE brand='$brand' AND engine_volume=$engine AND release_year=$year
                         LIMIT 1");

    if ($car->num_rows > 0) {
        $c = $car->fetch_assoc();
        $message = "✅ Машина найдена: {$c['brand']}, {$c['engine_volume']} л, {$c['release_year']} г.";
    } else {
        # Сохраняем клиента
        $conn->query("INSERT INTO clients (name, phone, desired_brand, desired_engine, desired_year) 
                      VALUES ('$name', '$phone', '$brand', $engine, $year)");
        $message = "Подходящей машины нет. Заявка сохранена, клиент будет оповещён.";
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Картотека автомагазина</title>
    <style>
        body { font-family: Arial; margin: 30px; }
        h2 { margin-top: 40px; }
        table { border-collapse: collapse; width: 100%; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
        th { background: #eee; }
        .msg { margin: 15px 0; padding: 10px; background: #f0f0f0; }
    </style>
</head>
<body>
<h1>Картотека автомагазина</h1>

<!-- Сообщение -->
<?php if ($message) echo "<div class='msg'>$message</div>"; ?>

<!-- Добавление авто -->
<h2>Добавить автомобиль</h2>
<form method="POST">
    <input type="text" name="brand" placeholder="Марка" required>
    <input type="number" step="0.1" name="engine_volume" placeholder="Объем двигателя (л)" required>
    <input type="number" name="release_year" placeholder="Год выпуска" required>
    <button type="submit" name="add_car">Добавить</button>
</form>

<!-- Заявка клиента -->
<h2>Заявка клиента</h2>
<form method="POST">
    <input type="text" name="name" placeholder="Имя клиента" required>
    <input type="text" name="phone" placeholder="Телефон" required>
    <input type="text" name="desired_brand" placeholder="Марка" required>
    <input type="number" step="0.1" name="desired_engine" placeholder="Объем двигателя (л)" required>
    <input type="number" name="desired_year" placeholder="Год выпуска" required>
    <button type="submit" name="add_client">Оформить заявку</button>
</form>

<!-- Список автомобилей -->
<h2>Автомобили в наличии</h2>
<?php
$cars = $conn->query("SELECT * FROM cars ORDER BY release_year DESC");
if ($cars->num_rows > 0) {
    echo "<table><tr><th>Марка</th><th>Двигатель</th><th>Год</th></tr>";
    while ($c = $cars->fetch_assoc()) {
        echo "<tr><td>{$c['brand']}</td><td>{$c['engine_volume']} л</td><td>{$c['release_year']}</td></tr>";
    }
    echo "</table>";
} else {
    echo "Машин пока нет.";
}
?>

<!-- Список клиентов -->
<h2>Заявки клиентов</h2>
<?php
$clients = $conn->query("SELECT * FROM clients ORDER BY id DESC");
if ($clients->num_rows > 0) {
    echo "<table><tr><th>Имя</th><th>Телефон</th><th>Марка</th><th>Двигатель</th><th>Год</th><th>Оповещен</th></tr>";
    while ($cl = $clients->fetch_assoc()) {
        $notified = $cl['notified'] ? "Да" : "Нет";
        echo "<tr>
                <td>{$cl['name']}</td>
                <td>{$cl['phone']}</td>
                <td>{$cl['desired_brand']}</td>
                <td>{$cl['desired_engine']} л</td>
                <td>{$cl['desired_year']}</td>
                <td>$notified</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "Заявок пока нет.";
}
?>
</body>
</html>
