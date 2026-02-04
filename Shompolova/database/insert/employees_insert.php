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
$required_fields = ['login', 'full_name', 'role_id', 'position'];
foreach ($required_fields as $field) {
    if (!isset($_POST[$field]) || empty(trim($_POST[$field]))) {
        header("Location: ../../employees.php?error=Поле '$field' обязательно для заполнения");
        exit();
    }
}

// Получаем и очищаем данные формы
$login = mysqli_real_escape_string($connect, trim($_POST['login']));
$full_name = mysqli_real_escape_string($connect, trim($_POST['full_name']));
$role_id = intval($_POST['role_id']);
$position = mysqli_real_escape_string($connect, trim($_POST['position']));

// Пароль - если не указан, используем пустую строку
$password = isset($_POST['password']) ? mysqli_real_escape_string($connect, $_POST['password']) : '';
// Рекомендуется хэшировать пароль для безопасности
if (!empty($password)) {
    $password = password_hash($password, PASSWORD_DEFAULT);
}

// Дополнительные поля (необязательные)
$phone = isset($_POST['phone']) ? mysqli_real_escape_string($connect, trim($_POST['phone'])) : '';
$email = isset($_POST['email']) ? mysqli_real_escape_string($connect, trim($_POST['email'])) : '';

// Проверяем корректность role_id
if ($role_id <= 0) {
    header("Location: ../../employees.php?error=Неверный ID роли");
    exit();
}

// SQL-запрос для добавления сотрудника
$query = "INSERT INTO employees (login, password, full_name, role_id, position, phone, email) 
          VALUES ('$login', '$password', '$full_name', $role_id, '$position', '$phone', '$email')";

// Выполняем запрос
if (mysqli_query($connect, $query)) {
    // Успешное добавление, перенаправляем на страницу сотрудников
    header("Location: ../../employees.php?success=Сотрудник успешно добавлен");
    exit();
} else {
    // В случае ошибки выводим сообщение
    header("Location: ../../employees.php?error=Ошибка при добавлении сотрудника: " . urlencode(mysqli_error($connect)));
    exit();
}
?>