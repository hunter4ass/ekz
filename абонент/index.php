<?php
require_once "db.php";

# === Добавление абонента ===
if (isset($_POST['add_subscriber'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $conn->query("INSERT INTO subscribers (name, phone) VALUES ('$name','$phone')");
    header("Location: index.php");
    exit;
}

# === Добавление звонка ===
if (isset($_POST['add_call'])) {
    $sid = $_POST['subscriber_id'];
    $duration = $_POST['duration'];
    $date = date("Y-m-d H:i:s");

    # допустим, 1 минута = 2 руб.
    $cost = $duration * 2;

    $conn->query("INSERT INTO calls (subscriber_id, call_date, duration, cost)
                  VALUES ($sid,'$date',$duration,$cost)");

    # увеличиваем долг
    $conn->query("UPDATE subscribers SET balance = balance + $cost WHERE id=$sid");

    header("Location: index.php");
    exit;
}

# === Начислить абонентскую плату ===
if (isset($_GET['charge'])) {
    $sid = $_GET['charge'];
    $fee = $conn->query("SELECT monthly_fee FROM subscribers WHERE id=$sid")->fetch_assoc()['monthly_fee'];
    $conn->query("UPDATE subscribers SET balance = balance + $fee WHERE id=$sid");
    header("Location: index.php");
    exit;
}

# === Оплата ===
if (isset($_POST['pay'])) {
    $sid = $_POST['subscriber_id'];
    $amount = $_POST['amount'];
    $conn->query("UPDATE subscribers SET balance = balance - $amount WHERE id=$sid");
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Картотека абонентов АТС</title>
    <style>
        body { font-family: Arial; margin: 30px; }
        h2 { margin-top: 40px; }
        table { border-collapse: collapse; width: 100%; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
        th { background: #eee; }
        .btn { padding: 4px 8px; border-radius: 3px; text-decoration: none; }
        .charge { background: #007bff; color: white; }
    </style>
</head>
<body>
<h1>Картотека абонентов АТС</h1>

<!-- Добавить абонента -->
<h2>Новый абонент</h2>
<form method="POST">
    <input type="text" name="name" placeholder="ФИО" required>
    <input type="text" name="phone" placeholder="Телефон" required>
    <button type="submit" name="add_subscriber">Добавить</button>
</form>

<!-- Добавить звонок -->
<h2>Звонок</h2>
<form method="POST">
    <select name="subscriber_id" required>
        <option value="">-- Выберите абонента --</option>
        <?php
        $subs = $conn->query("SELECT * FROM subscribers");
        while ($s = $subs->fetch_assoc()) {
            echo "<option value='{$s['id']}'>{$s['phone']} ({$s['name']})</option>";
        }
        ?>
    </select>
    <input type="number" name="duration" placeholder="Длительность (мин)" required>
    <button type="submit" name="add_call">Добавить</button>
</form>

<!-- Оплата -->
<h2>Оплата</h2>
<form method="POST">
    <select name="subscriber_id" required>
        <option value="">-- Выберите абонента --</option>
        <?php
        $subs = $conn->query("SELECT * FROM subscribers");
        while ($s = $subs->fetch_assoc()) {
            echo "<option value='{$s['id']}'>{$s['phone']} ({$s['name']})</option>";
        }
        ?>
    </select>
    <input type="number" step="0.01" name="amount" placeholder="Сумма оплаты" required>
    <button type="submit" name="pay">Оплатить</button>
</form>

<!-- Список абонентов -->
<h2>Абоненты</h2>
<?php
$subs = $conn->query("SELECT * FROM subscribers ORDER BY id DESC");
if ($subs->num_rows > 0) {
    echo "<table><tr><th>ФИО</th><th>Телефон</th><th>Абон. плата</th><th>Задолженность</th><th>Действие</th></tr>";
    while ($s = $subs->fetch_assoc()) {
        echo "<tr>
                <td>{$s['name']}</td>
                <td>{$s['phone']}</td>
                <td>{$s['monthly_fee']} руб.</td>
                <td>{$s['balance']} руб.</td>
                <td><a class='btn charge' href='?charge={$s['id']}'>Начислить абонплату</a></td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "Абонентов пока нет.";
}
?>

<!-- Список звонков -->
<h2>История звонков</h2>
<?php
$calls = $conn->query("SELECT c.*, s.phone FROM calls c JOIN subscribers s ON c.subscriber_id=s.id ORDER BY c.call_date DESC");
if ($calls->num_rows > 0) {
    echo "<table><tr><th>Телефон</th><th>Дата</th><th>Длительность</th><th>Стоимость</th></tr>";
    while ($c = $calls->fetch_assoc()) {
        echo "<tr>
                <td>{$c['phone']}</td>
                <td>{$c['call_date']}</td>
                <td>{$c['duration']} мин</td>
                <td>{$c['cost']} руб.</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "Звонков пока нет.";
}
?>
</body>
</html>
