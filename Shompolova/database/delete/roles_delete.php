<?php
session_start();

// Проверяем права доступа - могут удалять: только администратор
if (!isset($_SESSION["user_role"])) {
    die("Доступ запрещен. Для выполнения этой операции необходимо войти в систему.");
}

// Проверяем, что пользователь имеет права на удаление
$allowed_roles = ['Администратор', 'admin'];
if (!in_array($_SESSION["user_role"], $allowed_roles)) {
    die("Доступ запрещен. Только администратор может удалять роли.");
}

include("../db.php");

// Проверяем наличие ID роли
if (!isset($_GET['role_id']) || empty($_GET['role_id'])) {
    die("Ошибка: ID роли не указан.");
}

// Преобразуем ID в целое число для безопасности
$role_id = intval($_GET['role_id']);
if ($role_id <= 0) {
    die("Ошибка: Неверный ID роли.");
}

// Проверяем, есть ли сотрудники с этой ролью
$check_query = "SELECT COUNT(*) as count FROM employees WHERE role_id = $role_id";
$check_result = mysqli_query($connect, $check_query);
$check_row = mysqli_fetch_assoc($check_result);

if ($check_row['count'] > 0) {
    header("Location: ../../roles.php?error=Нельзя удалить роль, так как есть сотрудники с этой ролью");
    exit();
}

// SQL-запрос для удаления роли
$query = "DELETE FROM roles WHERE role_id = $role_id";

// Выполняем запрос
if (mysqli_query($connect, $query)) {
    // Перенаправляем обратно на страницу ролей
    header("Location: ../../roles.php?success=Роль успешно удалена");
    exit;
} else {
    // В случае ошибки выводим сообщение
    header("Location: ../../roles.php?error=Ошибка при удалении роли: " . urlencode(mysqli_error($connect)));
    exit;
}
?>