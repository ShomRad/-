<?php
session_start();

// Проверяем права доступа - могут добавлять: администратор, менеджер
if (!isset($_SESSION["user_role"])) {
    die("Доступ запрещен. Для выполнения этой операции необходимо войти в систему.");
}

// Проверяем, что пользователь имеет права на добавление
$allowed_roles = ['Администратор', 'Менеджер', 'admin', 'manager'];
if (!in_array($_SESSION["user_role"], $allowed_roles)) {
    die("Доступ запрещен. У вас недостаточно прав для добавления записей.");
}

include("../db.php");

// Проверяем, что форма была отправлена методом POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Ошибка: Неверный метод запроса.");
}

// Проверяем наличие обязательных полей
$required_fields = ['applicant_id', 'order_type', 'order_date'];
foreach ($required_fields as $field) {
    if (!isset($_POST[$field]) || empty($_POST[$field])) {
        header("Location: ../../orders.php?error=Поле '$field' обязательно для заполнения");
        exit();
    }
}

// Получаем и очищаем данные формы
$applicant_id = intval($_POST['applicant_id']);
$order_type = mysqli_real_escape_string($connect, trim($_POST['order_type']));
$order_date = mysqli_real_escape_string($connect, $_POST['order_date']);
$document_number = isset($_POST['document_number']) ? mysqli_real_escape_string($connect, trim($_POST['document_number'])) : '';
$description = isset($_POST['description']) ? mysqli_real_escape_string($connect, trim($_POST['description'])) : '';

// Проверяем корректность данных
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

// SQL-запрос для добавления приказа
$query = "INSERT INTO orders (applicant_id, order_type, order_date, document_number, description) 
          VALUES ('$applicant_id', '$order_type', '$order_date', '$document_number', '$description')";

// Выполняем запрос
if (mysqli_query($connect, $query)) {
    // Успешное добавление, перенаправляем на страницу приказов
    header("Location: ../../orders.php?success=Приказ успешно добавлен");
    exit;
} else {
    // В случае ошибки выводим сообщение
    header("Location: ../../orders.php?error=Ошибка при добавлении приказа: " . urlencode(mysqli_error($connect)));
    exit;
}
?>