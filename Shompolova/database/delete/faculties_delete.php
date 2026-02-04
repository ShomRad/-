<?php
session_start();

// Проверяем права доступа - могут удалять: администратор
if (!isset($_SESSION["user_role"])) {
    die("Доступ запрещен. Для выполнения этой операции необходимо войти в систему.");
}

// Проверяем, что пользователь имеет права на удаление
$allowed_roles = ['Администратор', 'admin'];
if (!in_array($_SESSION["user_role"], $allowed_roles)) {
    die("Доступ запрещен. Только администратор может удалять факультеты.");
}

include("../db.php");

// Проверяем наличие ID факультета
if (!isset($_GET['faculty_id']) || empty($_GET['faculty_id'])) {
    die("Ошибка: ID факультета не указан.");
}

// Очищаем и проверяем ID
$faculty_id = mysqli_real_escape_string($connect, $_GET['faculty_id']);
$faculty_id = intval($faculty_id);
if ($faculty_id <= 0) {
    die("Ошибка: Неверный ID факультета.");
}

// SQL-запрос для удаления факультета
$query = "DELETE FROM faculties WHERE faculty_id = '$faculty_id'";

// Выполняем запрос
if (mysqli_query($connect, $query)) {
    // Перенаправляем обратно на страницу факультетов
    header("Location: ../../faculties.php?success=Факультет успешно удален");
    exit;
} else {
    // В случае ошибки выводим сообщение
    header("Location: ../../faculties.php?error=Ошибка при удалении факультета: " . urlencode(mysqli_error($connect)));
    exit;
}
?>