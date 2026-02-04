<?php
session_start();

// Проверяем права доступа - могут добавлять: администратор, менеджер, сотрудник
if (!isset($_SESSION["user_role"])) {
    die("Доступ запрещен. Для выполнения этой операции необходимо войти в систему.");
}

// Проверяем, что пользователь имеет права на добавление
$allowed_roles = ['Администратор', 'Менеджер', 'Сотрудник', 'admin', 'manager', 'employee'];
if (!in_array($_SESSION["user_role"], $allowed_roles)) {
    die("Доступ запрещен. У вас недостаточно прав для добавления записей.");
}

include("../db.php");

// Проверяем, что форма была отправлена методом POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Ошибка: Неверный метод запроса.");
}

// Проверяем наличие обязательных полей
if (!isset($_POST['exam_name']) || empty(trim($_POST['exam_name']))) {
    header("Location: ../../exams.php?error=Название экзамена обязательно для заполнения");
    exit();
}

// Получаем и очищаем данные
$name = mysqli_real_escape_string($connect, trim($_POST['exam_name']));
$date = isset($_POST['exam_date']) ? mysqli_real_escape_string($connect, $_POST['exam_date']) : date('Y-m-d');
$desc = isset($_POST['description']) ? mysqli_real_escape_string($connect, trim($_POST['description'])) : '';

// Проверяем корректность даты
if (!empty($date) && !strtotime($date)) {
    $date = date('Y-m-d'); // устанавливаем текущую дату по умолчанию
}

// SQL-запрос для добавления экзамена
$query = "INSERT INTO exams (exam_name, exam_date, description)
          VALUES ('$name', '$date', '$desc')";

// Выполняем запрос
if (mysqli_query($connect, $query)) {
    // Успешное добавление, перенаправляем на страницу экзаменов
    header("Location: ../../exams.php?success=Экзамен успешно добавлен");
    exit;
} else {
    // В случае ошибки выводим сообщение
    header("Location: ../../exams.php?error=Ошибка при добавлении экзамена: " . urlencode(mysqli_error($connect)));
    exit;
}
?>