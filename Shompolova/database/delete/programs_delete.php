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

// Проверяем наличие ID программы
if (!isset($_GET['program_id']) || empty($_GET['program_id'])) {
    die("Ошибка: ID программы не указан.");
}

// Очищаем и проверяем ID
$program_id = mysqli_real_escape_string($connect, $_GET['program_id']);
$program_id = intval($program_id);
if ($program_id <= 0) {
    die("Ошибка: Неверный ID программы.");
}

// SQL-запрос для удаления программы
$query = "DELETE FROM programs WHERE program_id = '$program_id'";

// Выполняем запрос
if (mysqli_query($connect, $query)) {
    // Перенаправляем обратно на страницу программ
    header("Location: ../../programs.php?success=Программа успешно удалена");
    exit;
} else {
    // В случае ошибки выводим сообщение
    header("Location: ../../programs.php?error=Ошибка при удалении программы: " . urlencode(mysqli_error($connect)));
    exit;
}
?>