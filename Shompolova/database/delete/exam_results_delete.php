<?php
session_start();

// Проверяем права доступа - могут удалять: администратор, менеджер, сотрудник
if (!isset($_SESSION["user_role"])) {
    die("Доступ запрещен. Для выполнения этой операции необходимо войти в систему.");
}

// Проверяем, что пользователь имеет права на удаление
$allowed_roles = ['Администратор', 'Менеджер', 'Сотрудник', 'admin', 'manager', 'employee'];
if (!in_array($_SESSION["user_role"], $allowed_roles)) {
    die("Доступ запрещен. У вас недостаточно прав для удаления записей.");
}

include("../db.php");

// Проверяем наличие ID результата экзамена
if (!isset($_GET['result_id']) || empty($_GET['result_id'])) {
    die("Ошибка: ID результата экзамена не указан.");
}

// Очищаем и проверяем ID
$result_id = mysqli_real_escape_string($connect, $_GET['result_id']);
$result_id = intval($result_id);
if ($result_id <= 0) {
    die("Ошибка: Неверный ID результата экзамена.");
}

// SQL-запрос для удаления результата экзамена
$query = "DELETE FROM exam_results WHERE result_id = '$result_id'";

// Выполняем запрос
if (mysqli_query($connect, $query)) {
    // Перенаправляем обратно на страницу результатов экзаменов
    header("Location: ../../exam_results.php?success=Результат экзамена успешно удален");
    exit;
} else {
    // В случае ошибки выводим сообщение
    header("Location: ../../exam_results.php?error=Ошибка при удалении результата экзамена: " . urlencode(mysqli_error($connect)));
    exit;
}
?>