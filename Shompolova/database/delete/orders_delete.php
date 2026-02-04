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

// Проверяем наличие ID приказа
if (!isset($_GET['order_id']) || empty($_GET['order_id'])) {
    die("Ошибка: ID приказа не указан.");
}

// Очищаем и проверяем ID
$order_id = mysqli_real_escape_string($connect, $_GET['order_id']);
$order_id = intval($order_id);
if ($order_id <= 0) {
    die("Ошибка: Неверный ID приказа.");
}

// SQL-запрос для удаления приказа
$query = "DELETE FROM orders WHERE order_id = '$order_id'";

// Выполняем запрос
if (mysqli_query($connect, $query)) {
    // Перенаправляем обратно на страницу приказов
    header("Location: ../../orders.php?success=Приказ успешно удален");
    exit;
} else {
    // В случае ошибки выводим сообщение
    header("Location: ../../orders.php?error=Ошибка при удалении приказа: " . urlencode(mysqli_error($connect)));
    exit;
}
?>