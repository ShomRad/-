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

// Проверяем наличие ID экзамена
if (!isset($_GET['exam_id']) || empty($_GET['exam_id'])) {
    die("Ошибка: ID экзамена не указан.");
}

// Очищаем и проверяем ID
$id = mysqli_real_escape_string($connect, $_GET['exam_id']);
$id = intval($id);
if ($id <= 0) {
    die("Ошибка: Неверный ID экзамена.");
}

// SQL-запрос для удаления экзамена
$query = "DELETE FROM exams WHERE exam_id = '$id'";

// Выполняем запрос
if (mysqli_query($connect, $query)) {
    // Перенаправляем обратно на страницу экзаменов
    header("Location: ../../exams.php?success=Экзамен успешно удален");
    exit;
} else {
    // В случае ошибки выводим сообщение
    header("Location: ../../exams.php?error=Ошибка при удалении экзамена: " . urlencode(mysqli_error($connect)));
    exit;
}
?>