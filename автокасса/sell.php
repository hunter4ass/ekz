<?php
include 'functions.php';

$trip_id = intval($_GET['trip_id'] ?? 0);
if (!$trip_id) die("Некорректный рейс");

$free_seats = getFreeSeats($trip_id);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $seat = intval($_POST['seat']);
    if (sellTicket($trip_id, $seat)) {
        echo "Билет на место $seat успешно продан!<br><a href='index.php'>Назад</a>";
        exit;
    } else {
        echo "Ошибка продажи билета.<br><a href='sell.php?trip_id=$trip_id'>Назад</a>";
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Продажа билета</title>
</head>
<body>
    <h1>Продажа билета на рейс <?= $trip_id ?></h1>
    <?php if (count($free_seats) == 0): ?>
        <p>Нет свободных мест.</p>
        <a href="index.php">Назад</a>
    <?php else: ?>
        <form method="post">
            <label>Выберите место:
                <select name="seat">
                    <?php foreach ($free_seats as $seat): ?>
                        <option value="<?= $seat ?>"><?= $seat ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <button type="submit">Продать</button>
        </form>
        <a href="index.php">Назад</a>
    <?php endif; ?>
</body>
</html>