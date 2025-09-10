<?php
require_once "db.php";
$message = "";

# === Добавление клиента ===
if (isset($_POST['add_client'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];

    $conn->query("INSERT INTO clients (name, phone, email) VALUES ('$name','$phone','$email')");
    header("Location: index.php");
    exit;
}

# === Добавление услуги ===
if (isset($_POST['add_service'])) {
    $client_id = $_POST['client_id'];
    $service_name = $_POST['service_name'];
    $cost = $_POST['cost'];
    $date = $_POST['service_date'];

    $conn->query("INSERT INTO services (client_id, service_name, cost, service_date) 
                  VALUES ($client_id,'$service_name',$cost,'$date')");
    header("Location: index.php");
    exit;
}

# === Оплата услуги ===
if (isset($_GET['pay'])) {
    $id = $_GET['pay'];
    $conn->query("UPDATE services SET paid=1 WHERE id=$id");
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Детективное агентство</title>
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
<h1>Детективное агентство</h1>

<!-- Добавление клиента -->
<h2>Новый клиент</h2>
<form method="POST">
    <input type="text" name="name" placeholder="ФИО" required>
    <input type="text" name="phone" placeholder="Телефон">
    <input type="email" name="email" placeholder="Email">
    <button type="submit" name="add_client">Добавить клиента</button>
</form>

<!-- Добавление услуги -->
<h2>Добавить услугу</h2>
<form method="POST">
    <select name="client_id" required>
        <option value="">-- Выберите клиента --</option>
        <?php
        $clients = $conn->query("SELECT * FROM clients");
        while ($c = $clients->fetch_assoc()) {
            echo "<option value='{$c['id']}'>{$c['name']} ({$c['phone']})</option>";
        }
        ?>
    </select>
    <input type="text" name="service_name" placeholder="Название услуги" required>
    <input type="number" step="0.01" name="cost" placeholder="Стоимость" required>
    <input type="date" name="service_date" required>
    <button type="submit" name="add_service">Добавить услугу</button>
</form>

<!-- Список клиентов и услуг -->
<h2>Клиенты и оказанные услуги</h2>
<?php
$clients = $conn->query("SELECT * FROM clients");
if ($clients->num_rows > 0) {
    while ($c = $clients->fetch_assoc()) {
        echo "<h3>{$c['name']} ({$c['phone']})</h3>";
        $services = $conn->query("SELECT * FROM services WHERE client_id={$c['id']}");
        if ($services->num_rows > 0) {
            echo "<table><tr><th>Услуга</th><th>Стоимость</th><th>Дата</th><th>Статус</th><th>Действие</th></tr>";
            $total = 0;
            while ($s = $services->fetch_assoc()) {
                $status = $s['paid'] ? "Оплачено" : "Не оплачено";
                $btn = $s['paid'] ? "" : "<a class='btn pay' href='?pay={$s['id']}'>Оплатить</a>";
                echo "<tr>
                        <td>{$s['service_name']}</td>
                        <td>{$s['cost']} руб.</td>
                        <td>{$s['service_date']}</td>
                        <td>$status</td>
                        <td>$btn</td>
                      </tr>";
                if (!$s['paid']) $total += $s['cost'];
            }
            echo "<tr><td colspan='5'><strong>Общая задолженность: $total руб.</strong></td></tr>";
            echo "</table>";
        } else {
            echo "Услуг пока нет.<br>";
        }
    }
} else {
    echo "Клиентов пока нет.";
}
?>
</body>
</html>
