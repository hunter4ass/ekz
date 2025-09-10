<?php
include 'functions.php';

// Обработка форм
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_bus_type'])) {
        addBusType($_POST['type_name'], intval($_POST['seats_count']));
    }
    if (isset($_POST['add_bus'])) {
        addBus(intval($_POST['bus_type_id']), $_POST['number_plate']);
    }
    if (isset($_POST['add_route'])) {
        addRoute($_POST['route_name']);
    }
    if (isset($_POST['add_driver'])) {
        addDriver($_POST['driver_name']);
    }
    if (isset($_POST['add_trip'])) {
        addTrip(
            intval($_POST['route_id']),
            intval($_POST['driver_id']),
            intval($_POST['bus_id']),
            $_POST['departure_datetime'],
            floatval($_POST['ticket_price'])
        );
    }
    if (isset($_POST['clear_db'])) {
        clearDatabase();
    }
    // POST-Redirect-GET
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

$trips = getTripsWithFreeSeats();
$bus_types = getAll('bus_types');
$buses = getAll('buses');
$routes = getAll('routes');
$drivers = getAll('drivers');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Автокасса</title>
    <meta charset="utf-8">
</head>

<body>
<form method="post" style="margin-bottom:20px;">
    <button type="submit" name="clear_db" onclick="return confirm('Вы уверены, что хотите очистить всю базу данных?')">Очистить всю базу данных</button>
</form>

<h2>Добавить тип автобуса</h2>
<form method="post">
    <input type="text" name="type_name" placeholder="Тип (например, Малый)" required>
    <input type="number" name="seats_count" placeholder="Кол-во мест" required>
    <button type="submit" name="add_bus_type">Добавить</button>
</form>

<h2>Добавить автобус</h2>
<form method="post">
    <select name="bus_type_id" required>
        <option value="">Тип автобуса</option>
        <?php foreach ($bus_types as $bt): ?>
            <option value="<?= $bt['id'] ?>"><?= $bt['type_name'] ?> (мест: <?= $bt['seats_count'] ?>)</option>
        <?php endforeach; ?>
    </select>
    <input type="text" name="number_plate" placeholder="Гос. номер" required>
    <button type="submit" name="add_bus">Добавить</button>
</form>

<h2>Добавить маршрут</h2>
<form method="post">
    <input type="text" name="route_name" placeholder="Маршрут" required>
    <button type="submit" name="add_route">Добавить</button>
</form>

<h2>Добавить водителя</h2>
<form method="post">
    <input type="text" name="driver_name" placeholder="ФИО" required>
    <button type="submit" name="add_driver">Добавить</button>
</form>

<h2>Добавить рейс</h2>
<form method="post">
    <select name="route_id" required>
        <option value="">Маршрут</option>
        <?php foreach ($routes as $r): ?>
            <option value="<?= $r['id'] ?>"><?= $r['route_name'] ?></option>
        <?php endforeach; ?>
    </select>
    <select name="driver_id" required>
        <option value="">Водитель</option>
        <?php foreach ($drivers as $d): ?>
            <option value="<?= $d['id'] ?>"><?= $d['name'] ?></option>
        <?php endforeach; ?>
    </select>
    <select name="bus_id" required>
        <option value="">Автобус</option>
        <?php foreach ($buses as $b): ?>
            <option value="<?= $b['id'] ?>"><?= $b['number_plate'] ?></option>
        <?php endforeach; ?>
    </select>
    <input type="datetime-local" name="departure_datetime" required>
    <input type="number" name="ticket_price" placeholder="Цена" step="0.01" required>
    <button type="submit" name="add_trip">Добавить</button>
</form>
<hr>
    <h1>Список рейсов</h1>
    <table border="1">
        <tr>
            <th>Рейс</th><th>Маршрут</th><th>Водитель</th><th>Автобус</th><th>Тип</th>
            <th>Дата/время</th><th>Цена</th><th>Свободно мест</th><th>Действие</th>
        </tr>
        <?php foreach ($trips as $trip): ?>
        <tr>
            <td><?= $trip['id'] ?></td>
            <td><?= $trip['route_name'] ?></td>
            <td><?= $trip['driver'] ?></td>
            <td><?= $trip['number_plate'] ?></td>
            <td><?= $trip['type_name'] ?></td>
            <td><?= $trip['departure_datetime'] ?></td>
            <td><?= $trip['ticket_price'] ?></td>
            <td><?= $trip['free_seats'] ?></td>
            <td>
                <?php if ($trip['free_seats'] > 0): ?>
                    <form action="sell.php" method="get">
                        <input type="hidden" name="trip_id" value="<?= $trip['id'] ?>">
                        <button type="submit">Продать билет</button>
                    </form>
                <?php else: ?>
                    Нет мест
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>