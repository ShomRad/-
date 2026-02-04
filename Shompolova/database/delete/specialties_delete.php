<?php
session_start();

// Проверяем права доступа - могут удалять: администратор, менеджер
if (!isset($_SESSION["user_role"])) {
    die("Доступ запрещен. Для выполнения этой операции необходимо войти в систему.");
}

// Проверяем, что пользователь имеет права на удаление
$allowed_roles = ['Администратор', 'Менеджер', 'admin', 'manager'];
if (!in_array($_SESSION["user_role"], $allowed_roles)) {
    die("Доступ запрещен. У вас недостаточно прав для удаления записей.");
}

include("../db.php");

// Проверяем наличие ID специальности в GET-параметре
if (!isset($_GET['specialty_id']) || empty($_GET['specialty_id'])) {
    die("Ошибка: ID специальности не указан.");
}

// Преобразуем ID в целое число для безопасности
$specialty_id = intval($_GET['specialty_id']);
if ($specialty_id <= 0) {
    die("Ошибка: Неверный ID специальности.");
}

// SQL-запрос для удаления специальности
$query = "DELETE FROM specialties WHERE specialty_id = $specialty_id";

// Выполняем запрос
if (mysqli_query($connect, $query)) {
    // Если удаление успешно, перенаправляем на страницу специальностей
    header("Location: ../../specialties.php?success=Специальность успешно удалена");
    exit();
} else {
    // В случае ошибки выводим сообщение
    header("Location: ../../specialties.php?error=Ошибка удаления специальности: " . urlencode(mysqli_error($connect)));
    exit();
}
?>