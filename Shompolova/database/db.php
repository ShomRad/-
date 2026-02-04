<?php
// database/db.php
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'kgtu_admissions';

// Создаем соединение
$connect = mysqli_connect($host, $username, $password, $database);

// Проверяем соединение
if (!$connect) {
    die('Ошибка подключения к базе данных: ' . mysqli_connect_error());
}

// Устанавливаем кодировку
mysqli_set_charset($connect, "utf8mb4");
?>