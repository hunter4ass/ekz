<?php
include "db.php";

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM employees WHERE id=$id");
$emp = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Редактирование сотрудника</title>
    <style>
        body { font-family: Arial; margin: 30px; }
        input, select { margin: 5px; padding: 5px; }
        button { padding: 5px 10px; }
    </style>
</head>
<body>
<h2>Редактировать сотрудника</h2>

<form action="update.php" method="POST">
    <input type="hidden" name="id" value="<?= $emp['id'] ?>">
    <input type="text" name="fio" value="<?= $emp['fio'] ?>" required>
    <select name="gender">
        <option value="М" <?= $emp['gender']=="М"?"selected":"" ?>>М</option>
        <option value="Ж" <?= $emp['gender']=="Ж"?"selected":"" ?>>Ж</option>
    </select>
    <input type="number" name="age" value="<?= $emp['age'] ?>" required>
    <select name="marital_status">
        <option value="Холост" <?= $emp['marital_status']=="Холост"?"selected":"" ?>>Холост</option>
        <option value="Женат" <?= $emp['marital_status']=="Женат"?"selected":"" ?>>Женат</option>
        <option value="Замужем" <?= $emp['marital_status']=="Замужем"?"selected":"" ?>>Замужем</option>
        <option value="Разведен" <?= $emp['marital_status']=="Разведен"?"selected":"" ?>>Разведен</option>
        <option value="Вдова/Вдовец" <?= $emp['marital_status']=="Вдова/Вдовец"?"selected":"" ?>>Вдова/Вдовец</option>
    </select>
    <input type="number" name="children" value="<?= $emp['children'] ?>" min="0">
    <input type="text" name="position" value="<?= $emp['position'] ?>" required>
    <input type="text" name="degree" value="<?= $emp['degree'] ?>" required>
    <button type="submit">Сохранить</button>
</form>
<a href="index.php">Назад</a>
</body>
</html>
