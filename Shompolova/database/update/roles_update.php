<?php
session_start();

// Проверяем права доступа - могут редактировать: только администратор
if (!isset($_SESSION["user_role"])) {
    die("Доступ запрещен. Для выполнения этой операции необходимо войти в систему.");
}

// Проверяем, что пользователь имеет права на редактирование
$allowed_roles = ['Администратор', 'admin'];
if (!in_array($_SESSION["user_role"], $allowed_roles)) {
    die("Доступ запрещен. Только администратор может редактировать роли.");
}

include("../db.php");

// Проверяем, что форма была отправлена методом POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Ошибка: Неверный метод запроса.");
}

// Проверяем наличие обязательных полей
if (!isset($_POST['role_id']) || empty($_POST['role_id'])) {
    die("Ошибка: ID роли не указан.");
}

if (!isset($_POST['role_name']) || empty(trim($_POST['role_name']))) {
    header("Location: ../../roles.php?error=Название роли обязательно для заполнения");
    exit();
}

// Получаем и проверяем данные
$role_id = intval($_POST['role_id']);
$role_name = mysqli_real_escape_string($connect, trim($_POST['role_name']));
$description = isset($_POST['description']) ? mysqli_real_escape_string($connect, trim($_POST['description'])) : '';

// Проверяем корректность ID
if ($role_id <= 0) {
    header("Location: ../../roles.php?error=Неверный ID роли");
    exit();
}

// Проверяем, что название не пустое
if (empty($role_name)) {
    header("Location: ../../roles.php?error=Название роли не может быть пустым");
    exit();
}

// SQL-запрос для обновления роли
$query = "UPDATE roles 
          SET role_name = '$role_name', 
              description = '$description' 
          WHERE role_id = $role_id";

// Выполняем запрос
if (mysqli_query($connect, $query)) {
    // Успешное обновление, перенаправляем на страницу ролей
    header("Location: ../../roles.php?success=Роль успешно обновлена");
    exit;
} else {
    // В случае ошибки выводим сообщение
    header("Location: ../../roles.php?error=Ошибка при обновлении роли: " . urlencode(mysqli_error($connect)));
    exit;
}
?>