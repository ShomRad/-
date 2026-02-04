<?php
session_start();

// Проверяем права доступа - могут добавлять: только администратор
if (!isset($_SESSION["user_role"])) {
    die("Доступ запрещен. Для выполнения этой операции необходимо войти в систему.");
}

// Проверяем, что пользователь имеет права на добавление
$allowed_roles = ['Администратор', 'admin'];
if (!in_array($_SESSION["user_role"], $allowed_roles)) {
    die("Доступ запрещен. Только администратор может добавлять университеты.");
}

include("../db.php");

// Проверяем, что форма была отправлена методом POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Ошибка: Неверный метод запроса.");
}

// Проверяем наличие обязательного поля
if (!isset($_POST['name']) || empty(trim($_POST['name']))) {
    header("Location: ../../University.php?error=Название университета обязательно для заполнения");
    exit();
}

// Получаем данные из формы и экранируем
$name = mysqli_real_escape_string($connect, trim($_POST['name']));
$address = isset($_POST['address']) ? mysqli_real_escape_string($connect, trim($_POST['address'])) : '';
$phone = isset($_POST['phone']) ? mysqli_real_escape_string($connect, trim($_POST['phone'])) : '';

// Проверяем, что название университета не пустое
if (empty($name)) {
    header("Location: ../../University.php?error=Название университета не может быть пустым");
    exit();
}

// SQL-запрос для добавления университета
$query = "INSERT INTO university (name, address, phone) VALUES ('$name', '$address', '$phone')";

// Выполняем запрос
if (mysqli_query($connect, $query)) {
    // Успешное добавление, перенаправляем на страницу университета
    header("Location: ../../University.php?success=Университет успешно добавлен");
    exit;
} else {
    // В случае ошибки выводим сообщение
    header("Location: ../../University.php?error=Ошибка при добавлении университета: " . urlencode(mysqli_error($connect)));
    exit;
}
?>