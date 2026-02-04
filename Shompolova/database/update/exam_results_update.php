<?php
session_start();

// Проверяем права доступа - могут редактировать: администратор, менеджер, сотрудник
if (!isset($_SESSION["user_role"])) {
    die("Доступ запрещен. Для выполнения этой операции необходимо войти в систему.");
}

// Проверяем, что пользователь имеет права на редактирование
$allowed_roles = ['Администратор', 'Менеджер', 'Сотрудник', 'admin', 'manager', 'employee'];
if (!in_array($_SESSION["user_role"], $allowed_roles)) {
    die("Доступ запрещен. У вас недостаточно прав для редактирования записей.");
}

include("../db.php");

// Проверяем, что форма была отправлена методом POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Ошибка: Неверный метод запроса.");
}

// Проверяем наличие обязательных полей
$required_fields = ['result_id', 'applicant_id', 'exam_id', 'score'];
foreach ($required_fields as $field) {
    if (!isset($_POST[$field]) || empty($_POST[$field])) {
        header("Location: ../../exam_results.php?error=Поле '$field' обязательно для заполнения");
        exit();
    }
}

// Получаем и проверяем данные
$result_id = intval($_POST['result_id']);
$applicant_id = intval($_POST['applicant_id']);
$exam_id = intval($_POST['exam_id']);
$score = mysqli_real_escape_string($connect, $_POST['score']);

// Номер попытки (необязательное поле)
$attempt = isset($_POST['attempt_number']) ? intval($_POST['attempt_number']) : 1;

// Проверяем корректность ID
if ($result_id <= 0) {
    header("Location: ../../exam_results.php?error=Неверный ID результата");
    exit();
}

if ($applicant_id <= 0) {
    header("Location: ../../exam_results.php?error=Неверный ID абитуриента");
    exit();
}

if ($exam_id <= 0) {
    header("Location: ../../exam_results.php?error=Неверный ID экзамена");
    exit();
}

// Проверяем, что балл является числом
if (!is_numeric($score)) {
    header("Location: ../../exam_results.php?error=Балл должен быть числом");
    exit();
}

// Проверяем номер попытки
if ($attempt < 1) {
    $attempt = 1; // минимальное значение
}

// SQL-запрос для обновления результата экзамена
$query = "UPDATE exam_results 
          SET applicant_id = '$applicant_id', 
              exam_id = '$exam_id', 
              score = '$score', 
              attempt_number = '$attempt'
          WHERE result_id = '$result_id'";

// Выполняем запрос
if (mysqli_query($connect, $query)) {
    // Успешное обновление, перенаправляем на страницу результатов
    header("Location: ../../exam_results.php?success=Результат экзамена успешно обновлен");
    exit;
} else {
    // В случае ошибки выводим сообщение
    header("Location: ../../exam_results.php?error=Ошибка при обновлении результата экзамена: " . urlencode(mysqli_error($connect)));
    exit;
}
?>