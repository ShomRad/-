<?php
session_start();

// Проверяем права доступа - могут добавлять: только администратор
if (!isset($_SESSION["user_role"])) {
    die("Доступ запрещен. Для выполнения этой операции необходимо войти в систему.");
}

// Проверяем, что пользователь имеет права на добавление
$allowed_roles = ['Администратор', 'admin'];
if (!in_array($_SESSION["user_role"], $allowed_roles)) {
    die("Доступ запрещен. Только администратор может добавлять роли.");
}

include("../db.php");

// Проверяем, что форма была отправлена методом POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Ошибка: Неверный метод запроса.");
}

// Проверяем наличие обязательного поля
if (!isset($_POST['role_name']) || empty(trim($_POST['role_name']))) {
    header("Location: ../../roles.php?error=Название роли обязательно для заполнения");
    exit();
}

// Получаем и очищаем данные
$role_name = mysqli_real_escape_string($connect, trim($_POST['role_name']));
$description = isset($_POST['description']) ? mysqli_real_escape_string($connect, trim($_POST['description'])) : '';

// Проверяем, что название роли не пустое
if (empty($role_name)) {
    header("Location: ../../roles.php?error=Название роли не может быть пустым");
    exit();
}

// SQL-запрос для добавления роли
$query = "INSERT INTO roles (role_name, description) VALUES ('$role_name', '$description')";

// Выполняем запрос
if (mysqli_query($connect, $query)) {
    // Успешное добавление, перенаправляем на страницу ролей
    header("Location: ../../roles.php?success=Роль успешно добавлена");
    exit;
} else {
    // В случае ошибки выводим сообщение
    header("Location: ../../roles.php?error=Ошибка при добавлении роли: " . urlencode(mysqli_error($connect)));
    exit;
}
?>