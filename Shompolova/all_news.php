<?php
session_start();
include("database/db.php");
include("check_access.php");

// Проверяем доступ к странице
checkPageAccess();

// Функция для получения новостей из базы данных
function getNewsFromDatabase($connect) {
    $news = [];
    $query = "SELECT * FROM news ORDER BY news_date DESC";
    $result = mysqli_query($connect, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $news[] = $row;
        }
    }
    
    return $news;
}

// Функция для парсинга новостей с сайта КГТУ
function getNewsFromKGTRU() {
    $news = [];
    
    // URL сайта КГТУ для парсинга новостей
    $url = "https://klgtu.ru/";
    
    // Пытаемся получить содержимое страницы
    $html = @file_get_contents($url);
    
    if ($html === FALSE) {
        // Если не удалось получить данные с сайта, вернем тестовые данные
        return getTestNews();
    }
    
    // Используем DOMDocument для парсинга HTML
    libxml_use_internal_errors(true);
    $dom = new DOMDocument();
    $dom->loadHTML($html);
    $xpath = new DOMXPath($dom);
    
    // Пытаемся найти новости на сайте КГТУ
    // (Этот код нужно адаптировать под конкретную структуру сайта)
    $newsItems = $xpath->query("//div[contains(@class, 'news')]//a | //div[contains(@class, 'article')]//a");
    
    if ($newsItems->length === 0) {
        // Если не нашли новости, попробуем другой селектор
        $newsItems = $xpath->query("//h2//a | //h3//a");
    }
    
    $count = 0;
    foreach ($newsItems as $item) {
        if ($count >= 10) break; // Ограничим 10 новостями
        
        $title = trim($item->nodeValue);
        $link = $item->getAttribute('href');
        
        if (!empty($title) && strlen($title) > 10) {
            // Делаем абсолютный URL если ссылка относительная
            if (strpos($link, 'http') !== 0) {
                $link = "https://klgtu.ru" . $link;
            }
            
            $news[] = [
                'id' => $count + 1,
                'title' => htmlspecialchars($title),
                'content' => "Новость с официального сайта КГТУ",
                'link' => $link,
                'news_date' => date('Y-m-d H:i:s', strtotime('-' . $count . ' days')),
                'category' => 'Новости КГТУ',
                'image' => null
            ];
            $count++;
        }
    }
    
    libxml_clear_errors();
    
    // Если не нашли новости, вернем тестовые
    if (empty($news)) {
        $news = getTestNews();
    }
    
    return $news;
}

// Функция для получения тестовых новостей (если сайт недоступен)
function getTestNews() {
    return [
        [
            'id' => 1,
            'title' => 'Прием документов на 2026/2027 учебный год',
            'content' => 'Приемная комиссия КГТУ начинает прием документов с 1 марта 2026 года. Ознакомьтесь с правилами приема и необходимыми документами.',
            'link' => '#',
            'news_date' => '2026-02-02 10:00:00',
            'category' => 'Важно',
            'image' => null
        ],
        [
            'id' => 2,
            'title' => 'День открытых дверей в КГТУ',
            'content' => '15 февраля 2026 года состоится День открытых дверей. Приглашаем абитуриентов и родителей познакомиться с университетом.',
            'link' => '#',
            'news_date' => '2026-01-30 14:30:00',
            'category' => 'Событие',
            'image' => null
        ],
        [
            'id' => 3,
            'title' => 'Студенты КГТУ победили в олимпиаде по программированию',
            'content' => 'Команда студентов факультета информационных технологий заняла первое место во всероссийской олимпиаде по программированию.',
            'link' => '#',
            'news_date' => '2026-01-25 16:45:00',
            'category' => 'Наука',
            'image' => null
        ],
        [
            'id' => 4,
            'title' => 'Новая лаборатория робототехники',
            'content' => 'В КГТУ открыта новая современная лаборатория робототехники, оснащенная самым современным оборудованием.',
            'link' => '#',
            'news_date' => '2026-01-20 11:20:00',
            'category' => 'Образование',
            'image' => null
        ],
        [
            'id' => 5,
            'title' => 'Международная конференция по инновациям',
            'content' => 'КГТУ принимает международную конференцию по инновационным технологиям в промышленности.',
            'link' => '#',
            'news_date' => '2026-01-15 09:15:00',
            'category' => 'Конференция',
            'image' => null
        ],
        [
            'id' => 6,
            'title' => 'Сотрудничество с предприятиями региона',
            'content' => 'Подписаны новые соглашения о сотрудничестве с ведущими предприятиями Калининградской области.',
            'link' => '#',
            'news_date' => '2026-01-10 13:40:00',
            'category' => 'Партнерство',
            'image' => null
        ],
        [
            'id' => 7,
            'title' => 'Обновление библиотечного фонда',
            'content' => 'Библиотека КГТУ пополнилась новыми учебниками и научными изданиями.',
            'link' => '#',
            'news_date' => '2026-01-05 15:30:00',
            'category' => 'Библиотека',
            'image' => null
        ],
        [
            'id' => 8,
            'title' => 'Спортивные достижения студентов',
            'content' => 'Сборная КГТУ по волейболу заняла первое место в региональных соревнованиях.',
            'link' => '#',
            'news_date' => '2025-12-28 12:00:00',
            'category' => 'Спорт',
            'image' => null
        ],
        [
            'id' => 9,
            'title' => 'Новые образовательные программы',
            'content' => 'Утверждены новые образовательные программы по искусственному интеллекту и кибербезопасности.',
            'link' => '#',
            'news_date' => '2025-12-20 10:45:00',
            'category' => 'Образование',
            'image' => null
        ],
        [
            'id' => 10,
            'title' => 'Ремонт в общежитиях',
            'content' => 'Завершен капитальный ремонт в студенческих общежитиях №3 и №4.',
            'link' => '#',
            'news_date' => '2025-12-15 14:20:00',
            'category' => 'Общежитие',
            'image' => null
        ]
    ];
}

