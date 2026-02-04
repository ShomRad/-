<?php
session_start();

// Проверяем права доступа - могут редактировать: только администратор
if (!isset($_SESSION["user_role"])) {
    die("Доступ запрещен. Для выполнения этой операции необходимо войти в систему.");
}

// Проверяем, что пользователь имеет права на редактирование
$allowed_roles = ['Администратор', 'admin'];
if (!in_array($_SESSION["user_role"], $allowed_roles)) {
    die("Доступ запрещен. Только администратор может редактировать университеты.");
}

include("../db.php");

// Проверяем, что форма была отправлена методом POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Ошибка: Неверный метод запроса.");
}

// Проверяем наличие обязательных полей
if (!isset($_POST['university_id']) || empty($_POST['university_id'])) {
    die("Ошибка: ID университета не указан.");
}

if (!isset($_POST['name']) || empty(trim($_POST['name']))) {
    header("Location: ../../University.php?error=Название университета обязательно для заполнения");
    exit();
}

// Получаем данные из формы и экранируем
$university_id = intval($_POST['university_id']);
$name = mysqli_real_escape_string($connect, trim($_POST['name']));
$address = isset($_POST['address']) ? mysqli_real_escape_string($connect, trim($_POST['address'])) : '';
$phone = isset($_POST['phone']) ? mysqli_real_escape_string($connect, trim($_POST['phone'])) : '';

// Проверяем корректность ID
if ($university_id <= 0) {
    header("Location: ../../University.php?error=Неверный ID университета");
    exit();
}

// Проверяем, что название не пустое
if (empty($name)) {
    header("Location: ../../University.php?error=Название университета не может быть пустым");
    exit();
}

// SQL-запрос для обновления университета
$query = "UPDATE university 
          SET name = '$name', 
              address = '$address', 
              phone = '$phone'
          WHERE university_id = '$university_id'";

// Выполняем запрос
if (mysqli_query($connect, $query)) {
    // Успешное обновление, перенаправляем на страницу университета
    header("Location: ../../University.php?success=Университет успешно обновлен");
    exit;
} else {
    // В случае ошибки выводим сообщение
    header("Location: ../../University.php?error=Ошибка при обновлении университета: " . urlencode(mysqli_error($connect)));
    exit;
}
?>