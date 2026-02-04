<?php
session_start();

// Проверяем права доступа - могут добавлять: администратор
if (!isset($_SESSION["user_role"])) {
    die("Доступ запрещен. Для выполнения этой операции необходимо войти в систему.");
}

// Проверяем, что пользователь имеет права на добавление
$allowed_roles = ['Администратор', 'admin'];
if (!in_array($_SESSION["user_role"], $allowed_roles)) {
    die("Доступ запрещен. Только администратор может добавлять факультеты.");
}

include("../db.php");

// Проверяем, что форма была отправлена методом POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Ошибка: Неверный метод запроса.");
}

// Проверяем наличие обязательных полей
if (!isset($_POST['faculty_name']) || empty(trim($_POST['faculty_name']))) {
    header("Location: ../../faculties.php?error=Название факультета обязательно для заполнения");
    exit();
}

// Получаем и очищаем данные формы
$faculty_name = mysqli_real_escape_string($connect, trim($_POST['faculty_name']));
$university_id = isset($_POST['university_id']) ? intval($_POST['university_id']) : 1; // по умолчанию 1

// Проверяем корректность university_id
if ($university_id <= 0) {
    $university_id = 1; // значение по умолчанию
}

// Проверяем, что название факультета не пустое
if (empty($faculty_name)) {
    header("Location: ../../faculties.php?error=Название факультета не может быть пустым");
    exit();
}

// SQL-запрос для добавления факультета
$query = "INSERT INTO faculties (faculty_name, university_id) VALUES ('$faculty_name', '$university_id')";

// Выполняем запрос
if (mysqli_query($connect, $query)) {
    // Успешное добавление, перенаправляем на страницу факультетов
    header("Location: ../../faculties.php?success=Факультет успешно добавлен");
    exit;
} else {
    // В случае ошибки выводим сообщение
    header("Location: ../../faculties.php?error=Ошибка при добавлении факультета: " . urlencode(mysqli_error($connect)));
    exit;
}
?>