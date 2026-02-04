<?php
session_start();
include("database/db.php");

// Получаем данные из базы для отображения
$programs_query = "
    SELECT p.program_id, p.program_name, s.specialty_name, f.faculty_name, p.duration_years
    FROM programs p
    JOIN specialties s ON p.specialty_id = s.specialty_id
    JOIN faculties f ON s.faculty_id = f.faculty_id
    ORDER BY f.faculty_name, s.specialty_name
";
$programs_result = mysqli_query($connect, $programs_query);

// Получаем факультеты
$faculties_query = "SELECT * FROM faculties ORDER BY faculty_name";
$faculties_result = mysqli_query($connect, $faculties_query);

// Получаем статистику поступления
$stats_query = "
    SELECT 
        (SELECT COUNT(*) FROM applications WHERE status = 'accepted' AND YEAR(apply_date) = YEAR(CURDATE())) as accepted_this_year,
        (SELECT COUNT(DISTINCT program_id) FROM programs) as total_programs,
        (SELECT COUNT(*) FROM employees WHERE position LIKE '%прием%' OR position LIKE '%комисс%') as admission_staff
";
$stats_result = mysqli_query($connect, $stats_query);
$stats = mysqli_fetch_assoc($stats_result);

// Обработка формы подачи заявления
$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Проверяем заполнение обязательных полей
    $required_fields = ['full_name', 'birth_date', 'email', 'program_id', 'phone'];
    
    $error = false;
    $missing_fields = [];
    
    foreach ($required_fields as $field) {
        if (empty(trim($_POST[$field]))) {
            $missing_fields[] = $field;
            $error = true;
        }
    }
    
    if ($error) {
        $message = 'Пожалуйста, заполните все обязательные поля: ' . implode(', ', $missing_fields);
        $message_type = 'error';
    } else {
        // Получаем данные из формы
        $full_name = mysqli_real_escape_string($connect, trim($_POST['full_name']));
        $birth_date = mysqli_real_escape_string($connect, $_POST['birth_date']);
        $email = mysqli_real_escape_string($connect, trim($_POST['email']));
        $phone = mysqli_real_escape_string($connect, trim($_POST['phone']));
        $program_id = intval($_POST['program_id']);
        $comment = isset($_POST['comment']) ? mysqli_real_escape_string($connect, trim($_POST['comment'])) : '';
        
        // Проверяем корректность email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = 'Введите корректный email адрес';
            $message_type = 'error';
        } else {
            // Проверяем, нет ли уже такого абитуриента
            $check_query = "SELECT applicant_id FROM applicants WHERE email = '$email'";
            $check_result = mysqli_query($connect, $check_query);
            
            if (mysqli_num_rows($check_result) > 0) {
                $message = 'Абитуриент с таким email уже зарегистрирован. Используйте другой email.';
                $message_type = 'error';
            } else {
                // Начинаем транзакцию
                mysqli_begin_transaction($connect);
                
                try {
                    // 1. Создаем абитуриента
                    $applicant_query = "INSERT INTO applicants (full_name, birth_date, email, phone) 
                                       VALUES ('$full_name', '$birth_date', '$email', '$phone')";
                    
                    if (!mysqli_query($connect, $applicant_query)) {
                        throw new Exception('Ошибка создания абитуриента: ' . mysqli_error($connect));
                    }
                    
                    $applicant_id = mysqli_insert_id($connect);
                    
                    // 2. Создаем заявку
                    $application_date = date('Y-m-d');
                    $application_query = "INSERT INTO applications (applicant_id, program_id, apply_date, status) 
                                         VALUES ('$applicant_id', '$program_id', '$application_date', 'submitted')";
                    
                    if (!mysqli_query($connect, $application_query)) {
                        throw new Exception('Ошибка создания заявки: ' . mysqli_error($connect));
                    }
                    
                    // 3. Назначаем случайного сотрудника для сопровождения (если есть менеджеры)
                    $manager_query = "SELECT employee_id FROM employees 
                                      WHERE role_id = (SELECT role_id FROM roles WHERE role_name = 'Менеджер' LIMIT 1) 
                                      ORDER BY RAND() LIMIT 1";
                    $manager_result = mysqli_query($connect, $manager_query);
                    
                    if (mysqli_num_rows($manager_result) > 0) {
                        $manager = mysqli_fetch_assoc($manager_result);
                        $update_manager = "UPDATE applicants SET employee_id = '{$manager['employee_id']}' 
                                           WHERE applicant_id = '$applicant_id'";
                        mysqli_query($connect, $update_manager);
                    }
                    
                    // Фиксируем транзакцию
                    mysqli_commit($connect);
                    
                    $message = 'Ваше заявление успешно подано! Номер вашей заявки: ' . $applicant_id . 
                               '. Скоро с вами свяжется сотрудник приемной комиссии.';
                    $message_type = 'success';
                    
                    // Очищаем форму
                    $_POST = array();
                    
                } catch (Exception $e) {
                    // Откатываем транзакцию при ошибке
                    mysqli_rollback($connect);
                    $message = 'Произошла ошибка при подаче заявления: ' . $e->getMessage();
                    $message_type = 'error';
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Поступление в КГТУ | Калининградский государственный технический университет</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Open+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        /* ====== НОВАЯ НЕЖНАЯ ЦВЕТОВАЯ СХЕМА ====== */
        :root {
            /* Основные цвета (фиолетовая палитра) */
            --kgtu-primary: #af9be6;      /* Основной нежно-фиолетовый */
            --kgtu-secondary: #5b4792;    /* Темно-фиолетовый для акцентов */
            --kgtu-light: #c6b5f1c7;      /* Светлый фиолетовый */
            
            /* Дополнительные цвета */
            --kgtu-white: #FFFFFF;        /* Белый */
            --kgtu-light-gray: #F8F9FA;   /* Светло-серый фон */
            --kgtu-gray: #E8E8E8;         /* Серый для границ */
            --kgtu-dark-gray: #6C757D;    /* Темно-серый для текста */
            
            /* Акцентные цвета */
            --kgtu-accent-green: #9add86b6; /* Нежно-зеленый */
            --kgtu-accent-dark-green: #75b867ff; /* Темно-зеленый */
            --kgtu-accent-light-green: #80d27f; /* Светло-зеленый */
            
            --kgtu-accent-red: #ffcccc;   /* Нежно-красный */
            --kgtu-accent-dark-red: #8b1e1e; /* Темно-красный */
            --kgtu-accent-light-red: #ffb6b6; /* Светло-красный */
            
            /* Градиенты */
            --gradient-primary: linear-gradient(135deg, var(--kgtu-primary) 0%, var(--kgtu-secondary) 100%);
            --gradient-secondary: linear-gradient(135deg, var(--kgtu-accent-green) 0%, var(--kgtu-accent-light-green) 100%);
            --gradient-accent: linear-gradient(135deg, var(--kgtu-accent-red) 0%, var(--kgtu-accent-light-red) 100%);
            --gradient-light: linear-gradient(135deg, var(--kgtu-light) 0%, #dcd3f5 100%);
        }
        
        /* ====== ОСНОВНЫЕ СТИЛИ ====== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Open Sans', sans-serif;
            color: var(--kgtu-dark-gray);
            background-color: var(--kgtu-light-gray);
            line-height: 1.6;
            font-weight: 400;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--kgtu-secondary);
        }
        
        .container {
            max-width: 1200px;
        }
        
        /* ====== ШАПКА САЙТА ====== */
        .header {
            background: var(--gradient-primary);
            padding: 15px 0;
            box-shadow: 0 4px 15px rgba(91, 71, 146, 0.15);
        }
        
        .logo-container {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .logo-icon {
            width: 50px;
            height: 50px;
            background: var(--kgtu-white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--kgtu-secondary);
            font-size: 24px;
            box-shadow: 0 4px 8px rgba(91, 71, 146, 0.1);
        }
        
        .logo-text h1 {
            color: var(--kgtu-white);
            font-size: 24px;
            margin-bottom: 5px;
            line-height: 1.2;
            font-weight: 600;
        }
        
        .logo-text p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 14px;
            margin: 0;
            font-weight: 300;
        }
        
        .nav-buttons {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .btn-nav {
            padding: 8px 20px;
            border-radius: 8px;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-home {
            background: rgba(255, 255, 255, 0.15);
            color: var(--kgtu-white);
            border: 1px solid rgba(255, 255, 255, 0.25);
        }
        
        .btn-home:hover {
            background: rgba(255, 255, 255, 0.25);
            color: var(--kgtu-white);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(255, 255, 255, 0.1);
        }
        
        .btn-admin {
            background: var(--kgtu-accent-dark-green);
            color: var(--kgtu-white);
            border: none;
        }
        
        .btn-admin:hover {
            background: var(--kgtu-accent-green);
            color: var(--kgtu-white);
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(154, 221, 134, 0.3);
        }
        
        /* ====== ГЛАВНЫЙ БАННЕР ====== */
        .hero-section {
            background: var(--gradient-primary);
            color: var(--kgtu-white);
            padding: 80px 0;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 20% 80%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                        radial-gradient(circle at 80% 20%, rgba(175, 155, 230, 0.2) 0%, transparent 50%);
        }
        
        .hero-content {
            position: relative;
            z-index: 1;
        }
        
        .hero-title {
            font-size: 42px;
            margin-bottom: 20px;
            color: var(--kgtu-white);
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            font-weight: 700;
        }
        
        .hero-subtitle {
            font-size: 18px;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 30px;
            max-width: 800px;
            font-weight: 300;
            line-height: 1.8;
        }
        
        /* ====== СТАТИСТИКА ====== */
        .stats-section {
            padding: 60px 0;
            background: var(--kgtu-white);
        }
        
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        
        .stat-card {
            background: var(--gradient-light);
            border-radius: 12px;
            padding: 25px;
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid rgba(175, 155, 230, 0.3);
            backdrop-filter: blur(10px);
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(175, 155, 230, 0.15);
            border-color: var(--kgtu-primary);
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            background: var(--gradient-primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            color: var(--kgtu-white);
            font-size: 24px;
        }
        
        .stat-number {
            font-size: 36px;
            font-weight: 700;
            color: var(--kgtu-secondary);
            margin-bottom: 8px;
            line-height: 1;
        }
        
        .stat-label {
            color: var(--kgtu-dark-gray);
            font-size: 14px;
            font-weight: 500;
        }
        
        /* ====== ФОРМА ПОДАЧИ ЗАЯВЛЕНИЯ ====== */
        .form-section {
            padding: 60px 0;
            background: linear-gradient(135deg, #f9f7fd 0%, #f2effa 100%);
        }
        
        .form-container {
            background: var(--kgtu-white);
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 25px rgba(91, 71, 146, 0.08);
            border: 1px solid rgba(175, 155, 230, 0.2);
        }
        
        .section-title {
            text-align: center;
            color: var(--kgtu-secondary);
            font-size: 32px;
            margin-bottom: 40px;
            position: relative;
            font-weight: 600;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: var(--gradient-primary);
            border-radius: 2px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-label {
            color: var(--kgtu-secondary);
            font-weight: 500;
            margin-bottom: 8px;
            font-size: 15px;
            display: block;
        }
        
        .form-label .required {
            color: var(--kgtu-accent-dark-red);
        }
        
        .form-control, .form-select {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid rgba(175, 155, 230, 0.3);
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s ease;
            background-color: var(--kgtu-white);
            color: var(--kgtu-dark-gray);
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--kgtu-primary);
            box-shadow: 0 0 0 0.25rem rgba(175, 155, 230, 0.25);
            outline: none;
        }
        
        .form-control[readonly] {
            background-color: var(--kgtu-light-gray);
            color: var(--kgtu-dark-gray);
        }
        
        .btn-submit {
            background: var(--gradient-primary);
            color: var(--kgtu-white);
            border: none;
            padding: 16px 40px;
            border-radius: 10px;
            font-weight: 500;
            font-size: 18px;
            transition: all 0.3s ease;
            display: block;
            width: 100%;
            cursor: pointer;
            margin-top: 30px;
            box-shadow: 0 4px 15px rgba(175, 155, 230, 0.3);
        }
        
        .btn-submit:hover {
            background: linear-gradient(135deg, var(--kgtu-secondary) 0%, var(--kgtu-primary) 100%);
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(175, 155, 230, 0.4);
        }
        
        .btn-submit:active {
            transform: translateY(-1px);
        }
        
        .btn-submit:disabled {
            background: var(--kgtu-dark-gray);
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }
        
        /* ====== СООБЩЕНИЯ ====== */
        .alert-message {
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            font-weight: 500;
            border: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .alert-success {
            background: var(--gradient-secondary);
            color: var(--kgtu-accent-dark-green);
            border-left: 5px solid var(--kgtu-accent-dark-green);
        }
        
        .alert-error {
            background: var(--gradient-accent);
            color: var(--kgtu-accent-dark-red);
            border-left: 5px solid var(--kgtu-accent-dark-red);
        }
        
        /* ====== СПИСОК ПРОГРАММ ====== */
        .programs-section {
            padding: 60px 0;
            background: var(--kgtu-white);
        }

        .program-filter {
            background: var(--gradient-light);
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 30px;
            border: 1px solid rgba(175, 155, 230, 0.3);
        }

        .filter-title {
            color: var(--kgtu-secondary);
            font-size: 18px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
        }

        .filter-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .filter-btn {
            padding: 10px 20px;
            background: var(--kgtu-white);
            border: 2px solid rgba(175, 155, 230, 0.3);
            border-radius: 8px;
            color: var(--kgtu-dark-gray);
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .filter-btn:hover, .filter-btn.active {
            background: var(--gradient-primary);
            color: var(--kgtu-white);
            border-color: var(--kgtu-primary);
        }

        .programs-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
        }

        .program-card {
            background: var(--kgtu-white);
            border-radius: 12px;
            padding: 25px;
            transition: all 0.3s ease;
            border: 2px solid rgba(175, 155, 230, 0.2);
            position: relative;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(91, 71, 146, 0.05);
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .program-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(175, 155, 230, 0.15);
            border-color: var(--kgtu-primary);
        }

        .program-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            background: var(--gradient-secondary);
            color: var(--kgtu-accent-dark-green);
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            box-shadow: 0 3px 8px rgba(154, 221, 134, 0.2);
        }

        .program-faculty {
            color: var(--kgtu-primary);
            font-size: 14px;
            font-weight: 400;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            line-height: 1.4;
            min-height: 70px;
            display: flex;
            align-items: center;
        }

        .program-faculty span {
            display: inline-block;
            max-width: 100%;
            word-wrap: break-word;
        }

        .program-name {
            color: var(--kgtu-secondary);
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 10px;
            line-height: 1.4;
            flex-grow: 1;
        }

        .program-specialty {
            color: var(--kgtu-dark-gray);
            font-size: 16px;
            margin-bottom: 15px;
            font-weight: 400;
            line-height: 1.5;
        }

        .program-details {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: auto;
            padding-top: 15px;
            border-top: 1px solid rgba(175, 155, 230, 0.2);
        }

        .program-duration {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--kgtu-secondary);
            font-weight: 500;
        }

        .program-select-btn {
            background: var(--gradient-primary);
            color: var(--kgtu-white);
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(175, 155, 230, 0.2);
            white-space: nowrap;
        }

        .program-select-btn:hover {
            background: linear-gradient(135deg, var(--kgtu-secondary) 0%, var(--kgtu-primary) 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(175, 155, 230, 0.3);
        }
        
        /* ====== ПРОЦЕСС ПОСТУПЛЕНИЯ ====== */
        .process-section {
            padding: 60px 0;
            background: linear-gradient(135deg, #f2effa 0%, #dedaeaff 100%);
        }
        
        .process-steps {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            counter-reset: step-counter;
        }
        
        .process-step {
            background: var(--kgtu-white);
            border-radius: 15px;
            padding: 30px;
            position: relative;
            transition: all 0.3s ease;
            border: 2px solid rgba(175, 155, 230, 0.2);
            box-shadow: 0 5px 15px rgba(91, 71, 146, 0.05);
        }
        
        .process-step:hover {
            transform: translateY(-5px);
            border-color: var(--kgtu-primary);
            box-shadow: 0 15px 30px rgba(175, 155, 230, 0.15);
        }
        
        .process-step::before {
            counter-increment: step-counter;
            content: counter(step-counter);
            position: absolute;
            top: -20px;
            left: 30px;
            background: var(--gradient-primary);
            color: var(--kgtu-white);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 18px;
            box-shadow: 0 4px 10px rgba(175, 155, 230, 0.3);
        }
        
        .step-title {
            color: var(--kgtu-secondary);
            font-size: 18px;
            margin-bottom: 15px;
            margin-top: 10px;
            font-weight: 600;
        }
        
        .step-description {
            color: var(--kgtu-dark-gray);
            font-size: 14px;
            line-height: 1.6;
            font-weight: 400;
        }
        
        /* ====== ФУТЕР ====== */
        .footer {
            background: linear-gradient(135deg, var(--kgtu-secondary) 0%, #4a3a7a 100%);
            color: var(--kgtu-white);
            padding: 40px 0 20px;
        }
        
        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .footer-column h4 {
            color: var(--kgtu-white);
            font-size: 16px;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
            font-weight: 600;
        }
        
        .footer-column h4::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 3px;
            background: var(--kgtu-primary);
        }
        
        .footer-links {
            list-style: none;
            padding: 0;
        }
        
        .footer-links li {
            margin-bottom: 10px;
        }
        
        .footer-links a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 14px;
            font-weight: 400;
        }
        
        .footer-links a:hover {
            color: var(--kgtu-primary);
            padding-left: 5px;
        }
        
        .footer-contact {
            color: rgba(255, 255, 255, 0.8);
            font-size: 14px;
            line-height: 1.8;
            font-weight: 300;
        }
        
        .footer-contact i {
            width: 20px;
            color: var(--kgtu-primary);
        }
        
        .copyright {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.6);
            font-size: 14px;
            font-weight: 300;
        }
        
        /* ====== АДАПТИВНОСТЬ ====== */
        @media (max-width: 992px) {
            .hero-title {
                font-size: 32px;
            }
            
            .programs-grid {
                grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            }
        }
        
        @media (max-width: 768px) {
            .header {
                padding: 10px 0;
            }
            
            .logo-text h1 {
                font-size: 20px;
            }
            
            .hero-section {
                padding: 50px 0;
            }
            
            .hero-title {
                font-size: 26px;
            }
            
            .hero-subtitle {
                font-size: 16px;
            }
            
            .section-title {
                font-size: 26px;
            }
            
            .form-container {
                padding: 25px;
            }
            
            .stats-container {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .process-steps {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 576px) {
            .stats-container {
                grid-template-columns: 1fr;
            }
            
            .programs-grid {
                grid-template-columns: 1fr;
            }
            
            .nav-buttons {
                flex-direction: column;
                width: 100%;
                gap: 10px;
            }
            
            .btn-nav {
                width: 100%;
                justify-content: center;
            }
        }
        
        /* ====== АНИМАЦИИ ====== */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .animate-fade-in-up {
            animation: fadeInUp 0.6s ease-out forwards;
        }
        
        /* ====== ДОПОЛНИТЕЛЬНЫЕ ЭЛЕМЕНТЫ ====== */
        .divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(175, 155, 230, 0.3), transparent);
            margin: 40px 0;
        }
        
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(175, 155, 230, 0.3);
            border-top: 3px solid var(--kgtu-primary);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-right: 10px;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .form-note {
            font-size: 14px;
            color: var(--kgtu-dark-gray);
            margin-top: 8px;
            font-style: italic;
            font-weight: 300;
        }
        
        /* Модальное окно */
        .modal-content {
            border: 2px solid rgba(175, 155, 230, 0.2);
            border-radius: 15px;
            overflow: hidden;
        }
        
        .modal-header {
            background: var(--gradient-light);
            border-bottom: 1px solid rgba(175, 155, 230, 0.3);
        }
        
        .modal-title {
            color: var(--kgtu-secondary);
            font-weight: 600;
        }
        
        /* Улучшенные тени */
        .shadow-soft {
            box-shadow: 0 10px 25px rgba(175, 155, 230, 0.1);
        }
        
        /* Гладкие переходы */
        * {
            scroll-behavior: smooth;
        }
        
        /* Улучшенные фокус-эффекты */
        :focus-visible {
            outline: 2px solid var(--kgtu-primary);
            outline-offset: 2px;
        }
        
        /* Улучшенные скроллбары */
        ::-webkit-scrollbar {
            width: 10px;
        }
        
        ::-webkit-scrollbar-track {
            background: var(--kgtu-light-gray);
        }
        
        ::-webkit-scrollbar-thumb {
            background: var(--kgtu-primary);
            border-radius: 5px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: var(--kgtu-secondary);
        }
    </style>
</head>

<body>
    <!-- ШАПКА САЙТА -->
    <header class="header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="logo-container">
                        <div class="logo-icon">
                            <i class="fas fa-university"></i>
                        </div>
                        <div class="logo-text">
                            <h1>Калининградский государственный технический университет</h1>
                            <p>Поступление 2026/2027 учебный год</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="nav-buttons">
                        <a href="index.php" class="btn-nav btn-home">
                            <i class="fas fa-home"></i> На главную
                        </a>
                        <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] != 0): ?>
                            <a href="index_admin.php" class="btn-nav btn-admin">
                                <i class="fas fa-tachometer-alt"></i> Панель управления
                            </a>
                        <?php else: ?>
                            <a href="auth/login.php" class="btn-nav btn-admin">
                                <i class="fas fa-sign-in-alt"></i> Вход для сотрудников
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- ГЛАВНЫЙ БАННЕР -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title animate-fade-in-up">Поступи в КГТУ — создай своё будущее!</h1>
                <p class="hero-subtitle animate-fade-in-up">
                    Калининградский государственный технический университет приглашает абитуриентов 
                    на 2026/2027 учебный год. Оставь заявку онлайн и стань частью нашего университета!
                </p>
            </div>
        </div>
    </section>

    <!-- СТАТИСТИКА -->
    <section class="stats-section">
        <div class="container">
            <div class="stats-container">
                <div class="stat-card animate-fade-in-up">
                    <div class="stat-icon">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <div class="stat-number"><?php echo $stats['accepted_this_year'] ?? '1200'; ?>+</div>
                    <div class="stat-label">Поступили в этом году</div>
                </div>
                
                <div class="stat-card animate-fade-in-up">
                    <div class="stat-icon">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <div class="stat-number"><?php echo $stats['total_programs'] ?? '55'; ?>+</div>
                    <div class="stat-label">Образовательных программ</div>
                </div>
                
                <div class="stat-card animate-fade-in-up">
                    <div class="stat-icon">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <div class="stat-number"><?php echo $stats['admission_staff'] ?? '15'; ?>+</div>
                    <div class="stat-label">Сотрудников приемной комиссии</div>
                </div>
                
                <div class="stat-card animate-fade-in-up">
                    <div class="stat-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="stat-number">365</div>
                    <div class="stat-label">Дней в году принимаем заявки</div>
                </div>
            </div>
        </div>
    </section>

    <!-- ФОРМА ПОДАЧИ ЗАЯВЛЕНИЯ -->
    <section id="application-form" class="form-section">
        <div class="container">
            <h2 class="section-title">Подать заявление на поступление</h2>
            
            <?php if (!empty($message)): ?>
                <div class="alert-message alert-<?php echo $message_type; ?>">
                    <i class="fas <?php echo $message_type === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle'; ?> me-2"></i>
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>
            
            <div class="form-container">
                <form id="admissionForm" method="POST" action="" onsubmit="return validateForm()">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="full_name" class="form-label">
                                    ФИО абитуриента <span class="required">*</span>
                                </label>
                                <input type="text" id="full_name" name="full_name" class="form-control" 
                                       value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>" 
                                       required placeholder="Иванов Иван Иванович">
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="birth_date" class="form-label">
                                    Дата рождения <span class="required">*</span>
                                </label>
                                <input type="date" id="birth_date" name="birth_date" class="form-control" 
                                       value="<?php echo htmlspecialchars($_POST['birth_date'] ?? ''); ?>" 
                                       required max="<?php echo date('Y-m-d', strtotime('-16 years')); ?>">
                                <small class="form-note">Минимальный возраст для поступления — 16 лет</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="email" class="form-label">
                                    Email адрес <span class="required">*</span>
                                </label>
                                <input type="email" id="email" name="email" class="form-control" 
                                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" 
                                       required placeholder="example@mail.ru">
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="phone" class="form-label">
                                    Телефон <span class="required">*</span>
                                </label>
                                <input type="tel" id="phone" name="phone" class="form-control" 
                                       value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>" 
                                       required placeholder="+7 (900) 123-45-67">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="program_id" class="form-label">
                                    Выберите образовательную программу <span class="required">*</span>
                                </label>
                                <select id="program_id" name="program_id" class="form-select" required>
                                    <option value="">-- Выберите программу --</option>
                                    <?php if ($programs_result && mysqli_num_rows($programs_result) > 0): ?>
                                        <?php while($program = mysqli_fetch_assoc($programs_result)): ?>
                                            <option value="<?php echo $program['program_id']; ?>" 
                                                    data-faculty="<?php echo htmlspecialchars($program['faculty_name']); ?>"
                                                    <?php echo (isset($_POST['program_id']) && $_POST['program_id'] == $program['program_id']) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($program['faculty_name'] . ' | ' . $program['specialty_name'] . ' | ' . $program['program_name']); ?>
                                                (<?php echo $program['duration_years']; ?> года)
                                            </option>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <option value="1">Программная инженерия (Бакалавриат, 4 года)</option>
                                        <option value="2">Информационные системы и технологии (Бакалавриат, 4 года)</option>
                                        <option value="3">Мехатроника (Бакалавриат, 4 года)</option>
                                        <option value="4">Финансы и кредит (Бакалавриат, 4 года)</option>
                                    <?php endif; ?>
                                </select>
                                <small class="form-note">Подробнее о программах смотрите ниже</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="comment" class="form-label">
                                    Дополнительная информация (необязательно)
                                </label>
                                <textarea id="comment" name="comment" class="form-control" 
                                          rows="4" placeholder="Дополнительные сведения, вопросы, комментарии..."><?php echo htmlspecialchars($_POST['comment'] ?? ''); ?></textarea>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group form-check">
                        <input type="checkbox" id="agree_terms" name="agree_terms" class="form-check-input" required>
                        <label for="agree_terms" class="form-check-label">
                            Я согласен(а) на обработку персональных данных и ознакомлен(а) с 
                            <a href="#" data-bs-toggle="modal" data-bs-target="#termsModal">правилами приема</a>
                            <span class="required">*</span>
                        </label>
                    </div>
                    
                    <button type="submit" class="btn-submit" id="submitBtn">
                        <span id="submitText">Подать заявление на поступление</span>
                        <span id="submitLoading" style="display: none;">
                            <span class="loading"></span> Отправка...
                        </span>
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- СПИСОК ОБРАЗОВАТЕЛЬНЫХ ПРОГРАММ -->
    <section id="programs" class="programs-section">
        <div class="container">
            <h2 class="section-title">Образовательные программы КГТУ</h2>
            
            <div class="program-filter">
                <h3 class="filter-title">
                    <i class="fas fa-filter"></i> Фильтр по факультетам
                </h3>
                <div class="filter-buttons" id="facultyFilters">
                    <button class="filter-btn active" data-faculty="all">Все факультеты</button>
                    <?php 
                    // Сбросить указатель результата для повторного использования
                    mysqli_data_seek($faculties_result, 0);
                    if ($faculties_result && mysqli_num_rows($faculties_result) > 0): 
                        while($faculty = mysqli_fetch_assoc($faculties_result)): 
                    ?>
                        <button class="filter-btn" data-faculty="<?php echo htmlspecialchars($faculty['faculty_name']); ?>">
                            <?php echo htmlspecialchars($faculty['faculty_name']); ?>
                        </button>
                    <?php 
                        endwhile;
                    endif; 
                    ?>
                </div>
            </div>
            
            <div class="programs-grid" id="programsList">
                <?php 
                // Сбросить указатель результата для повторного использования
                mysqli_data_seek($programs_result, 0);
                if ($programs_result && mysqli_num_rows($programs_result) > 0): 
                    while($program = mysqli_fetch_assoc($programs_result)): 
                ?>
                    <div class="program-card" data-faculty="<?php echo htmlspecialchars($program['faculty_name']); ?>">
                        <div class="program-badge">Набор открыт</div>
                        <div class="program-faculty">
                            <?php 
                            $faculty_name = htmlspecialchars($program['faculty_name']);
                            // Если название факультета длинное, разбиваем его
                            $words = explode(' ', $faculty_name);
                            if (count($words) > 2) {
                                // Находим середину массива слов
                                $mid = floor(count($words) / 2);
                                $first_line = implode(' ', array_slice($words, 0, $mid));
                                $second_line = implode(' ', array_slice($words, $mid));
                                echo '<span>' . $first_line . '<br>' . $second_line . '</span>';
                            } else {
                                echo '<span>' . $faculty_name . '</span>';
                            }
                            ?>
                        </div>
                        <h3 class="program-name"><?php echo htmlspecialchars($program['program_name']); ?></h3>
                        <p class="program-specialty"><?php echo htmlspecialchars($program['specialty_name']); ?></p>
                        <div class="program-details">
                            <div class="program-duration">
                                <i class="far fa-calendar-alt"></i>
                                <span><?php echo $program['duration_years']; ?> года</span>
                            </div>
                            <button type="button" class="program-select-btn" 
                                    data-program-id="<?php echo $program['program_id']; ?>"
                                    data-program-name="<?php echo htmlspecialchars($program['program_name']); ?>">
                                Выбрать
                            </button>
                        </div>
                    </div>
                <?php 
                    endwhile;
                else: 
                ?>
                    <!-- Примерные программы если нет в БД -->
                    <div class="program-card" data-faculty="Факультет информационных технологий">
                        <div class="program-badge">Набор открыт</div>
                        <div class="program-faculty">
                            <span>ФАКУЛЬТЕТ<br>ИНФАРМАЦИОННЫХ ТЕХНОЛОГИЙ</span>
                        </div>
                        <h3 class="program-name">Программная инженерия (Бакалавриат)</h3>
                        <p class="program-specialty">Разработка программного обеспечения</p>
                        <div class="program-details">
                            <div class="program-duration">
                                <i class="far fa-calendar-alt"></i>
                                <span>4 года</span>
                            </div>
                            <button type="button" class="program-select-btn" data-program-id="1" data-program-name="Программная инженерия (Бакалавриат)">
                                Выбрать
                            </button>
                        </div>
                    </div>
                    
                    <div class="program-card" data-faculty="Факультет машиностроения">
                        <div class="program-badge">Набор открыт</div>
                        <div class="program-faculty">
                            <span>ФАКУЛЬТЕТ<br>МАШИНОСТРОЕНИЯ</span>
                        </div>
                        <h3 class="program-name">Мехатроника (Бакалавриат)</h3>
                        <p class="program-specialty">Автоматизация и робототехника</p>
                        <div class="program-details">
                            <div class="program-duration">
                                <i class="far fa-calendar-alt"></i>
                                <span>4 года</span>
                            </div>
                            <button type="button" class="program-select-btn" data-program-id="3" data-program-name="Мехатроника (Бакалавриат)">
                                Выбрать
                            </button>
                        </div>
                    </div>
                    
                    <div class="program-card" data-faculty="Факультет экономики и управления">
                        <div class="program-badge">Набор открыт</div>
                        <div class="program-faculty">
                            <span>ФАКУЛЬТЕТ ЭКОНОМИКИ<br>И УПРАВЛЕНИЯ</span>
                        </div>
                        <h3 class="program-name">Финансы и кредит (Бакалавриат)</h3>
                        <p class="program-specialty">Финансовая деятельность предприятий</p>
                        <div class="program-details">
                            <div class="program-duration">
                                <i class="far fa-calendar-alt"></i>
                                <span>4 года</span>
                            </div>
                            <button type="button" class="program-select-btn" data-program-id="4" data-program-name="Финансы и кредит (Бакалавриат)">
                                Выбрать
                            </button>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- ПРОЦЕСС ПОСТУПЛЕНИЯ -->
    <section class="process-section">
        <div class="container">
            <h2 class="section-title" style="color: #4b0082;">Как проходит поступление</h2>
            
            <div class="process-steps">
                <div class="process-step">
                    <h3 class="step-title">1. Подача заявления &emsp;</h3>
                    <p class="step-description">
                        Заполните онлайн-форму на этой странице. Укажите свои данные и выберите образовательную программу.
                    </p>
                </div>
                
                <div class="process-step">
                    <h3 class="step-title">2. Подтверждение заявки</h3>
                    <p class="step-description">
                        В течение 3 рабочих дней с вами свяжется сотрудник приемной комиссии для подтверждения заявки.
                    </p>
                </div>
                
                <div class="process-step">
                    <h3 class="step-title">3. Предоставление документов</h3>
                    <p class="step-description">
                        Подготовьте необходимые документы (паспорт, аттестат и др.) и предоставьте их в приемную комиссию.
                    </p>
                </div>
                
                <div class="process-step">
                    <h3 class="step-title">4. Вступительные испытания</h3>
                    <p class="step-description">
                        Пройдите вступительные испытания (ЕГЭ, внутренние экзамены) в установленные сроки.
                    </p>
                </div>
                
                <div class="process-step">
                    <h3 class="step-title">5. Зачисление</h3>
                    <p class="step-description">
                        После успешного прохождения испытаний вы будете зачислены в КГТУ. Добро пожаловать в университет!
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- ФУТЕР -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-column">
                    <h4>Приемная комиссия КГТУ</h4>
                    <p class="footer-contact">
                        <i class="fas fa-map-marker-alt"></i> г. Калининград, ул. Советская, 1
                    </p>
                    <p class="footer-contact">
                        <i class="fas fa-phone"></i> +7 (4012) 55-00-11 (приемная комиссия)
                    </p>
                    <p class="footer-contact">
                        <i class="fas fa-envelope"></i> admission@kgtu.ru
                    </p>
                    <p class="footer-contact">
                        <i class="fas fa-clock"></i> Пн-Пт: 9:00-18:00, Сб: 10:00-15:00
                    </p>
                </div>
                
                <div class="footer-column">
                    <h4>Полезные ссылки</h4>
                    <ul class="footer-links">
                        <li><a href="index.php"><i class="fas fa-chevron-right"></i> Главная страница</a></li>
                        <li><a href="#programs"><i class="fas fa-chevron-right"></i> Образовательные программы</a></li>
                        <li><a href="#application-form"><i class="fas fa-chevron-right"></i> Подать заявление</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Правила приема 2026</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Стоимость обучения</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h4>Документы</h4>
                    <ul class="footer-links">
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Лицензия на образовательную деятельность</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Свидетельство о государственной аккредитации</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Правила приема 2026</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Количество мест для приема</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Информация об общежитиях</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="copyright">
                <p>© 2026 Калининградский государственный технический университет (КГТУ)</p>
                <p>Все права защищены. Страница создана студенткой группы 23-АБД-13, Шомполова Екатерина</p>
            </div>
        </div>
    </footer>

    <!-- Модальное окно с правилами приема -->
    <div class="modal fade" id="termsModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Правила приема в КГТУ на 2026/2027 учебный год</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <h6>1. Общие положения</h6>
                    <p>Прием в КГТУ осуществляется в соответствии с законодательством Российской Федерации и настоящими Правилами.</p>
                    
                    <h6>2. Сроки приема документов</h6>
                    <p>Прием документов на очную форму обучения начинается 1 марта и заканчивается 25 июля 2026 года.</p>
                    
                    <h6>3. Вступительные испытания</h6>
                    <p>Вступительные испытания проводятся с 1 по 20 августа 2026 года. Расписание будет опубликовано на сайте.</p>
                    
                    <h6>4. Необходимые документы</h6>
                    <ul>
                        <li>Документ, удостоверяющий личность</li>
                        <li>Документ об образовании</li>
                        <li>Фотографии 3×4 см (4 шт.)</li>
                        <li>Медицинская справка формы 086/у</li>
                    </ul>
                    
                    <h6>5. Согласие на обработку персональных данных</h6>
                    <p>Подавая заявление, вы соглашаетесь на обработку ваших персональных данных в соответствии с Федеральным законом №152-ФЗ.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Скрипты -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Фильтрация программ по факультетам
            const filterButtons = document.querySelectorAll('.filter-btn');
            const programCards = document.querySelectorAll('.program-card');
            
            filterButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Убираем активный класс со всех кнопок
                    filterButtons.forEach(btn => btn.classList.remove('active'));
                    // Добавляем активный класс нажатой кнопке
                    this.classList.add('active');
                    
                    const faculty = this.getAttribute('data-faculty');
                    
                    // Показываем/скрываем программы
                    programCards.forEach(card => {
                        if (faculty === 'all' || card.getAttribute('data-faculty') === faculty) {
                            card.style.display = 'block';
                            setTimeout(() => {
                                card.style.opacity = '1';
                                card.style.transform = 'translateY(0)';
                            }, 50);
                        } else {
                            card.style.opacity = '0';
                            card.style.transform = 'translateY(20px)';
                            setTimeout(() => {
                                card.style.display = 'none';
                            }, 300);
                        }
                    });
                });
            });
            
            // Выбор программы из списка
            const selectButtons = document.querySelectorAll('.program-select-btn');
            selectButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const programId = this.getAttribute('data-program-id');
                    const programName = this.getAttribute('data-program-name');
                    
                    // Устанавливаем выбранную программу в select
                    document.getElementById('program_id').value = programId;
                    
                    // Прокручиваем к форме
                    document.getElementById('application-form').scrollIntoView({
                        behavior: 'smooth'
                    });
                    
                    // Подсвечиваем select
                    const selectElement = document.getElementById('program_id');
                    selectElement.style.borderColor = 'var(--kgtu-red)';
                    selectElement.style.boxShadow = '0 0 0 0.25rem rgba(204, 51, 51, 0.25)';
                    
                    setTimeout(() => {
                        selectElement.style.borderColor = '';
                        selectElement.style.boxShadow = '';
                    }, 2000);
                    
                    // Показываем уведомление
                    showNotification('Выбрана программа: ' + programName, 'success');
                });
            });
            
            // Валидация формы
            const admissionForm = document.getElementById('admissionForm');
            const submitBtn = document.getElementById('submitBtn');
            const submitText = document.getElementById('submitText');
            const submitLoading = document.getElementById('submitLoading');
            
            function validateForm() {
                // Проверка возраста (минимум 16 лет)
                const birthDate = document.getElementById('birth_date').value;
                if (birthDate) {
                    const minDate = new Date();
                    minDate.setFullYear(minDate.getFullYear() - 16);
                    const selectedDate = new Date(birthDate);
                    
                    if (selectedDate > minDate) {
                        showNotification('Для поступления в университет необходимо быть не младше 16 лет', 'error');
                        return false;
                    }
                }
                
                // Проверка согласия с правилами
                if (!document.getElementById('agree_terms').checked) {
                    showNotification('Необходимо согласиться с правилами приема', 'error');
                    return false;
                }
                
                // Показываем индикатор загрузки
                submitText.style.display = 'none';
                submitLoading.style.display = 'inline';
                submitBtn.disabled = true;
                
                return true;
            }
            
            // Функция показа уведомлений
            function showNotification(message, type) {
                // Создаем элемент уведомления
                const notification = document.createElement('div');
                notification.className = `alert-message alert-${type}`;
                notification.innerHTML = `
                    <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle'} me-2"></i>
                    ${message}
                `;
                
                // Вставляем перед формой
                const formContainer = document.querySelector('.form-container');
                formContainer.parentNode.insertBefore(notification, formContainer);
                
                // Удаляем уведомление через 5 секунд
                setTimeout(() => {
                    notification.style.opacity = '0';
                    notification.style.transform = 'translateY(-10px)';
                    setTimeout(() => {
                        notification.remove();
                    }, 300);
                }, 5000);
            }
            
            // Автоматическое форматирование телефона
            const phoneInput = document.getElementById('phone');
            phoneInput.addEventListener('input', function(e) {
                let value = this.value.replace(/\D/g, '');
                
                if (value.length > 0) {
                    if (value[0] === '7' || value[0] === '8') {
                        value = value.substring(1);
                    }
                    
                    let formatted = '+7 (';
                    
                    if (value.length > 0) {
                        formatted += value.substring(0, 3);
                    }
                    if (value.length > 3) {
                        formatted += ') ' + value.substring(3, 6);
                    }
                    if (value.length > 6) {
                        formatted += '-' + value.substring(6, 8);
                    }
                    if (value.length > 8) {
                        formatted += '-' + value.substring(8, 10);
                    }
                    
                    this.value = formatted;
                }
            });
            
            // Анимация появления элементов при скролле
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animate-fade-in-up');
                        observer.unobserve(entry.target);
                    }
                });
            }, observerOptions);
            
            // Наблюдаем за элементами для анимации
            document.querySelectorAll('.program-card, .process-step, .stat-card').forEach(el => {
                observer.observe(el);
            });
            
            // Обработка успешной отправки формы
            <?php if ($message_type === 'success'): ?>
                // Прокручиваем к верху формы
                window.scrollTo({
                    top: document.getElementById('application-form').offsetTop - 100,
                    behavior: 'smooth'
                });
                
                // Очищаем форму через 3 секунды
                setTimeout(() => {
                    admissionForm.reset();
                }, 3000);
            <?php endif; ?>
        });
    </script>
</body>
</html>