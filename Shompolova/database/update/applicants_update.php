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
if (!isset($_POST['applicant_id']) || empty($_POST['applicant_id'])) {
    die("Ошибка: ID абитуриента не указан.");
}

// Получаем и проверяем ID абитуриента
$applicant_id = intval($_POST['applicant_id']);
if ($applicant_id <= 0) {
    die("Ошибка: Неверный ID абитуриента.");
}

// Получаем и очищаем данные из формы
$full_name = isset($_POST['full_name']) ? mysqli_real_escape_string($connect, trim($_POST['full_name'])) : '';
$birth_date = isset($_POST['birth_date']) ? mysqli_real_escape_string($connect, $_POST['birth_date']) : '';
$email = isset($_POST['email']) ? mysqli_real_escape_string($connect, trim($_POST['email'])) : '';
$phone = isset($_POST['phone']) ? mysqli_real_escape_string($connect, trim($_POST['phone'])) : '';

// Проверяем обязательные поля
if (empty($full_name) || empty($birth_date)) {
    header("Location: ../../applicants.php?error=ФИО и дата рождения обязательны для заполнения");
    exit;
}

// Проверяем корректность даты рождения
if (!strtotime($birth_date)) {
    header("Location: ../../applicants.php?error=Неверный формат даты рождения");
    exit;
}

// Обработка employee_id (может быть NULL)
$employee_id = "NULL";
if (isset($_POST['employee_id']) && !empty($_POST['employee_id']) && $_POST['employee_id'] !== "NULL") {
    $employee_id = intval($_POST['employee_id']);
    if ($employee_id <= 0) {
        $employee_id = "NULL";
    }
}

// SQL-запрос для обновления данных абитуриента
$query = "UPDATE applicants 
          SET full_name = '$full_name', 
              birth_date = '$birth_date', 
              email = '$email', 
              phone = '$phone',
              employee_id = $employee_id
          WHERE applicant_id = '$applicant_id'";

// Выполняем запрос
if (mysqli_query($connect, $query)) {
    // Успешное обновление, перенаправляем на страницу абитуриентов
    header("Location: ../../applicants.php?success=Абитуриент успешно обновлен");
    exit;
} else {
    // В случае ошибки выводим сообщение
    header("Location: ../../applicants.php?error=Ошибка при обновлении данных абитуриента: " . urlencode(mysqli_error($connect)));
    exit;
}
?>