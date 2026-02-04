<?php
session_start();

// Проверяем права доступа - могут удалять: только администратор
if (!isset($_SESSION["user_role"])) {
    die("Доступ запрещен. Для выполнения этой операции необходимо войти в систему.");
}

// Проверяем, что пользователь имеет права на удаление
$allowed_roles = ['Администратор', 'admin'];
if (!in_array($_SESSION["user_role"], $allowed_roles)) {
    die("Доступ запрещен. Только администратор может удалять университеты.");
}

include("../db.php");

// Проверяем наличие ID университета
if (!isset($_GET['university_id']) || empty($_GET['university_id'])) {
    die("Ошибка: ID университета не указан.");
}

// Преобразуем ID в целое число для безопасности
$university_id = intval($_GET['university_id']);
if ($university_id <= 0) {
    die("Ошибка: Неверный ID университета.");
}

// Проверяем, не является ли университет последним
$check_query = "SELECT COUNT(*) as count FROM university";
$check_result = mysqli_query($connect, $check_query);
$check_row = mysqli_fetch_assoc($check_result);

if ($check_row['count'] <= 1) {
    header("Location: ../../University.php?error=Нельзя удалить последний университет");
    exit();
}

// SQL-запрос для удаления университета
$query = "DELETE FROM university WHERE university_id = '$university_id'";

// Выполняем запрос
if (mysqli_query($connect, $query)) {
    // Перенаправляем обратно на страницу университета
    header("Location: ../../University.php?success=Университет успешно удален");
    exit;
} else {
    // В случае ошибки выводим сообщение
    header("Location: ../../University.php?error=Ошибка при удалении университета: " . urlencode(mysqli_error($connect)));
    exit;
}
?>