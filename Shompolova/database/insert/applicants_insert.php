<?php
session_start();

// Проверяем права доступа - могут добавлять: администратор, менеджер
if (!isset($_SESSION["user_role"]) || $_SESSION["user_role"] == "guest") {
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
if (!isset($_POST['full_name']) || !isset($_POST['birth_date'])) {
    die("Ошибка: Не все обязательные поля заполнены.");
}

// Получаем и очищаем данные формы
$full_name = mysqli_real_escape_string($connect, trim($_POST['full_name']));
$birth_date = mysqli_real_escape_string($connect, $_POST['birth_date']);
$email = isset($_POST['email']) ? mysqli_real_escape_string($connect, trim($_POST['email'])) : '';
$phone = isset($_POST['phone']) ? mysqli_real_escape_string($connect, trim($_POST['phone'])) : '';

// Проверяем обязательные поля на пустоту
if (empty($full_name) || empty($birth_date)) {
    die("Ошибка: ФИО и дата рождения обязательны для заполнения.");
}

// Обработка employee_id (может быть NULL)
$employee_id = "NULL";
if (isset($_POST['employee_id']) && !empty($_POST['employee_id']) && $_POST['employee_id'] !== "NULL") {
    $employee_id = intval($_POST['employee_id']);
    if ($employee_id <= 0) {
        $employee_id = "NULL";
    }
}

// SQL-запрос для добавления абитуриента
$query = "
INSERT INTO applicants (full_name, birth_date, email, phone, employee_id)
VALUES ('$full_name', '$birth_date', '$email', '$phone', $employee_id)
";

// Выполняем запрос
if (mysqli_query($connect, $query)) {
    // Успешное добавление, перенаправляем на страницу абитуриентов
    header("Location: ../../applicants.php?success=Абитуриент успешно добавлен");
    exit;
} else {
    // В случае ошибки выводим сообщение
    die("Ошибка при добавлении абитуриента: " . mysqli_error($connect));
}
?>