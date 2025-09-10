<?php
require_once "db.php";
$message = "";

# === Добавление экспоната ===
if (isset($_POST['add_exhibit'])) {
    $name = $_POST['name'];
    $author = $_POST['author'];
    $year = $_POST['year_created'];
    $category = $_POST['category'];
    $cost = $_POST['cost'];

    $conn->query("INSERT INTO exhibits (name, author, year_created, category, cost) 
                  VALUES ('$name','$author',$year,'$category',$cost)");
    header("Location: index.php");
    exit;
}

# === Проведение инвентаризации ===
if (isset($_POST['inventory'])) {
    $exhibit_id = $_POST['exhibit_id'];
    $present = $_POST['present'] ? 1 : 0;
    $date = date("Y-m-d");

    $conn->query("INSERT INTO inventory (exhibit_id, checked_date, present) 
                  VALUES ($exhibit_id,'$date',$present)");
    $conn->query("UPDATE exhibits SET in_stock=$present WHERE id=$exhibit_id");

    $message = "Инвентаризация проведена.";
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Музей</title>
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
<h1>Музей</h1>

<?php if ($message) echo "<div class='msg'>$message</div>"; ?>

<!-- Добавление экспоната -->
<h2>Новый экспонат</h2>
<form method="POST">
    <input type="text" name="name" placeholder="Название" required>
    <input type="text" name="author" placeholder="Автор / Создатель">
    <input type="number" name="year_created" placeholder="Год создания">
    <input type="text" name="category" placeholder="Категория">
    <input type="number" step="0.01" name="cost" placeholder="Стоимость">
    <button type="submit" name="add_exhibit">Добавить</button>
</form>

<!-- Проведение инвентаризации -->
<h2>Инвентаризация</h2>
<form method="POST">
    <select name="exhibit_id" required>
        <option value="">-- Выберите экспонат --</option>
        <?php
        $exhibits = $conn->query("SELECT * FROM exhibits ORDER BY name");
        while ($e = $exhibits->fetch_assoc()) {
            echo "<option value='{$e['id']}'>{$e['name']} ({$e['author']})</option>";
        }
        ?>
    </select>
    <label>
        В наличии:
        <input type="checkbox" name="present" value="1" checked>
    </label>
    <button type="submit" name="inventory">Провести</button>
</form>

<!-- Список экспонатов -->
<h2>Экспонаты</h2>
<?php
$exhibits = $conn->query("SELECT * FROM exhibits ORDER BY name");
if ($exhibits->num_rows > 0) {
    echo "<table><tr><th>Название</th><th>Автор</th><th>Год</th><th>Категория</th><th>Стоимость</th><th>В наличии</th></tr>";
    while ($e = $exhibits->fetch_assoc()) {
        $stock = $e['in_stock'] ? "Да" : "Нет";
        echo "<tr>
                <td>{$e['name']}</td>
                <td>{$e['author']}</td>
                <td>{$e['year_created']}</td>
                <td>{$e['category']}</td>
                <td>{$e['cost']} руб.</td>
                <td>$stock</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "Экспонатов пока нет.";
}
?>

<!-- История инвентаризации -->
<h2>Инвентаризация</h2>
<?php
$inventory = $conn->query("SELECT i.*, e.name FROM inventory i JOIN exhibits e ON i.exhibit_id=e.id ORDER BY i.checked_date DESC");
if ($inventory->num_rows > 0) {
    echo "<table><tr><th>Экспонат</th><th>Дата проверки</th><th>В наличии</th></tr>";
    while ($i = $inventory->fetch_assoc()) {
        $present = $i['present'] ? "Да" : "Нет";
        echo "<tr>
                <td>{$i['name']}</td>
                <td>{$i['checked_date']}</td>
                <td>$present</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "Инвентаризация пока не проводилась.";
}
?>
</body>
</html>
