<?php
require_once "db.php";

// === ДОБАВЛЕНИЕ КОНТАКТА ===
if (isset($_POST['add_contact'])) {
    $name = $_POST['name'];
    $type = $_POST['type'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $conn->query("INSERT INTO contacts (name, type, phone, address) VALUES ('$name','$type','$phone','$address')");
    header("Location: index.php");
    exit;
}

// === ДОБАВЛЕНИЕ СОБЫТИЯ ===
if (isset($_POST['add_event'])) {
    $title = $_POST['title'];
    $event_date = $_POST['event_date'];
    $event_time = $_POST['event_time'];
    $description = $_POST['description'];
    $conn->query("INSERT INTO events (title, event_date, event_time, description) VALUES ('$title','$event_date','$event_time','$description')");
    header("Location: index.php");
    exit;
}

// === УДАЛЕНИЕ ===
if (isset($_GET['delete_contact'])) {
    $id = $_GET['delete_contact'];
    $conn->query("DELETE FROM contacts WHERE id=$id");
    header("Location: index.php");
    exit;
}
if (isset($_GET['delete_event'])) {
    $id = $_GET['delete_event'];
    $conn->query("DELETE FROM events WHERE id=$id");
    header("Location: index.php");
    exit;
}

// === ОБНОВЛЕНИЕ ===
if (isset($_POST['update_contact'])) {
    $id = $_POST['id'];
    $conn->query("UPDATE contacts SET 
        name='{$_POST['name']}', type='{$_POST['type']}', phone='{$_POST['phone']}', address='{$_POST['address']}'
        WHERE id=$id");
    header("Location: index.php");
    exit;
}
if (isset($_POST['update_event'])) {
    $id = $_POST['id'];
    $conn->query("UPDATE events SET 
        title='{$_POST['title']}', event_date='{$_POST['event_date']}', event_time='{$_POST['event_time']}', description='{$_POST['description']}'
        WHERE id=$id");
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Органайзер</title>
    <style>
        body { font-family: Arial; margin: 30px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
        th { background: #eee; }
        form { margin: 10px 0; }
        .btn { padding: 5px 10px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; }
        .edit { background: #ffc107; color: black; }
        .delete { background: #dc3545; color: white; }
    </style>
</head>
<body>
<h1>📒 Органайзер</h1>

<!-- ===== Контакты ===== -->
<h2>Контакты</h2>
<form method="POST">
    <input type="text" name="name" placeholder="ФИО или организация" required>
    <select name="type">
        <option value="Физ.лицо">Физ.лицо</option>
        <option value="Организация">Организация</option>
    </select>
    <input type="text" name="phone" placeholder="Телефон">
    <input type="text" name="address" placeholder="Адрес">
    <button type="submit" name="add_contact">Добавить</button>
</form>

<?php
$contacts = $conn->query("SELECT * FROM contacts");
if ($contacts->num_rows > 0) {
    echo "<table><tr><th>Имя</th><th>Тип</th><th>Телефон</th><th>Адрес</th><th>Действия</th></tr>";
    while ($c = $contacts->fetch_assoc()) {
        echo "<tr>
                <td>{$c['name']}</td>
                <td>{$c['type']}</td>
                <td>{$c['phone']}</td>
                <td>{$c['address']}</td>
                <td>
                    <a href='?edit_contact={$c['id']}' class='btn edit'>Редактировать</a>
                    <a href='?delete_contact={$c['id']}' class='btn delete' onclick=\"return confirm('Удалить контакт?');\">Удалить</a>
                </td>
              </tr>";
    }
    echo "</table>";
}

// Форма редактирования контакта
if (isset($_GET['edit_contact'])) {
    $id = $_GET['edit_contact'];
    $c = $conn->query("SELECT * FROM contacts WHERE id=$id")->fetch_assoc();
    echo "<h3>Редактировать контакт</h3>
    <form method='POST'>
        <input type='hidden' name='id' value='{$c['id']}'>
        <input type='text' name='name' value='{$c['name']}' required>
        <select name='type'>
            <option value='Физ.лицо' ".($c['type']=='Физ.лицо'?'selected':'').">Физ.лицо</option>
            <option value='Организация' ".($c['type']=='Организация'?'selected':'').">Организация</option>
        </select>
        <input type='text' name='phone' value='{$c['phone']}'>
        <input type='text' name='address' value='{$c['address']}'>
        <button type='submit' name='update_contact'>Сохранить</button>
    </form>";
}
?>

<!-- ===== События ===== -->
<h2>События</h2>
<form method="POST">
    <input type="text" name="title" placeholder="Название" required>
    <input type="date" name="event_date" required>
    <input type="time" name="event_time">
    <input type="text" name="description" placeholder="Описание">
    <button type="submit" name="add_event">Добавить</button>
</form>

<?php
$events = $conn->query("SELECT * FROM events ORDER BY event_date, event_time");
if ($events->num_rows > 0) {
    echo "<table><tr><th>Название</th><th>Дата</th><th>Время</th><th>Описание</th><th>Действия</th></tr>";
    while ($e = $events->fetch_assoc()) {
        echo "<tr>
                <td>{$e['title']}</td>
                <td>{$e['event_date']}</td>
                <td>{$e['event_time']}</td>
                <td>{$e['description']}</td>
                <td>
                    <a href='?edit_event={$e['id']}' class='btn edit'>Редактировать</a>
                    <a href='?delete_event={$e['id']}' class='btn delete' onclick=\"return confirm('Удалить событие?');\">Удалить</a>
                </td>
              </tr>";
    }
    echo "</table>";
}

// Форма редактирования события
if (isset($_GET['edit_event'])) {
    $id = $_GET['edit_event'];
    $e = $conn->query("SELECT * FROM events WHERE id=$id")->fetch_assoc();
    echo "<h3>Редактировать событие</h3>
    <form method='POST'>
        <input type='hidden' name='id' value='{$e['id']}'>
        <input type='text' name='title' value='{$e['title']}' required>
        <input type='date' name='event_date' value='{$e['event_date']}' required>
        <input type='time' name='event_time' value='{$e['event_time']}'>
        <input type='text' name='description' value='{$e['description']}'>
        <button type='submit' name='update_event'>Сохранить</button>
    </form>";
}
?>
</body>
</html>
