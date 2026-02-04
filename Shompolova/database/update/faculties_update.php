<?php
session_start();

// Проверяем права доступа - могут редактировать: администратор
if (!isset($_SESSION["user_role"])) {
    die("Доступ запрещен. Для выполнения этой операции необходимо войти в систему.");
}

// Проверяем, что пользователь имеет права на редактирование
$allowed_roles = ['Администратор', 'admin'];
if (!in_array($_SESSION["user_role"], $allowed_roles)) {
    die("Доступ запрещен. Только администратор может редактировать факультеты.");
}

include("../db.php");

// Проверяем, что форма была отправлена методом POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Ошибка: Неверный метод запроса.");
}

// Проверяем наличие обязательных полей
if (!isset($_POST['faculty_id']) || empty($_POST['faculty_id'])) {
    die("Ошибка: ID факультета не указан.");
}

if (!isset($_POST['faculty_name']) || empty(trim($_POST['faculty_name']))) {
    header("Location: ../../faculties.php?error=Название факультета обязательно для заполнения");
    exit();
}

// Получаем и проверяем данные
$faculty_id = intval($_POST['faculty_id']);
$faculty_name = mysqli_real_escape_string($connect, trim($_POST['faculty_name']));

// Проверяем корректность ID
if ($faculty_id <= 0) {
    header("Location: ../../faculties.php?error=Неверный ID факультета");
    exit();
}

// Проверяем, что название не пустое
if (empty($faculty_name)) {
    header("Location: ../../faculties.php?error=Название факультета не может быть пустым");
    exit();
}

// SQL-запрос для обновления факультета
$query = "UPDATE faculties SET faculty_name = '$faculty_name' WHERE faculty_id = '$faculty_id'";

// Выполняем запрос
if (mysqli_query($connect, $query)) {
    // Успешное обновление, перенаправляем на страницу факультетов
    header("Location: ../../faculties.php?success=Факультет успешно обновлен");
    exit;
} else {
    // В случае ошибки выводим сообщение
    header("Location: ../../faculties.php?error=Ошибка при обновлении данных факультета: " . urlencode(mysqli_error($connect)));
    exit;
}
?>