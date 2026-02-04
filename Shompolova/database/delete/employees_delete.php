<?php
session_start();

// Проверяем права доступа - могут удалять: только администратор
if (!isset($_SESSION["user_role"])) {
    die("Доступ запрещен. Для выполнения этой операции необходимо войти в систему.");
}

// Проверяем, что пользователь имеет права на удаление
$allowed_roles = ['Администратор', 'admin'];
if (!in_array($_SESSION["user_role"], $allowed_roles)) {
    die("Доступ запрещен. Только администратор может удалять сотрудников.");
}

include("../db.php");

// Проверяем наличие ID сотрудника в GET-параметре
if (!isset($_GET['employee_id']) || empty($_GET['employee_id'])) {
    die("Ошибка: ID сотрудника не указан.");
}

// Преобразуем ID в целое число для безопасности
$employee_id = intval($_GET['employee_id']);
if ($employee_id <= 0) {
    die("Ошибка: Неверный ID сотрудника.");
}

// Проверяем, не является ли сотрудник последним администратором
if ($employee_id == $_SESSION['user_id']) {
    die("Ошибка: Нельзя удалить самого себя.");
}

// SQL-запрос для удаления сотрудника
$query = "DELETE FROM employees WHERE employee_id = $employee_id";

// Выполняем запрос
if (mysqli_query($connect, $query)) {
    // Если удаление успешно, перенаправляем на страницу сотрудников
    header("Location: ../../employees.php?success=Сотрудник успешно удален");
    exit();
} else {
    // В случае ошибки выводим сообщение
    header("Location: ../../employees.php?error=Ошибка удаления сотрудника: " . urlencode(mysqli_error($connect)));
    exit();
}
?>