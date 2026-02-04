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
$required_fields = ['employee_id', 'login', 'full_name', 'role_id', 'position'];
foreach ($required_fields as $field) {
    if (!isset($_POST[$field]) || empty(trim($_POST[$field]))) {
        header("Location: ../../employees.php?error=Поле '$field' обязательно для заполнения");
        exit();
    }
}

// Получаем и очищаем данные формы
$employee_id = intval($_POST['employee_id']);
$login = mysqli_real_escape_string($connect, trim($_POST['login']));
$full_name = mysqli_real_escape_string($connect, trim($_POST['full_name']));
$role_id = intval($_POST['role_id']);
$position = mysqli_real_escape_string($connect, trim($_POST['position']));

// Дополнительные поля (необязательные)
$phone = isset($_POST['phone']) ? mysqli_real_escape_string($connect, trim($_POST['phone'])) : '';
$email = isset($_POST['email']) ? mysqli_real_escape_string($connect, trim($_POST['email'])) : '';

// Пароль - обновляем только если указан новый
$password_field = '';
if (isset($_POST['password']) && !empty(trim($_POST['password']))) {
    $password = mysqli_real_escape_string($connect, $_POST['password']);
    // Рекомендуется хэшировать пароль для безопасности
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $password_field = "password = '$hashed_password', ";
}

// Проверяем корректность ID
if ($employee_id <= 0) {
    header("Location: ../../employees.php?error=Неверный ID сотрудника");
    exit();
}

if ($role_id <= 0) {
    header("Location: ../../employees.php?error=Неверный ID роли");
    exit();
}

// SQL-запрос для обновления сотрудника
$query = "UPDATE employees 
          SET login = '$login', 
              $password_field
              full_name = '$full_name', 
              role_id = $role_id, 
              position = '$position', 
              phone = '$phone', 
              email = '$email'
          WHERE employee_id = $employee_id";

// Выполняем запрос
if (mysqli_query($connect, $query)) {
    // Успешное обновление, перенаправляем на страницу сотрудников
    header("Location: ../../employees.php?success=Сотрудник успешно обновлен");
    exit();
} else {
    // В случае ошибки выводим сообщение
    header("Location: ../../employees.php?error=Ошибка при обновлении данных сотрудника: " . urlencode(mysqli_error($connect)));
    exit();
}
?>