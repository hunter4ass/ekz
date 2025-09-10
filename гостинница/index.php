<?php
require_once "db.php";
$message = "";

# === Добавление номера ===
if (isset($_POST['add_room'])) {
    $number = $_POST['room_number'];
    $capacity = $_POST['capacity'];
    $conn->query("INSERT INTO rooms (room_number, capacity) VALUES ($number,$capacity)");
    header("Location: index.php");
    exit;
}

# === Заселение гостя ===
if (isset($_POST['checkin'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $room_id = $_POST['room_id'];
    $now = date("Y-m-d H:i:s");

    $room = $conn->query("SELECT * FROM rooms WHERE id=$room_id")->fetch_assoc();

    if ($room['occupied'] < $room['capacity']) {
        $conn->query("INSERT INTO guests (name, phone, room_id, checkin) 
                      VALUES ('$name','$phone',$room_id,'$now')");
        $conn->query("UPDATE rooms SET occupied = occupied + 1 WHERE id=$room_id");
        $message = "Гость $name заселен в комнату №{$room['room_number']}";
    } else {
        $message = "Комната №{$room['room_number']} полностью занята.";
    }
}

# === Выселение ===
if (isset($_GET['checkout'])) {
    $id = $_GET['checkout'];
    $now = date("Y-m-d H:i:s");

    $guest = $conn->query("SELECT * FROM guests WHERE id=$id")->fetch_assoc();
    if ($guest) {
        $room_id = $guest['room_id'];
        $conn->query("UPDATE guests SET checkout='$now' WHERE id=$id");
        $conn->query("UPDATE rooms SET occupied = GREATEST(occupied-1,0) WHERE id=$room_id");
        $message = "Гость {$guest['name']} выселен.";
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Гостиница</title>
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
<h1>Гостиница</h1>

<?php if ($message) echo "<div class='msg'>$message</div>"; ?>

<!-- Добавление номера -->
<h2>Добавить номер</h2>
<form method="POST">
    <input type="number" name="room_number" placeholder="Номер комнаты" required>
    <input type="number" name="capacity" placeholder="Вместимость" required>
    <button type="submit" name="add_room">Добавить</button>
</form>

<!-- Заселение -->
<h2>Заселение гостя</h2>
<form method="POST">
    <input type="text" name="name" placeholder="ФИО" required>
    <input type="text" name="phone" placeholder="Телефон">
    <select name="room_id" required>
        <option value="">-- Выберите номер --</option>
        <?php
        $rooms = $conn->query("SELECT * FROM rooms ORDER BY room_number");
        while ($r = $rooms->fetch_assoc()) {
            $free = $r['capacity'] - $r['occupied'];
            echo "<option value='{$r['id']}'>№{$r['room_number']} (свободно $free мест)</option>";
        }
        ?>
    </select>
    <button type="submit" name="checkin">Заселить</button>
</form>

<!-- Список номеров -->
<h2>Номера</h2>
<?php
$rooms = $conn->query("SELECT * FROM rooms ORDER BY room_number");
if ($rooms->num_rows > 0) {
    echo "<table><tr><th>Номер</th><th>Вместимость</th><th>Занято</th><th>Свободно</th></tr>";
    while ($r = $rooms->fetch_assoc()) {
        $free = $r['capacity'] - $r['occupied'];
        echo "<tr>
                <td>{$r['room_number']}</td>
                <td>{$r['capacity']}</td>
                <td>{$r['occupied']}</td>
                <td>$free</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "Номеров пока нет.";
}
?>

<!-- Список гостей -->
<h2>Проживающие</h2>
<?php
$guests = $conn->query("SELECT g.*, r.room_number FROM guests g 
                        JOIN rooms r ON g.room_id=r.id 
                        WHERE g.checkout IS NULL ORDER BY g.checkin DESC");
if ($guests->num_rows > 0) {
    echo "<table><tr><th>ФИО</th><th>Телефон</th><th>Комната</th><th>Заселение</th><th>Действие</th></tr>";
    while ($g = $guests->fetch_assoc()) {
        echo "<tr>
                <td>{$g['name']}</td>
                <td>{$g['phone']}</td>
                <td>№{$g['room_number']}</td>
                <td>{$g['checkin']}</td>
                <td><a class='exit' href='?checkout={$g['id']}'>Выселить</a></td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "Проживающих сейчас нет.";
}
?>
</body>
</html>
