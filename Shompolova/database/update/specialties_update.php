<?php
session_start();

// Проверяем права доступа - могут редактировать: администратор, менеджер
if (!isset($_SESSION["user_role"])) {
    die("Доступ запрещен. Для выполнения этой операции необходимо войти в систему.");
}

// Проверяем, что пользователь имеет права на редактирование
$allowed_roles = ['Администратор', 'Менеджер', 'admin', 'manager'];
if (!in_array($_SESSION["user_role"], $allowed_roles)) {
    die("Доступ запрещен. У вас недостаточно прав для редактирования записей.");
}

include("../db.php");

// Проверяем, что форма была отправлена методом POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Ошибка: Неверный метод запроса.");
}

// Проверяем наличие обязательных полей
$required_fields = ['specialty_id', 'specialty_name', 'faculty_id'];
foreach ($required_fields as $field) {
    if (!isset($_POST[$field]) || empty($_POST[$field])) {
        header("Location: ../../specialties.php?error=Поле '$field' обязательно для заполнения");
        exit();
    }
}

// Получаем и очищаем данные формы
$specialty_id = intval($_POST['specialty_id']);
$specialty_name = mysqli_real_escape_string($connect, trim($_POST['specialty_name']));
$faculty_id = intval($_POST['faculty_id']);
$description = isset($_POST['description']) ? mysqli_real_escape_string($connect, trim($_POST['description'])) : '';

// Проверяем корректность данных
if ($specialty_id <= 0) {
    header("Location: ../../specialties.php?error=Неверный ID специальности");
    exit();
}

if (empty($specialty_name)) {
    header("Location: ../../specialties.php?error=Название специальности не может быть пустым");
    exit();
}

if ($faculty_id <= 0) {
    header("Location: ../../specialties.php?error=Неверный ID факультета");
    exit();
}

// SQL-запрос для обновления специальности
$query = "UPDATE specialties 
          SET specialty_name = '$specialty_name', 
              faculty_id = $faculty_id, 
              description = '$description'
          WHERE specialty_id = $specialty_id";

// Выполняем запрос
if (mysqli_query($connect, $query)) {
    // Успешное обновление, перенаправляем на страницу специальностей
    header("Location: ../../specialties.php?success=Специальность успешно обновлена");
    exit();
} else {
    // В случае ошибки выводим сообщение
    header("Location: ../../specialties.php?error=Ошибка при обновлении специальности: " . urlencode(mysqli_error($connect)));
    exit();
}
?>