<?php
session_start();

// Сессия для гостя - минимальные права (только просмотр)
$_SESSION['user_id'] = 0;
$_SESSION['user_role'] = 'Гость';
$_SESSION['full_name'] = 'Гость';
$_SESSION['email'] = 'guest';
$_SESSION['position'] = 'Гость';

// Перенаправление на главную страницу
header("Location: ../index_admin.php");
exit();
?>