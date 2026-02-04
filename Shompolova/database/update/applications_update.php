<?php
session_start();

// Проверяем права доступа - могут редактировать: администратор, менеджер
if (!isset($_SESSION["user_role"])) {
    die("Доступ запрещен. Для выполнения этой операции необходимо войти в систему.");
}

// Проверяем, что пользователь имеет права на редактирование
$allowed_roles = ['Администратор', 'Менеджер', 'admin', 'manager'];
if (!in_array($_SESSION["user_role"], $allowed_roles)) {
    die("Доступ запрещен. У вас недостаточно прав для редактирования заявок.");
}

include("../db.php");

// Проверяем, что форма была отправлена методом POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Ошибка: Неверный метод запроса.");
}

// Проверяем наличие обязательных полей
$required_fields = ['application_id', 'apply_date', 'status'];
foreach ($required_fields as $field) {
    if (!isset($_POST[$field]) || empty($_POST[$field])) {
        die("Ошибка: Поле '$field' обязательно для заполнения.");
    }
}

// Получаем и проверяем данные
$application_id = intval($_POST['application_id']);
$apply_date = mysqli_real_escape_string($connect, $_POST['apply_date']);
$status = mysqli_real_escape_string($connect, trim($_POST['status']));

// Проверяем корректность ID
if ($application_id <= 0) {
    die("Ошибка: Неверный ID заявки.");
}

// Проверяем корректность даты
if (!strtotime($apply_date)) {
    die("Ошибка: Неверный формат даты подачи.");
}

// Проверяем, что статус не пустой
if (empty($status)) {
    die("Ошибка: Статус не может быть пустым.");
}

// Проверяем корректность статуса
$allowed_statuses = ['submitted', 'under_review', 'accepted', 'rejected'];
if (!in_array($status, $allowed_statuses)) {
    die("Ошибка: Неверный статус заявки.");
}

// SQL-запрос для обновления заявки
$query = "UPDATE applications SET
            apply_date = '$apply_date',
            status = '$status'
          WHERE application_id = $application_id";

// Выполняем запрос
if (mysqli_query($connect, $query)) {
    // Успешное обновление, перенаправляем на страницу заявок
    header("Location: ../../applications.php?success=Заявка успешно обновлена");
    exit;
} else {
    // В случае ошибки выводим сообщение
    die("Ошибка при обновлении заявки: " . mysqli_error($connect));
}
?>