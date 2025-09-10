<?php include "db.php"; ?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Лаборатория</title>
    <style>
        body { font-family: Arial; margin: 30px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
        th { background: #eee; }
        .form-block { margin-bottom: 20px; }
        a.btn, button { padding: 5px 10px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; }
        a.edit { background: #ffc107; color: black; }
        a.delete { background: #dc3545; color: white; }
    </style>
</head>
<body>
<h2>Сотрудники лаборатории</h2>

<div class="form-block">
    <form action="insert.php" method="POST">
        <input type="text" name="fio" placeholder="ФИО" required>
        <select name="gender" required>
            <option value="М">М</option>
            <option value="Ж">Ж</option>
        </select>
        <input type="number" name="age" placeholder="Возраст" required>
        <select name="marital_status" required>
            <option value="Холост">Холост</option>
            <option value="Женат">Женат</option>
            <option value="Замужем">Замужем</option>
            <option value="Разведен">Разведен</option>
            <option value="Вдова/Вдовец">Вдова/Вдовец</option>
        </select>
        <input type="number" name="children" placeholder="Дети" value="0" min="0">
        <input type="text" name="position" placeholder="Должность" required>
        <input type="text" name="degree" placeholder="Учёная степень" required>
        <button type="submit">Добавить</button>
    </form>
</div>

<?php
$result = $conn->query("SELECT * FROM employees");
if ($result->num_rows > 0) {
    echo "<table><tr>
            <th>ФИО</th><th>Пол</th><th>Возраст</th>
            <th>Семейное положение</th><th>Дети</th>
            <th>Должность</th><th>Степень</th><th>Действия</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['fio']}</td>
                <td>{$row['gender']}</td>
                <td>{$row['age']}</td>
                <td>{$row['marital_status']}</td>
                <td>{$row['children']}</td>
                <td>{$row['position']}</td>
                <td>{$row['degree']}</td>
                <td>
                    <a class='btn edit' href='edit.php?id={$row['id']}'>Редактировать</a>
                    <a class='btn delete' href='delete.php?id={$row['id']}' onclick=\"return confirm('Удалить сотрудника?');\">Удалить</a>
                </td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "Нет сотрудников.";
}
?>
</body>
</html>
