<?php
session_start();
include("database/db.php");

// Получаем новости из базы данных
$news_query = "SELECT * FROM news ORDER BY news_date DESC LIMIT 5";
$news_result = mysqli_query($connect, $news_query);

// Получаем статистику для главной страницы
$stats_query = "
    SELECT 
        (SELECT COUNT(*) FROM applicants) as total_applicants,
        (SELECT COUNT(*) FROM applications WHERE status = 'accepted') as accepted_applications,
        (SELECT COUNT(*) FROM employees) as total_employees,
        (SELECT COUNT(*) FROM programs) as total_programs
";
$stats_result = mysqli_query($connect, $stats_query);
$stats = mysqli_fetch_assoc($stats_result);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>КГТУ - Калининградский государственный технический университет</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    
    <style>
        /* ====== НОВАЯ НЕЖНАЯ ЦВЕТОВАЯ СХЕМА (из admission.php) ====== */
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
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        
        .container {
            max-width: 1200px;
        }
        
        /* ====== ШАПКА САЙТА ====== */
        .header {
            background: var(--gradient-primary);
            padding: 15px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 20px rgba(91, 71, 146, 0.15);
            backdrop-filter: blur(10px);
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
        }
        
        .logo-text p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 14px;
            margin: 0;
            font-style: italic;
        }
        
        .auth-buttons {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .btn-header {
            padding: 8px 20px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }
        
        .btn-login {
            background: rgba(255, 255, 255, 0.15);
            color: var(--kgtu-white);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        .btn-login:hover {
            background: rgba(255, 255, 255, 0.25);
            color: var(--kgtu-white);
            transform: translateY(-2px);
        }
        
        .btn-register {
            background: var(--kgtu-accent-dark-green);
            color: var(--kgtu-white);
            border: none;
        }
        
        .btn-register:hover {
            background: var(--kgtu-accent-green);
            color: var(--kgtu-white);
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(154, 221, 134, 0.3);
        }
        
        .user-welcome {
            color: var(--kgtu-white);
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .user-welcome i {
            font-size: 16px;
        }
        
        /* ====== ГЛАВНЫЙ БАННЕР ====== */
        .hero-section {
            background: var(--gradient-primary);
            color: var(--kgtu-white);
            padding: 100px 0;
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
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none"><path d="M0,0 L100,0 L100,100 Z" fill="rgba(255,255,255,0.05)"/></svg>');
            background-size: cover;
        }
        
        .hero-content {
            position: relative;
            z-index: 1;
        }
        
        .hero-title {
            font-size: 48px;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }
        
        .hero-subtitle {
            font-size: 20px;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 30px;
            max-width: 800px;
        }
        
        .hero-buttons {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }
        
        .btn-hero {
            padding: 16px 35px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }
        
        .btn-hero-primary {
            background: var(--kgtu-accent-dark-green);
            color: var(--kgtu-white);
            box-shadow: 0 8px 20px rgba(154, 221, 134, 0.3);
        }
        
        .btn-hero-primary:hover {
            background: var(--kgtu-accent-green);
            transform: translateY(-4px);
            box-shadow: 0 12px 25px rgba(154, 221, 134, 0.4);
        }
        
        .btn-hero-secondary {
            background: rgba(255, 255, 255, 0.15);
            color: var(--kgtu-white);
            border: 2px solid rgba(255, 255, 255, 0.3);
        }
        
        .btn-hero-secondary:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateY(-4px);
            border-color: rgba(255, 255, 255, 0.5);
        }
        
        /* ====== СТАТИСТИКА ====== */
        .stats-section {
            padding: 80px 0;
            background: var(--kgtu-white);
        }
        
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }
        
        .stat-card {
            background: var(--gradient-light);
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid rgba(175, 155, 230, 0.3);
        }
        
        .stat-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(175, 155, 230, 0.15);
            border-color: var(--kgtu-primary);
        }
        
        .stat-icon {
            width: 70px;
            height: 70px;
            background: var(--gradient-primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: var(--kgtu-white);
            font-size: 30px;
        }
        
        .stat-number {
            font-size: 42px;
            font-weight: 700;
            color: var(--kgtu-secondary);
            margin-bottom: 10px;
            line-height: 1;
        }
        
        .stat-label {
            color: var(--kgtu-dark-gray);
            font-size: 16px;
            font-weight: 600;
        }
        
        /* ====== БЫСТРЫЕ ССЫЛКИ ====== */
        .quick-links-section {
            padding: 60px 0;
            background: linear-gradient(135deg, var(--kgtu-light-gray) 0%, #f0f2f5 100%);
        }
        
        .section-title {
            text-align: center;
            color: var(--kgtu-secondary);
            font-size: 36px;
            margin-bottom: 50px;
            position: relative;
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
        
        .quick-links-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        
        .quick-link-card {
            background: var(--kgtu-white);
            border-radius: 12px;
            padding: 25px;
            text-align: center;
            text-decoration: none;
            transition: all 0.3s ease;
            border: 2px solid transparent;
            box-shadow: 0 5px 15px rgba(91, 71, 146, 0.05);
        }
        
        .quick-link-card:hover {
            transform: translateY(-8px);
            border-color: var(--kgtu-primary);
            box-shadow: 0 15px 30px rgba(175, 155, 230, 0.15);
        }
        
        .quick-link-icon {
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
        
        .quick-link-text {
            color: var(--kgtu-secondary);
            font-weight: 600;
            font-size: 16px;
        }
        
        /* ====== НОВОСТИ ====== */
        .news-section {
            padding: 80px 0;
            background: var(--kgtu-white);
        }
        
        .news-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
        }
        
        .news-card {
            background: var(--kgtu-white);
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.3s ease;
            border: 1px solid rgba(175, 155, 230, 0.2);
            box-shadow: 0 5px 15px rgba(91, 71, 146, 0.05);
        }
        
        .news-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(175, 155, 230, 0.15);
            border-color: var(--kgtu-primary);
        }
        
        .news-header {
            background: var(--gradient-primary);
            color: var(--kgtu-white);
            padding: 20px;
            position: relative;
        }
        
        .news-date {
            font-size: 14px;
            color: rgba(255, 255, 255, 0.9);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .news-category {
            position: absolute;
            top: 20px;
            right: 20px;
            background: var(--kgtu-accent-dark-green);
            color: var(--kgtu-white);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            box-shadow: 0 3px 8px rgba(154, 221, 134, 0.2);
        }
        
        .news-body {
            padding: 25px;
        }
        
        .news-title {
            color: var(--kgtu-secondary);
            font-size: 20px;
            margin-bottom: 15px;
            line-height: 1.4;
        }
        
        .news-excerpt {
            color: var(--kgtu-dark-gray);
            font-size: 15px;
            margin-bottom: 20px;
            line-height: 1.6;
        }
        
        .read-more {
            color: var(--kgtu-primary);
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }
        
        .read-more:hover {
            color: var(--kgtu-secondary);
            gap: 12px;
        }
        
        /* ====== ПРЕИМУЩЕСТВА ====== */
        .features-section {
            padding: 80px 0;
            background: linear-gradient(135deg, var(--kgtu-primary) 0%, var(--kgtu-secondary) 100%);
            color: var(--kgtu-white);
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }
        
        .feature-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .feature-card:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-8px);
            border-color: rgba(255, 255, 255, 0.3);
        }
        
        .feature-icon {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: var(--kgtu-white);
            font-size: 32px;
        }
        
        .feature-title {
            color: var(--kgtu-white);
            font-size: 20px;
            margin-bottom: 15px;
        }
        
        .feature-description {
            color: rgba(255, 255, 255, 0.9);
            font-size: 15px;
            line-height: 1.6;
        }
        
        /* ====== ФУТЕР ====== */
        .footer {
            background: linear-gradient(135deg, var(--kgtu-secondary) 0%, #4a3a7a 100%);
            color: var(--kgtu-white);
            padding: 60px 0 20px;
        }
        
        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }
        
        .footer-column h4 {
            color: var(--kgtu-white);
            font-size: 18px;
            margin-bottom: 25px;
            position: relative;
            padding-bottom: 10px;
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
            margin-bottom: 12px;
        }
        
        .footer-links a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .footer-links a:hover {
            color: var(--kgtu-primary);
            padding-left: 5px;
        }
        
        .footer-contact {
            color: rgba(255, 255, 255, 0.8);
            line-height: 1.8;
        }
        
        .footer-contact i {
            width: 20px;
            color: var(--kgtu-primary);
        }
        
        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        
        .social-link {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--kgtu-white);
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .social-link:hover {
            background: var(--kgtu-primary);
            transform: translateY(-3px);
        }
        
        .copyright {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.6);
            font-size: 14px;
        }
        
        /* ====== АДАПТИВНОСТЬ ====== */
        @media (max-width: 992px) {
            .hero-title {
                font-size: 36px;
            }
            
            .hero-subtitle {
                font-size: 18px;
            }
            
            .btn-hero {
                padding: 14px 30px;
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
                padding: 60px 0;
            }
            
            .hero-title {
                font-size: 28px;
            }
            
            .hero-buttons {
                flex-direction: column;
            }
            
            .btn-hero {
                width: 100%;
                justify-content: center;
            }
            
            .section-title {
                font-size: 28px;
            }
        }
        
        @media (max-width: 576px) {
            .auth-buttons {
                flex-direction: column;
                width: 100%;
            }
            
            .btn-header {
                width: 100%;
                justify-content: center;
            }
            
            .news-grid {
                grid-template-columns: 1fr;
            }
            
            .quick-links-grid {
                grid-template-columns: repeat(2, 1fr);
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
        .badge {
            background: var(--kgtu-accent-dark-green);
            color: var(--kgtu-white);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            box-shadow: 0 3px 8px rgba(154, 221, 134, 0.2);
        }
        
        .divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(175, 155, 230, 0.3), transparent);
            margin: 40px 0;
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
                            <p>КГТУ - Лидер технического образования в регионе</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="auth-buttons">
                        <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] != 0): ?>
                            <div class="user-welcome">
                                <i class="fas fa-user-circle"></i>
                                <span><?php echo htmlspecialchars($_SESSION['full_name'] ?? 'Пользователь'); ?></span>
                            </div>
                            <a href="auth/logout.php" class="btn-header btn-login">
                                <i class="fas fa-sign-out-alt"></i> Выйти
                            </a>
                        <?php else: ?>
                            <a href="auth/login.php" class="btn-header btn-login">
                                <i class="fas fa-sign-in-alt"></i> Вход
                            </a>
                            <a href="auth/register.php" class="btn-header btn-register">
                                <i class="fas fa-user-plus"></i> Регистрация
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
                <h1 class="hero-title animate-fade-in-up">Построй своё будущее в КГТУ</h1>
                <p class="hero-subtitle animate-fade-in-up">
                    Ведущий технический университет Калининградской области предлагает современное образование, 
                    передовые исследования и возможности для профессионального роста
                </p>
                <div class="hero-buttons">
                    <a href="admission.php" class="btn-hero btn-hero-primary animate-fade-in-up">
                        <i class="fas fa-file-alt"></i> Подать заявление на поступление
                    </a>
                    <a href="#news" class="btn-hero btn-hero-secondary animate-fade-in-up">
                        <i class="fas fa-newspaper"></i> Новости университета
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- СТАТИСТИКА -->
    <section class="stats-section">
        <div class="container">
            <div class="stats-container">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-number"><?php echo $stats['total_applicants'] ?? '8500'; ?>+</div>
                    <div class="stat-label">Абитуриентов</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div class="stat-number"><?php echo $stats['accepted_applications'] ?? '1200'; ?>+</div>
                    <div class="stat-label">Зачисленных студентов</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <div class="stat-number"><?php echo $stats['total_employees'] ?? '350'; ?>+</div>
                    <div class="stat-label">Преподавателей</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <div class="stat-number"><?php echo $stats['total_programs'] ?? '55'; ?>+</div>
                    <div class="stat-label">Образовательных программ</div>
                </div>
            </div>
        </div>
    </section>

    <!-- БЫСТРЫЕ ССЫЛКИ -->
    <section class="quick-links-section">
        <div class="container">
            <h2 class="section-title">Быстрый доступ</h2>
            <div class="quick-links-grid">
                <a href="admission.php" class="quick-link-card">
                    <div class="quick-link-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div class="quick-link-text">Поступление 2026</div>
                </a>
                
                <a href="#faculties" class="quick-link-card">
                    <div class="quick-link-icon">
                        <i class="fas fa-building"></i>
                    </div>
                    <div class="quick-link-text">Факультеты и кафедры</div>
                </a>
                
                <a href="#education" class="quick-link-card">
                    <div class="quick-link-icon">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <div class="quick-link-text">Образовательные программы</div>
                </a>
                
                <a href="#contacts" class="quick-link-card">
                    <div class="quick-link-icon">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <div class="quick-link-text">Контакты и обратная связь</div>
                </a>
                
                <a href="#library" class="quick-link-card">
                    <div class="quick-link-icon">
                        <i class="fas fa-book"></i>
                    </div>
                    <div class="quick-link-text">Электронная библиотека</div>
                </a>
                
                <a href="#schedule" class="quick-link-card">
                    <div class="quick-link-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="quick-link-text">Расписание занятий</div>
                </a>
            </div>
        </div>
    </section>

    <!-- НОВОСТИ УНИВЕРСИТЕТА -->
    <section id="news" class="news-section">
        <div class="container">
            <h2 class="section-title">Новости университета</h2>
            <div class="news-grid">
                <?php if ($news_result && mysqli_num_rows($news_result) > 0): ?>
                    <?php while($news = mysqli_fetch_assoc($news_result)): ?>
                        <article class="news-card">
                            <div class="news-header">
                                <div class="news-date">
                                    <i class="far fa-calendar"></i>
                                    <?php echo date('d.m.Y', strtotime($news['news_date'])); ?>
                                </div>
                                <div class="news-category">Новость</div>
                            </div>
                            <div class="news-body">
                                <h3 class="news-title"><?php echo htmlspecialchars($news['title']); ?></h3>
                                <p class="news-excerpt">
                                    <?php 
                                    $text = htmlspecialchars($news['content']);
                                    echo strlen($text) > 120 ? substr($text, 0, 120) . '...' : $text;
                                    ?>
                                </p>
                                <a href="news_detail.php?id=<?php echo $news['id']; ?>" class="read-more">
                                    Читать подробнее <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </article>
                    <?php endwhile; ?>
                <?php else: ?>
                    <!-- Примеры новостей если нет в БД -->
                    <article class="news-card">
                        <div class="news-header">
                            <div class="news-date">
                                <i class="far fa-calendar"></i> 02.02.2026
                            </div>
                            <div class="news-category">Важно</div>
                        </div>
                        <div class="news-body">
                            <h3 class="news-title">Прием документов на 2026/2027 учебный год</h3>
                            <p class="news-excerpt">
                                Приемная комиссия КГТУ начинает прием документов с 1 марта 2026 года. 
                                Ознакомьтесь с правилами приема и необходимыми документами.
                            </p>
                            <a href="#" class="read-more">
                                Читать подробнее <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </article>
                    
                    <article class="news-card">
                        <div class="news-header">
                            <div class="news-date">
                                <i class="far fa-calendar"></i> 30.01.2026
                            </div>
                            <div class="news-category">Событие</div>
                        </div>
                        <div class="news-body">
                            <h3 class="news-title">День открытых дверей в КГТУ</h3>
                            <p class="news-excerpt">
                                15 февраля 2026 года состоится День открытых дверей. 
                                Приглашаем абитуриентов и родителей познакомиться с университетом.
                            </p>
                            <a href="#" class="read-more">
                                Читать подробнее <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </article>
                    
                    <article class="news-card">
                        <div class="news-header">
                            <div class="news-date">
                                <i class="far fa-calendar"></i> 25.01.2026
                            </div>
                            <div class="news-category">Наука</div>
                        </div>
                        <div class="news-body">
                            <h3 class="news-title">Студенты КГТУ победили в олимпиаде</h3>
                            <p class="news-excerpt">
                                Команда студентов факультета информационных технологий заняла 
                                первое место во всероссийской олимпиаде по программированию.
                            </p>
                            <a href="#" class="read-more">
                                Читать подробнее <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </article>
                <?php endif; ?>
            </div>
            
            <div class="text-center mt-5">
                <a href="all_news.php" class="btn-header btn-register">
                    <i class="fas fa-list me-2"></i> Все новости
                </a>
            </div>
        </div>
    </section>

    <!-- ПРЕИМУЩЕСТВА -->
    <section class="features-section">
        <div class="container">
            <h2 class="section-title" style="color: var(--kgtu-white);">Почему выбирают КГТУ</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h3 class="feature-title">Качественное образование</h3>
                    <p class="feature-description">
                        Современные образовательные программы, соответствующие требованиям рынка труда
                    </p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <h3 class="feature-title">Опытные преподаватели</h3>
                    <p class="feature-description">
                        Более 70% преподавателей имеют ученые степени и опыт работы в промышленности
                    </p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-flask"></i>
                    </div>
                    <h3 class="feature-title">Современные лаборатории</h3>
                    <p class="feature-description">
                        Новейшее оборудование для практической подготовки специалистов
                    </p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h3 class="feature-title">Партнерство с предприятиями</h3>
                    <p class="feature-description">
                        Тесное сотрудничество с ведущими компаниями региона для трудоустройства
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
                    <h4>КГТУ</h4>
                    <p class="footer-contact">
                        <i class="fas fa-map-marker-alt"></i> г. Калининград, ул. Советская, 1
                    </p>
                    <p class="footer-contact">
                        <i class="fas fa-phone"></i> +7 (4012) 55-00-00
                    </p>
                    <p class="footer-contact">
                        <i class="fas fa-envelope"></i> info@kgtu.ru
                    </p>
                    <p class="footer-contact">
                        <i class="fas fa-clock"></i> Пн-Пт: 9:00-18:00
                    </p>
                    <div class="social-links">
                        <a href="#" class="social-link"><i class="fab fa-vk"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-telegram"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                
                <div class="footer-column">
                    <h4>Абитуриентам</h4>
                    <ul class="footer-links">
                        <li><a href="admission.php"><i class="fas fa-chevron-right"></i> Поступление 2026</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Факультеты</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Образовательные программы</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Вступительные испытания</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Общежития</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h4>Студентам</h4>
                    <ul class="footer-links">
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Расписание занятий</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Электронная библиотека</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Научная деятельность</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Стипендии</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Центр карьеры</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h4>Дополнительно</h4>
                    <ul class="footer-links">
                        <li><a href="index_admin.php"><i class="fas fa-chevron-right"></i> Панель управления</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Контакты</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Обратная связь</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Карта сайта</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Документы</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="copyright">
                <p>© 2026 Калининградский государственный технический университет (КГТУ)</p>
                <p>Все права защищены. Сайт создала студентка группы 23-АБД-13, Шомполова Екатерина</p>
            </div>
        </div>
    </footer>

    <!-- Скрипты -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Анимация счетчиков
        document.addEventListener('DOMContentLoaded', function() {
            // Анимация появления элементов при скролле
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animate-fade-in-up');
                    }
                });
            }, observerOptions);
            
            // Наблюдаем за элементами для анимации
            document.querySelectorAll('.stat-card, .news-card, .feature-card, .quick-link-card').forEach(el => {
                observer.observe(el);
            });
            
            // Анимация чисел
            const statNumbers = document.querySelectorAll('.stat-number');
            statNumbers.forEach(stat => {
                const target = parseInt(stat.textContent.replace('+', ''));
                const increment = target / 100;
                let current = 0;
                
                const updateNumber = () => {
                    if (current < target) {
                        current += increment;
                        stat.textContent = Math.ceil(current) + '+';
                        setTimeout(updateNumber, 20);
                    } else {
                        stat.textContent = target + '+';
                    }
                };
                
                // Запускаем анимацию при появлении в поле зрения
                const numberObserver = new IntersectionObserver((entries) => {
                    if (entries[0].isIntersecting) {
                        updateNumber();
                        numberObserver.unobserve(stat);
                    }
                });
                
                numberObserver.observe(stat);
            });
        });
    </script>
</body>
</html>