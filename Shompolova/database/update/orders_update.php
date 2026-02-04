<?php
session_start();

// Проверяем права доступа - могут редактировать: администратор, менеджер
if (!isset($_SESSION["user_role"])) {
    die("Доступ запрещен. Для выполнения этой операции необходимо войти в систему.");
}

// Проверяем, что пользователь имеет права на редактирование
$allowed_roles = ['Администратор', 'Менеджер', 'admin', 'manager'];
if (!in_array($_SESSION["user_role"], $allowed_roles)) {
    die("Доступ запрещен. У вас недостаточно прав для редактирования записей.");
}

include("../db.php");

// Проверяем, что форма была отправлена методом POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Ошибка: Неверный метод запроса.");
}

// Проверяем наличие обязательных полей
$required_fields = ['order_id', 'applicant_id', 'order_type', 'order_date'];
foreach ($required_fields as $field) {
    if (!isset($_POST[$field]) || empty($_POST[$field])) {
        header("Location: ../../orders.php?error=Поле '$field' обязательно для заполнения");
        exit();
    }
}

// Получаем и очищаем данные из формы
$order_id = intval($_POST['order_id']);
$applicant_id = intval($_POST['applicant_id']);
$order_type = mysqli_real_escape_string($connect, trim($_POST['order_type']));
$order_date = mysqli_real_escape_string($connect, $_POST['order_date']);
$document_number = isset($_POST['document_number']) ? mysqli_real_escape_string($connect, trim($_POST['document_number'])) : '';
$description = isset($_POST['description']) ? mysqli_real_escape_string($connect, trim($_POST['description'])) : '';

// Проверяем корректность ID
if ($order_id <= 0) {
    header("Location: ../../orders.php?error=Неверный ID приказа");
    exit();
}

if ($applicant_id <= 0) {
    header("Location: ../../orders.php?error=Неверный ID абитуриента");
    exit();
}

// Проверяем тип приказа
$allowed_types = ['enrollment', 'expulsion'];
if (!in_array($order_type, $allowed_types)) {
    header("Location: ../../orders.php?error=Неверный тип приказа. Допустимые значения: 'enrollment', 'expulsion'");
    exit();
}

// Проверяем корректность даты
if (!strtotime($order_date)) {
    header("Location: ../../orders.php?error=Неверный формат даты");
    exit();
}

// SQL-запрос для обновления приказа
$query = "UPDATE orders 
          SET applicant_id = '$applicant_id', 
              order_type = '$order_type', 
              order_date = '$order_date', 
              document_number = '$document_number', 
              description = '$description'
          WHERE order_id = '$order_id'";

// Выполняем запрос
if (mysqli_query($connect, $query)) {
    // Успешное обновление, перенаправляем на страницу приказов
    header("Location: ../../orders.php?success=Приказ успешно обновлен");
    exit;
} else {
    // В случае ошибки выводим сообщение
    header("Location: ../../orders.php?error=Ошибка при обновлении приказа: " . urlencode(mysqli_error($connect)));
    exit;
}
?>