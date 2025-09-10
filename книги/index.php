<?php
require_once "db.php";

$message = "";

# === Добавить книгу ===
if (isset($_POST['add_book'])) {
    $author = $_POST['author'];
    $title = $_POST['title'];
    $publisher = $_POST['publisher'];
    $year = $_POST['publish_year'];
    $price = $_POST['price'];

    $conn->query("INSERT INTO books (author, title, publisher, publish_year, price) 
                  VALUES ('$author','$title','$publisher',$year,$price)");
    header("Location: index.php");
    exit;
}

# === Заявка покупателя ===
if (isset($_POST['add_request'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $author = $_POST['desired_author'];
    $title = $_POST['desired_title'];

    # Ищем книгу
    $book = $conn->query("SELECT * FROM books 
                          WHERE author='$author' AND title='$title'
                          LIMIT 1");

    if ($book->num_rows > 0) {
        $b = $book->fetch_assoc();
        $message = " Книга найдена: «{$b['title']}» ({$b['author']}, {$b['publish_year']} г.) за {$b['price']} руб.";
    } else {
        $conn->query("INSERT INTO requests (name, phone, desired_author, desired_title) 
                      VALUES ('$name','$phone','$author','$title')");
        $message = " Такой книги нет в наличии. Заявка сохранена, клиент будет оповещён.";
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Книжный магазин</title>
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
<h1> Книжный магазин</h1>

<!-- Сообщение -->
<?php if ($message) echo "<div class='msg'>$message</div>"; ?>

<!-- Добавление книги -->
<h2>Добавить книгу</h2>
<form method="POST">
    <input type="text" name="author" placeholder="Автор" required>
    <input type="text" name="title" placeholder="Название" required>
    <input type="text" name="publisher" placeholder="Издательство" required>
    <input type="number" name="publish_year" placeholder="Год издания" required>
    <input type="number" step="0.01" name="price" placeholder="Цена" required>
    <button type="submit" name="add_book">Добавить</button>
</form>

<!-- Заявка покупателя -->
<h2>Заявка покупателя</h2>
<form method="POST">
    <input type="text" name="name" placeholder="Имя" required>
    <input type="text" name="phone" placeholder="Телефон" required>
    <input type="text" name="desired_author" placeholder="Автор" required>
    <input type="text" name="desired_title" placeholder="Название" required>
    <button type="submit" name="add_request">Оформить заявку</button>
</form>

<!-- Список книг -->
<h2>Книги в наличии</h2>
<?php
$books = $conn->query("SELECT * FROM books ORDER BY publish_year DESC");
if ($books->num_rows > 0) {
    echo "<table><tr><th>Автор</th><th>Название</th><th>Издательство</th><th>Год</th><th>Цена</th></tr>";
    while ($b = $books->fetch_assoc()) {
        echo "<tr>
                <td>{$b['author']}</td>
                <td>{$b['title']}</td>
                <td>{$b['publisher']}</td>
                <td>{$b['publish_year']}</td>
                <td>{$b['price']} руб.</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "Книг пока нет.";
}
?>

<!-- Список заявок -->
<h2>Заявки покупателей</h2>
<?php
$requests = $conn->query("SELECT * FROM requests ORDER BY id DESC");
if ($requests->num_rows > 0) {
    echo "<table><tr><th>Имя</th><th>Телефон</th><th>Автор</th><th>Название</th><th>Оповещен</th></tr>";
    while ($r = $requests->fetch_assoc()) {
        $notified = $r['notified'] ? "Да" : "Нет";
        echo "<tr>
                <td>{$r['name']}</td>
                <td>{$r['phone']}</td>
                <td>{$r['desired_author']}</td>
                <td>{$r['desired_title']}</td>
                <td>$notified</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "Заявок пока нет.";
}
?>
</body>
</html>
