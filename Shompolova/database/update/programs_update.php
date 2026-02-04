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
$required_fields = ['program_id', 'program_name', 'specialty_id', 'duration_years'];
foreach ($required_fields as $field) {
    if (!isset($_POST[$field]) || empty($_POST[$field])) {
        header("Location: ../../programs.php?error=Поле '$field' обязательно для заполнения");
        exit();
    }
}

// Получаем и очищаем данные из формы
$program_id = intval($_POST['program_id']);
$program_name = mysqli_real_escape_string($connect, trim($_POST['program_name']));
$specialty_id = intval($_POST['specialty_id']);
$duration_years = intval($_POST['duration_years']);

// Проверяем корректность данных
if ($program_id <= 0) {
    header("Location: ../../programs.php?error=Неверный ID программы");
    exit();
}

if (empty($program_name)) {
    header("Location: ../../programs.php?error=Название программы не может быть пустым");
    exit();
}

if ($specialty_id <= 0) {
    header("Location: ../../programs.php?error=Неверный ID специальности");
    exit();
}

if ($duration_years <= 0 || $duration_years > 10) {
    header("Location: ../../programs.php?error=Срок обучения должен быть от 1 до 10 лет");
    exit();
}

// SQL-запрос для обновления программы
$query = "UPDATE programs 
          SET program_name = '$program_name', 
              specialty_id = '$specialty_id', 
              duration_years = '$duration_years'
          WHERE program_id = '$program_id'";

// Выполняем запрос
if (mysqli_query($connect, $query)) {
    // Успешное обновление, перенаправляем на страницу программ
    header("Location: ../../programs.php?success=Программа успешно обновлена");
    exit;
} else {
    // В случае ошибки выводим сообщение
    header("Location: ../../programs.php?error=Ошибка при обновлении программы: " . urlencode(mysqli_error($connect)));
    exit;
}
?>