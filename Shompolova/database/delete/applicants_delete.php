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

// Проверяем наличие ID абитуриента
if (!isset($_GET['applicant_id']) || empty($_GET['applicant_id'])) {
    die("Ошибка: ID абитуриента не указан.");
}

// Очищаем и проверяем ID
$applicant_id = intval($_GET['applicant_id']);
if ($applicant_id <= 0) {
    die("Ошибка: Неверный ID абитуриента.");
}

// Сначала проверяем, есть ли связанные записи
$check_query = "SELECT COUNT(*) as count FROM applications WHERE applicant_id = '$applicant_id'";
$check_result = mysqli_query($connect, $check_query);
$check_row = mysqli_fetch_assoc($check_result);

if ($check_row['count'] > 0) {
    // Удаляем связанные заявки
    $delete_applications = "DELETE FROM applications WHERE applicant_id = '$applicant_id'";
    if (!mysqli_query($connect, $delete_applications)) {
        die("Ошибка при удалении связанных заявок: " . mysqli_error($connect));
    }
}

// Удаляем абитуриента по ID
$query = "DELETE FROM applicants WHERE applicant_id = '$applicant_id'";
if (mysqli_query($connect, $query)) {
    // Перенаправляем обратно на страницу абитуриентов
    header("Location: ../../applicants.php?success=Абитуриент успешно удален");
    exit;
} else {
    // В случае ошибки выводим сообщение
    header("Location: ../../applicants.php?error=Ошибка при удалении: " . urlencode(mysqli_error($connect)));
    exit;
}
?>