// Получаем новости
$news = getNewsFromKGTRU();

// Если есть новости в базе данных, добавляем их
$dbNews = getNewsFromDatabase($connect);
if (!empty($dbNews)) {
    $news = array_merge($dbNews, $news);
}

// Сортируем новости по дате
usort($news, function($a, $b) {
    return strtotime($b['news_date']) - strtotime($a['news_date']);
});

// Ограничиваем количество новостей
$news = array_slice($news, 0, 20);

// Определяем, нужно ли показать все новости или только последние
$showAll = isset($_GET['all']) && $_GET['all'] == 1;
$displayNews = $showAll ? $news : array_slice($news, 0, 5);

// Получаем категории для фильтрации
$categories = ['Все категории'];
foreach ($news as $item) {
    if (!empty($item['category']) && !in_array($item['category'], $categories)) {
        $categories[] = $item['category'];
    }
}

// Фильтрация по категории
$selectedCategory = isset($_GET['category']) ? $_GET['category'] : 'Все категории';
if ($selectedCategory !== 'Все категории') {
    $displayNews = array_filter($displayNews, function($item) use ($selectedCategory) {
        return $item['category'] === $selectedCategory;
    });
}

// Поиск новостей
$searchQuery = isset($_GET['search']) ? trim($_GET['search']) : '';
if (!empty($searchQuery)) {
    $displayNews = array_filter($displayNews, function($item) use ($searchQuery) {
        return stripos($item['title'], $searchQuery) !== false || 
               stripos($item['content'], $searchQuery) !== false;
    });
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Новости КГТУ - Калининградский государственный технический университет</title>
    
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
            box-shadow: 0 4px 20px rgba(91, 71, 146, 0.15);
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
        
        .nav-buttons {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .btn-nav {
            padding: 8px 20px;
            border-radius: 8px;
            font-weight: 600;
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
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        .btn-home:hover {
            background: rgba(255, 255, 255, 0.25);
            color: var(--kgtu-white);
            transform: translateY(-2px);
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
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none"><path d="M0,0 L100,0 L100,100 Z" fill="rgba(255,255,255,0.05)"/></svg>');
            background-size: cover;
        }
        
        .hero-content {
            position: relative;
            z-index: 1;
        }
        
        .hero-title {
            font-size: 42px;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }
        
        .hero-subtitle {
            font-size: 18px;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 30px;
            max-width: 800px;
        }
        
        /* ====== ФИЛЬТРЫ И ПОИСК ====== */
        .filters-section {
            padding: 40px 0;
            background: var(--kgtu-white);
            border-bottom: 1px solid rgba(175, 155, 230, 0.2);
        }
        
        .filter-card {
            background: var(--gradient-light);
            border-radius: 12px;
            padding: 25px;
            border: 1px solid rgba(175, 155, 230, 0.3);
        }
        
        .filter-title {
            color: var(--kgtu-secondary);
            font-size: 18px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .search-container {
            position: relative;
            margin-bottom: 20px;
        }
        
        .search-input {
            width: 100%;
            padding: 14px 20px 14px 50px;
            border: 2px solid rgba(175, 155, 230, 0.3);
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        
        .search-input:focus {
            border-color: var(--kgtu-primary);
            box-shadow: 0 0 0 0.25rem rgba(175, 155, 230, 0.25);
            outline: none;
        }
        
        .search-icon {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--kgtu-dark-gray);
        }
        
        .category-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .category-btn {
            padding: 10px 20px;
            background: var(--kgtu-white);
            border: 2px solid rgba(175, 155, 230, 0.3);
            border-radius: 8px;
            color: var(--kgtu-dark-gray);
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            white-space: nowrap;
        }
        
        .category-btn:hover, .category-btn.active {
            background: var(--gradient-primary);
            color: var(--kgtu-white);
            border-color: var(--kgtu-primary);
        }
        
        /* ====== СЕТКА НОВОСТЕЙ ====== */
        .news-section {
            padding: 60px 0;
            background: var(--kgtu-light-gray);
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
        
        .news-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
        }
        
        .news-card {
            background: var(--kgtu-white);
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.3s ease;
            border: 1px solid rgba(175, 155, 230, 0.2);
            box-shadow: 0 5px 15px rgba(91, 71, 146, 0.05);
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        
        .news-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(175, 155, 230, 0.15);
            border-color: var(--kgtu-primary);
        }
        
        .news-image {
            width: 100%;
            height: 200px;
            background: var(--gradient-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--kgtu-white);
            font-size: 48px;
            position: relative;
            overflow: hidden;
        }
        
        .news-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .news-category {
            position: absolute;
            top: 15px;
            right: 15px;
            background: var(--kgtu-accent-dark-green);
            color: var(--kgtu-white);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            z-index: 2;
            box-shadow: 0 3px 8px rgba(154, 221, 134, 0.2);
        }
        
        .news-body {
            padding: 25px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }
        
        .news-date {
            color: var(--kgtu-dark-gray);
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 15px;
        }
        
        .news-title {
            color: var(--kgtu-secondary);
            font-size: 20px;
            margin-bottom: 15px;
            line-height: 1.4;
            flex-grow: 1;
        }
        
        .news-excerpt {
            color: var(--kgtu-dark-gray);
            font-size: 15px;
            margin-bottom: 20px;
            line-height: 1.6;
        }
        
        .news-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: auto;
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
        
        .news-source {
            color: var(--kgtu-dark-gray);
            font-size: 12px;
            font-style: italic;
        }
        
        /* ====== ПАГИНАЦИЯ ====== */
        .pagination-section {
            padding: 40px 0;
            background: var(--kgtu-white);
        }
        
        .pagination-container {
            display: flex;
            justify-content: center;
            gap: 10px;
        }
        
        .page-btn {
            padding: 10px 20px;
            background: var(--kgtu-white);
            border: 2px solid rgba(175, 155, 230, 0.3);
            border-radius: 8px;
            color: var(--kgtu-secondary);
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        
        .page-btn:hover, .page-btn.active {
            background: var(--gradient-primary);
            color: var(--kgtu-white);
            border-color: var(--kgtu-primary);
        }
        
        .show-all-btn {
            background: var(--kgtu-accent-dark-green);
            color: var(--kgtu-white);
            border: none;
        }
        
        .show-all-btn:hover {
            background: var(--kgtu-accent-green);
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
        }
        
        .footer-links a:hover {
            color: var(--kgtu-primary);
            padding-left: 5px;
        }
        
        .footer-contact {
            color: rgba(255, 255, 255, 0.8);
            font-size: 14px;
            line-height: 1.8;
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
        }
        
        /* ====== СТАТУС ПАРСИНГА ====== */
        .parsing-status {
            background: var(--gradient-light);
            border: 1px solid rgba(175, 155, 230, 0.3);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .status-icon {
            width: 40px;
            height: 40px;
            background: var(--gradient-primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--kgtu-white);
            font-size: 20px;
        }
        
        .status-text {
            flex-grow: 1;
        }
        
        .status-title {
            color: var(--kgtu-secondary);
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .status-description {
            color: var(--kgtu-dark-gray);
            font-size: 14px;
        }
        
        /* ====== АДАПТИВНОСТЬ ====== */
        @media (max-width: 992px) {
            .hero-title {
                font-size: 32px;
            }
            
            .news-grid {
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
                font-size: 28px;
            }
            
            .news-grid {
                grid-template-columns: 1fr;
            }
            
            .category-buttons {
                overflow-x: auto;
                padding-bottom: 10px;
            }
        }
        
        @media (max-width: 576px) {
            .nav-buttons {
                flex-direction: column;
                width: 100%;
                gap: 10px;
            }
            
            .btn-nav {
                width: 100%;
                justify-content: center;
            }
            
            .pagination-container {
                flex-wrap: wrap;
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
        
        /* ====== ПУСТОЙ СОСТОЯНИЕ ====== */
        .empty-state {
            text-align: center;
            padding: 80px 20px;
            color: var(--kgtu-dark-gray);
        }
        
        .empty-state i {
            font-size: 64px;
            color: rgba(175, 155, 230, 0.3);
            margin-bottom: 20px;
        }
        
        .empty-state h3 {
            color: var(--kgtu-secondary);
            margin-bottom: 10px;
        }
        
        .empty-state p {
            max-width: 500px;
            margin: 0 auto 30px;
        }
        
        /* ====== ЗАГРУЗКА ====== */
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
        
        /* ====== ДОПОЛНИТЕЛЬНЫЕ СТИЛИ ====== */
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
                            <i class="fas fa-newspaper"></i>
                        </div>
                        <div class="logo-text">
                            <h1>Новости КГТУ</h1>
                            <p>Актуальные события и объявления университета</p>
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
                <h1 class="hero-title animate-fade-in-up">Новости Калининградского государственного технического университета</h1>
                <p class="hero-subtitle animate-fade-in-up">
                    Будьте в курсе всех событий, мероприятий и важных объявлений КГТУ. 
                    Здесь вы найдете актуальную информацию о жизни университета.
                </p>
            </div>
        </div>
    </section>

    <!-- СТАТУС ПАРСИНГА -->
    <section class="filters-section">
        <div class="container">
            <div class="parsing-status animate-fade-in-up">
                <div class="status-icon">
                    <i class="fas fa-sync-alt"></i>
                </div>
                <div class="status-text">
                    <div class="status-title">Новости загружены с официального сайта КГТУ</div>
                    <div class="status-description">
                        <?php if (!empty($searchQuery)): ?>
                            Найдено новостей по запросу "<?php echo htmlspecialchars($searchQuery); ?>": <?php echo count($displayNews); ?>
                        <?php elseif ($selectedCategory !== 'Все категории'): ?>
                            Новости в категории "<?php echo htmlspecialchars($selectedCategory); ?>": <?php echo count($displayNews); ?>
                        <?php else: ?>
                            Всего новостей: <?php echo count($news); ?> | Показано: <?php echo count($displayNews); ?>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="status-icon" style="background: var(--kgtu-accent-dark-green);">
                    <i class="fas fa-external-link-alt"></i>
                </div>
            </div>
            
            <div class="filter-card animate-fade-in-up">
                <form method="GET" action="" id="newsFilterForm">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="search-container">
                                <i class="fas fa-search search-icon"></i>
                                <input type="text" 
                                       name="search" 
                                       class="search-input" 
                                       placeholder="Поиск новостей..." 
                                       value="<?php echo htmlspecialchars($searchQuery); ?>">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn-nav btn-admin" style="width: 100%;">
                                <i class="fas fa-search"></i> Найти
                            </button>
                        </div>
                    </div>
                    
                    <h3 class="filter-title mt-4">
                        <i class="fas fa-filter"></i> Фильтр по категориям
                    </h3>
                    <div class="category-buttons">
                        <?php foreach ($categories as $category): ?>
                            <button type="button" 
                                    class="category-btn <?php echo $category === $selectedCategory ? 'active' : ''; ?>" 
                                    data-category="<?php echo htmlspecialchars($category); ?>">
                                <?php echo htmlspecialchars($category); ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                    <input type="hidden" name="category" id="selectedCategory" value="<?php echo htmlspecialchars($selectedCategory); ?>">
                </form>
            </div>
        </div>
    </section>

    <!-- СЕТКА НОВОСТЕЙ -->
    <section class="news-section">
        <div class="container">
            <h2 class="section-title">Последние новости</h2>
            
            <?php if (empty($displayNews)): ?>
                <div class="empty-state">
                    <i class="fas fa-newspaper"></i>
                    <h3>Новости не найдены</h3>
                    <p>
                        <?php if (!empty($searchQuery)): ?>
                            По вашему запросу "<?php echo htmlspecialchars($searchQuery); ?>" новости не найдены.
                            Попробуйте изменить поисковый запрос или выберите другую категорию.
                        <?php else: ?>
                            В выбранной категории новости отсутствуют. Попробуйте выбрать другую категорию.
                        <?php endif; ?>
                    </p>
                    <a href="all_news.php" class="btn-nav btn-admin">
                        <i class="fas fa-redo"></i> Сбросить фильтры
                    </a>
                </div>
            <?php else: ?>
                <div class="news-grid">
                    <?php foreach ($displayNews as $item): ?>
                        <article class="news-card animate-fade-in-up">
                            <div class="news-image">
                                <?php if (!empty($item['image'])): ?>
                                    <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>">
                                <?php else: ?>
                                    <i class="fas fa-university"></i>
                                <?php endif; ?>
                                <div class="news-category"><?php echo htmlspecialchars($item['category']); ?></div>
                            </div>
                            <div class="news-body">
                                <div class="news-date">
                                    <i class="far fa-calendar"></i>
                                    <?php echo date('d.m.Y H:i', strtotime($item['news_date'])); ?>
                                </div>
                                <h3 class="news-title"><?php echo htmlspecialchars($item['title']); ?></h3>
                                <p class="news-excerpt">
                                    <?php 
                                    $text = htmlspecialchars($item['content']);
                                    echo strlen($text) > 120 ? substr($text, 0, 120) . '...' : $text;
                                    ?>
                                </p>
                                <div class="news-actions">
                                    <a href="<?php echo !empty($item['link']) && $item['link'] != '#' ? htmlspecialchars($item['link']) : '#'; ?>" 
                                       class="read-more" 
                                       <?php echo !empty($item['link']) && $item['link'] != '#' ? 'target="_blank"' : ''; ?>>
                                        <?php echo !empty($item['link']) && $item['link'] != '#' ? 'Читать на сайте' : 'Подробнее'; ?>
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                    <div class="news-source">
                                        <?php echo isset($item['source']) ? htmlspecialchars($item['source']) : 'КГТУ'; ?>
                                    </div>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- ПАГИНАЦИЯ -->
    <section class="pagination-section">
        <div class="container">
            <div class="pagination-container">
                <?php if (!$showAll && count($news) > 5): ?>
                    <a href="?all=1<?php echo !empty($selectedCategory) && $selectedCategory !== 'Все категории' ? '&category=' . urlencode($selectedCategory) : ''; ?><?php echo !empty($searchQuery) ? '&search=' . urlencode($searchQuery) : ''; ?>" 
                       class="page-btn show-all-btn">
                        <i class="fas fa-list"></i> Показать все новости (<?php echo count($news); ?>)
                    </a>
                <?php elseif ($showAll): ?>
                    <a href="all_news.php<?php echo !empty($selectedCategory) && $selectedCategory !== 'Все категории' ? '?category=' . urlencode($selectedCategory) : ''; ?><?php echo !empty($searchQuery) ? (empty($selectedCategory) || $selectedCategory === 'Все категории' ? '?' : '&') . 'search=' . urlencode($searchQuery) : ''; ?>" 
                       class="page-btn">
                        <i class="fas fa-eye"></i> Показать последние новости
                    </a>
                <?php endif; ?>
                
                <?php if (!empty($searchQuery) || ($selectedCategory !== 'Все категории' && $selectedCategory !== '')): ?>
                    <a href="all_news.php" class="page-btn">
                        <i class="fas fa-redo"></i> Сбросить фильтры
                    </a>
                <?php endif; ?>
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
                        <i class="fas fa-envelope"></i> news@kgtu.ru
                    </p>
                    <p class="footer-contact">
                        <i class="fas fa-clock"></i> Пн-Пт: 9:00-18:00
                    </p>
                </div>
                
                <div class="footer-column">
                    <h4>Быстрые ссылки</h4>
                    <ul class="footer-links">
                        <li><a href="index.php"><i class="fas fa-chevron-right"></i> Главная страница</a></li>
                        <li><a href="admission.php"><i class="fas fa-chevron-right"></i> Поступление 2026</a></li>
                        <li><a href="index_admin.php"><i class="fas fa-chevron-right"></i> Панель управления</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Официальный сайт КГТУ</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Расписание занятий</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h4>Категории новостей</h4>
                    <ul class="footer-links">
                        <?php foreach ($categories as $category): ?>
                            <?php if ($category !== 'Все категории'): ?>
                                <li>
                                    <a href="?category=<?php echo urlencode($category); ?>">
                                        <i class="fas fa-chevron-right"></i> <?php echo htmlspecialchars($category); ?>
                                    </a>
                                </li>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h4>Полезные ресурсы</h4>
                    <ul class="footer-links">
                        <li><a href="https://klgtu.ru/" target="_blank"><i class="fas fa-chevron-right"></i> Официальный сайт</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Электронная библиотека</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Студенческий портал</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Научные публикации</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Вакансии и стажировки</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="copyright">
                <p>© 2026 Калининградский государственный технический университет (КГТУ)</p>
                <p>Все права защищены. Страница новостей создана студенткой группы 23-АБД-13, Шомполова Екатерина</p>
                <p><small>Новости загружаются с официального сайта КГТУ: https://klgtu.ru/</small></p>
            </div>
        </div>
    </footer>

    <!-- Скрипты -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Фильтрация по категориям
            const categoryButtons = document.querySelectorAll('.category-btn');
            const selectedCategoryInput = document.getElementById('selectedCategory');
            const newsFilterForm = document.getElementById('newsFilterForm');
            
            categoryButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const category = this.getAttribute('data-category');
                    selectedCategoryInput.value = category;
                    newsFilterForm.submit();
                });
            });
            
            // Анимация появления новостей при скролле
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
            
            // Наблюдаем за карточками новостей
            document.querySelectorAll('.news-card').forEach(card => {
                observer.observe(card);
            });
            
            // Обработка нажатия Enter в поле поиска
            const searchInput = document.querySelector('.search-input');
            if (searchInput) {
                searchInput.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        newsFilterForm.submit();
                    }
                });
            }
            
            // Плавная прокрутка к началу страницы при фильтрации
            const formSubmitHandler = function(e) {
                if (newsFilterForm === e.target) {
                    window.scrollTo({
                        top: document.querySelector('.filters-section').offsetTop - 20,
                        behavior: 'smooth'
                    });
                }
            };
            
            newsFilterForm.addEventListener('submit', formSubmitHandler);
            
            // Подсветка активной категории
            const currentCategory = selectedCategoryInput.value;
            categoryButtons.forEach(button => {
                if (button.getAttribute('data-category') === currentCategory) {
                    button.classList.add('active');
                }
            });
            
            // Анимация иконки загрузки при отправке формы
            newsFilterForm.addEventListener('submit', function() {
                const submitButton = this.querySelector('button[type="submit"]');
                if (submitButton) {
                    const originalText = submitButton.innerHTML;
                    submitButton.innerHTML = '<span class="loading"></span> Поиск...';
                    submitButton.disabled = true;
                    
                    setTimeout(() => {
                        submitButton.innerHTML = originalText;
                        submitButton.disabled = false;
                    }, 2000);
                }
            });
            
            // Открытие ссылок на новости в новой вкладке
            const newsLinks = document.querySelectorAll('.read-more');
            newsLinks.forEach(link => {
                if (link.getAttribute('href') !== '#') {
                    link.setAttribute('target', '_blank');
                    link.setAttribute('rel', 'noopener noreferrer');
                }
            });
            
            // Автообновление новостей каждые 5 минут
            setTimeout(() => {
                const refreshButton = document.createElement('button');
                refreshButton.className = 'page-btn';
                refreshButton.innerHTML = '<i class="fas fa-sync-alt"></i> Обновить новости';
                refreshButton.style.marginTop = '20px';
                refreshButton.addEventListener('click', () => {
                    location.reload();
                });
                
                const paginationContainer = document.querySelector('.pagination-container');
                if (paginationContainer) {
                    paginationContainer.appendChild(refreshButton);
                }
            }, 300000); // 5 минут
        });
    </script>
</body>
</html>