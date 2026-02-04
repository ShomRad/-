<?php
session_start();

// Проверяем права доступа - могут редактировать: администратор, менеджер, сотрудник
if (!isset($_SESSION["user_role"])) {
    die("Доступ запрещен. Для выполнения этой операции необходимо войти в систему.");
}

// Проверяем, что пользователь имеет права на редактирование
$allowed_roles = ['Администратор', 'Менеджер', 'Сотрудник', 'admin', 'manager', 'employee'];
if (!in_array($_SESSION["user_role"], $allowed_roles)) {
    die("Доступ запрещен. У вас недостаточно прав для редактирования записей.");
}

include("../db.php");

// Проверяем, что форма была отправлена методом POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Ошибка: Неверный метод запроса.");
}

// Проверяем наличие обязательных полей
$required_fields = ['exam_id', 'exam_name'];
foreach ($required_fields as $field) {
    if (!isset($_POST[$field]) || empty(trim($_POST[$field]))) {
        header("Location: ../../exams.php?error=Поле '$field' обязательно для заполнения");
        exit();
    }
}

// Получаем и очищаем данные
$id = intval($_POST['exam_id']);
$name = mysqli_real_escape_string($connect, trim($_POST['exam_name']));
$date = isset($_POST['exam_date']) ? mysqli_real_escape_string($connect, $_POST['exam_date']) : date('Y-m-d');
$desc = isset($_POST['description']) ? mysqli_real_escape_string($connect, trim($_POST['description'])) : '';

// Проверяем корректность ID
if ($id <= 0) {
    header("Location: ../../exams.php?error=Неверный ID экзамена");
    exit();
}

// Проверяем, что название не пустое
if (empty($name)) {
    header("Location: ../../exams.php?error=Название экзамена не может быть пустым");
    exit();
}

// Проверяем корректность даты
if (!empty($date) && !strtotime($date)) {
    $date = date('Y-m-d'); // устанавливаем текущую дату по умолчанию
}

// SQL-запрос для обновления экзамена
$query = "UPDATE exams SET
            exam_name = '$name',
            exam_date = '$date',
            description = '$desc'
          WHERE exam_id = '$id'";

// Выполняем запрос
if (mysqli_query($connect, $query)) {
    // Успешное обновление, перенаправляем на страницу экзаменов
    header("Location: ../../exams.php?success=Экзамен успешно обновлен");
    exit;
} else {
    // В случае ошибки выводим сообщение
    header("Location: ../../exams.php?error=Ошибка при обновлении данных экзамена: " . urlencode(mysqli_error($connect)));
    exit;
}
?>