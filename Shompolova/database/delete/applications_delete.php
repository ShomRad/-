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

// Проверяем наличие ID заявки
if (!isset($_GET['application_id']) || empty($_GET['application_id'])) {
    die("Ошибка: ID заявки не указан.");
}

// Преобразуем ID в целое число для безопасности
$application_id = intval($_GET['application_id']);
if ($application_id <= 0) {
    die("Ошибка: Неверный ID заявки.");
}

// SQL-запрос для удаления заявки
$query = "DELETE FROM applications WHERE application_id = $application_id";
if (mysqli_query($connect, $query)) {
    // Перенаправляем обратно на страницу заявок
    header("Location: ../../applications.php?success=Заявка успешно удалена");
    exit;
} else {
    // В случае ошибки выводим сообщение
    header("Location: ../../applications.php?error=Ошибка при удалении заявки: " . urlencode(mysqli_error($connect)));
    exit;
}
?>