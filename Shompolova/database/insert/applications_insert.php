<?php
session_start();

// Проверяем права доступа - только администратор может добавлять записи
if (!isset($_SESSION["user_role"]) || $_SESSION["user_role"] !== "admin") {
    die("Доступ запрещен. Только администратор может выполнять эту операцию.");
}

include("../db.php");

// Проверяем, что форма была отправлена методом POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Ошибка: Неверный метод запроса.");
}

// === 1. СОЗДАЁМ АБИТУРИЕНТА ===

// Проверяем наличие данных абитуриента
if (!isset($_POST['full_name']) || empty(trim($_POST['full_name']))) {
    die("Ошибка: ФИО абитуриента обязательно для заполнения.");
}

if (!isset($_POST['birth_date']) || empty($_POST['birth_date'])) {
    die("Ошибка: Дата рождения обязательна для заполнения.");
}

// Получаем и очищаем данные абитуриента
$full_name = mysqli_real_escape_string($connect, trim($_POST['full_name']));
$birth_date = mysqli_real_escape_string($connect, $_POST['birth_date']);
$email = isset($_POST['email']) ? mysqli_real_escape_string($connect, trim($_POST['email'])) : '';
$phone = isset($_POST['phone']) ? mysqli_real_escape_string($connect, trim($_POST['phone'])) : '';

// === 2. СОЗДАЁМ ЗАЯВКУ ===

// Проверяем наличие данных заявки
if (!isset($_POST['program_id']) || empty($_POST['program_id'])) {
    die("Ошибка: ID программы обязателен.");
}

if (!isset($_POST['apply_date']) || empty($_POST['apply_date'])) {
    die("Ошибка: Дата подачи обязательна.");
}

if (!isset($_POST['status']) || empty($_POST['status'])) {
    die("Ошибка: Статус обязателен.");
}

// Получаем и очищаем данные заявки
$program_id = intval($_POST['program_id']);
$apply_date = mysqli_real_escape_string($connect, $_POST['apply_date']);
$status = mysqli_real_escape_string($connect, trim($_POST['status']));

// Проверяем корректность program_id
if ($program_id <= 0) {
    die("Ошибка: Неверный ID программы.");
}

// Проверяем корректность статуса
$allowed_statuses = ['submitted', 'under_review', 'accepted', 'rejected'];
if (!in_array($status, $allowed_statuses)) {
    die("Ошибка: Неверный статус заявки.");
}

// === СОЗДАНИЕ АБИТУРИЕНТА ===
$sql_applicant = "INSERT INTO applicants (full_name, birth_date, email, phone) 
                  VALUES ('$full_name', '$birth_date', '$email', '$phone')";

if (!mysqli_query($connect, $sql_applicant)) {
    die("Ошибка при создании абитуриента: " . mysqli_error($connect));
}

// Получаем ID новосозданного абитуриента
$applicant_id = mysqli_insert_id($connect);

// === СОЗДАНИЕ ЗАЯВКИ ===
$sql_application = "INSERT INTO applications (applicant_id, program_id, apply_date, status)
                    VALUES ('$applicant_id', '$program_id', '$apply_date', '$status')";

if (!mysqli_query($connect, $sql_application)) {
    die("Ошибка при создании заявки: " . mysqli_error($connect));
}

// Успешное создание, перенаправляем на страницу заявок
header("Location: ../../applications.php?success=Заявка успешно создана");
exit;
?>