<?php
include_once 'db.php';

// Получить список рейсов с количеством свободных мест
function getTripsWithFreeSeats() {
    $db = db();
    $sql = "SELECT t.id, r.route_name, d.name as driver, b.number_plate, bt.type_name, t.departure_datetime, t.ticket_price,
                   (bt.seats_count - SUM(CASE WHEN tk.is_sold THEN 1 ELSE 0 END)) as free_seats
            FROM trips t
            JOIN routes r ON t.route_id = r.id
            JOIN drivers d ON t.driver_id = d.id
            JOIN buses b ON t.bus_id = b.id
            JOIN bus_types bt ON b.bus_type_id = bt.id
            LEFT JOIN tickets tk ON t.id = tk.trip_id
            GROUP BY t.id";
    $result = $db->query($sql);
    $trips = [];
    while ($row = $result->fetch_assoc()) $trips[] = $row;
    $db->close();
    return $trips;
}

// Получить свободные места на рейс
function getFreeSeats($trip_id) {
    $db = db();
    $sql = "SELECT bt.seats_count
            FROM trips t
            JOIN buses b ON t.bus_id = b.id
            JOIN bus_types bt ON b.bus_type_id = bt.id
            WHERE t.id = ?";
    $stmt = $db->prepare($sql);
    $stmt->bind_param("i", $trip_id);
    $stmt->execute();
    $stmt->bind_result($seats_count);
    $stmt->fetch();
    $stmt->close();

    $sql = "SELECT seat_number FROM tickets WHERE trip_id = ? AND is_sold = 1";
    $stmt = $db->prepare($sql);
    $stmt->bind_param("i", $trip_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $sold = [];
    while ($row = $result->fetch_assoc()) $sold[] = $row['seat_number'];
    $stmt->close();
    $db->close();

    $free = [];
    for ($i = 1; $i <= $seats_count; $i++) {
        if (!in_array($i, $sold)) $free[] = $i;
    }
    return $free;
}

// Продать билет
function sellTicket($trip_id, $seat_number) {
    $db = db();
    // Проверка, свободно ли место
    $stmt = $db->prepare("SELECT is_sold FROM tickets WHERE trip_id=? AND seat_number=?");
    $stmt->bind_param("ii", $trip_id, $seat_number);
    $stmt->execute();
    $stmt->bind_result($is_sold);
    if ($stmt->fetch() && !$is_sold) {
        $stmt->close();
        $stmt = $db->prepare("UPDATE tickets SET is_sold=1 WHERE trip_id=? AND seat_number=?");
        $stmt->bind_param("ii", $trip_id, $seat_number);
        $stmt->execute();
        $db->close();
        return true;
    }
    $db->close();
    return false;
}

// Для выпадающих списков
function getAll($table) {
    $db = db();
    $res = $db->query("SELECT * FROM $table");
    $arr = [];
    while ($row = $res->fetch_assoc()) $arr[] = $row;
    $db->close();
    return $arr;
}

$trips = getTripsWithFreeSeats();
$bus_types = getAll('bus_types');
$buses = getAll('buses');
$routes = getAll('routes');
$drivers = getAll('drivers');

function addBusType($type_name, $seats_count) {
    $db = db();
    $stmt = $db->prepare("INSERT INTO bus_types (type_name, seats_count) VALUES (?, ?)");
    $stmt->bind_param("si", $type_name, $seats_count);
    $stmt->execute();
    $stmt->close();
    $db->close();
}

function addBus($bus_type_id, $number_plate) {
    $db = db();
    $stmt = $db->prepare("INSERT INTO buses (bus_type_id, number_plate) VALUES (?, ?)");
    $stmt->bind_param("is", $bus_type_id, $number_plate);
    $stmt->execute();
    $stmt->close();
    $db->close();
}

function addRoute($route_name) {
    $db = db();
    $stmt = $db->prepare("INSERT INTO routes (route_name) VALUES (?)");
    $stmt->bind_param("s", $route_name);
    $stmt->execute();
    $stmt->close();
    $db->close();
}

function addDriver($name) {
    $db = db();
    $stmt = $db->prepare("INSERT INTO drivers (name) VALUES (?)");
    $stmt->bind_param("s", $name);
    $stmt->execute();
    $stmt->close();
    $db->close();
}

function addTrip($route_id, $driver_id, $bus_id, $departure_datetime, $ticket_price) {
    $db = db();
    $stmt = $db->prepare("INSERT INTO trips (route_id, driver_id, bus_id, departure_datetime, ticket_price) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iiisd", $route_id, $driver_id, $bus_id, $departure_datetime, $ticket_price);
    $stmt->execute();
    $trip_id = $stmt->insert_id;
    $stmt->close();

    // Получаем количество мест в автобусе
    $sql = "SELECT bt.seats_count FROM buses b JOIN bus_types bt ON b.bus_type_id = bt.id WHERE b.id = ?";
    $stmt = $db->prepare($sql);
    $stmt->bind_param("i", $bus_id);
    $stmt->execute();
    $stmt->bind_result($seats_count);
    $stmt->fetch();
    $stmt->close();

    // Создаём билеты
    $stmt = $db->prepare("INSERT INTO tickets (trip_id, seat_number) VALUES (?, ?)");
    for ($i = 1; $i <= $seats_count; $i++) {
        $stmt->bind_param("ii", $trip_id, $i);
        $stmt->execute();
    }
    $stmt->close();
    $db->close();
}

function clearDatabase() {
    $db = db();
    $db->query('SET FOREIGN_KEY_CHECKS = 0');
    $db->query('TRUNCATE TABLE tickets');
    $db->query('TRUNCATE TABLE trips');
    $db->query('TRUNCATE TABLE buses');
    $db->query('TRUNCATE TABLE bus_types');
    $db->query('TRUNCATE TABLE routes');
    $db->query('TRUNCATE TABLE drivers');
    $db->query('SET FOREIGN_KEY_CHECKS = 1');
    $db->close();
}
?>