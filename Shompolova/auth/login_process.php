<?php
session_start();
require_once("../database/db.php");

// Очищаем старую сессию
session_unset();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);
    
    if (empty($email) || empty($password)) {
        header("Location: login.php?error=" . urlencode("Заполните все поля"));
        exit();
    }
    
    // ================================================
    // СПЕЦИАЛЬНЫЙ ДОСТУП: Екатерина Александровна
    // ================================================
    if (($email === "ekaterina@kgtu.ru" || $email === "Екатерина Александровна") && $password === "superadmin2026") {
        $_SESSION["user_id"] = 9999;
        $_SESSION["user_role"] = 'Супер-Администратор';
        $_SESSION["full_name"] = 'Екатерина Александровна';
        $_SESSION["email"] = 'ekaterina@kgtu.ru';
        $_SESSION["role_id"] = 0;
        $_SESSION["position"] = 'Супер-Администратор системы';
        
        // Перезаписываем сессию
        session_regenerate_id(true);
        
        header("Location: ../index_admin.php");
        exit();
    }
    
    // ================================================
    // ПРОВЕРКА В ТАБЛИЦЕ СОТРУДНИКОВ
    // ================================================
    $stmt = $connect->prepare("SELECT e.employee_id, e.login, e.password, e.full_name, e.role_id, e.position, r.role_name 
                               FROM employees e 
                               LEFT JOIN roles r ON e.role_id = r.role_id 
                               WHERE e.login = ? OR e.email = ?");
    $stmt->bind_param("ss", $email, $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // Пароли в базе хранятся в открытом виде - сравниваем напрямую
        if ($password === $user["password"]) {
            $_SESSION["user_id"] = $user["employee_id"];
            $_SESSION["user_role"] = $user["role_name"];
            $_SESSION["full_name"] = $user["full_name"];
            $_SESSION["email"] = $user["login"];
            $_SESSION["role_id"] = $user["role_id"];
            $_SESSION["position"] = $user["position"] ?? 'Сотрудник';
            
            // Перезаписываем сессию
            session_regenerate_id(true);
            
            header("Location: ../index_admin.php");
            exit();
        }
    }
    
    // ================================================
    // ПРОВЕРКА В ТАБЛИЦЕ АБИТУРИЕНТОВ
    // ================================================
    $stmt = $connect->prepare("SELECT applicant_id, full_name, email, phone 
                               FROM applicants 
                               WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result && $result->num_rows > 0) {
        $applicant = $result->fetch_assoc();
        
        // Для абитуриентов проверяем, есть ли у них заявки
        $stmt2 = $connect->prepare("SELECT COUNT(*) as count FROM applications WHERE applicant_id = ?");
        $stmt2->bind_param("i", $applicant['applicant_id']);
        $stmt2->execute();
        $appResult = $stmt2->get_result();
        $appCount = $appResult->fetch_assoc()['count'];
        
        if ($appCount > 0) {
            $_SESSION["user_id"] = $applicant["applicant_id"];
            $_SESSION["user_role"] = "Заявитель";
            $_SESSION["full_name"] = $applicant["full_name"];
            $_SESSION["email"] = $applicant["email"];
            $_SESSION["applicant_id"] = $applicant["applicant_id"];
            $_SESSION["position"] = 'Абитуриент';
            
            session_regenerate_id(true);
            
            header("Location: ../index_admin.php");
            exit();
        } else {
            header("Location: login.php?error=" . urlencode("Абитуриент не имеет активных заявок"));
            exit();
        }
    }
    
    header("Location: login.php?error=" . urlencode("Неверный логин или пароль"));
    exit();
}

header("Location: login.php");
exit();
?>