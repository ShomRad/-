<?php
// check_access.php
// Централизованное управление доступом к вкладкам по ролям

// Проверяем, что скрипт вызывается в контексте существующей сессии
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Функция для проверки, доступна ли вкладка для текущего пользователя
function isTabAccessible($pageName) {
    if (!isset($_SESSION['user_role'])) {
        return false;
    }
    
    $userRole = $_SESSION['user_role'];
    
    // ================================================
    // СУПЕР-АДМИНИСТРАТОР: доступ ко всему
    // ================================================
    if ($userRole == 'Супер-Администратор') {
        return true;
    }
    
    // Определяем доступные вкладки для каждой роли
    $accessibleTabs = getAccessibleTabs($userRole);
    
    // Проверяем, есть ли текущая страница в списке доступных
    return in_array($pageName, $accessibleTabs);
}

// Функция для получения списка доступных вкладок по роли
function getAccessibleTabs($role) {
    $tabs = [];
    
    switch ($role) {
        case 'Супер-Администратор':
            $tabs = [
                'index_admin', 'applicants', 'applications', 'employees', 
                'exams', 'exam_results', 'faculties', 'orders', 'programs', 
                'roles', 'specialties', 'University', 'admission', 'index',
                'all_news'
            ];
            break;
            
        case 'Администратор':
        case 'admin':
            $tabs = [
                'index_admin', 'applicants', 'applications', 'employees', 
                'exams', 'exam_results', 'faculties', 'orders', 'programs', 
                'roles', 'specialties', 'University', 'all_news'
            ];
            break;
            
        case 'Менеджер':
        case 'manager':
            $tabs = [
                'index_admin', 'applicants', 'applications', 'orders', 'all_news'
            ];
            break;
            
        case 'Секретарь по приёму':
        case 'Сотрудник':
        case 'employee':
            $tabs = [
                'index_admin', 'exams', 'exam_results', 'programs', 'all_news'
            ];
            break;

        case 'Заявитель':    
        case 'applicant':
            $tabs = [
                'index_admin', 'applications', 'exams', 'exam_results', 
                'faculties', 'orders', 'programs', 'specialties', 'University',
                'all_news'
            ];
            break;
           
        case 'Гость': 
        case 'guest':
        default:
            $tabs = [
                'index_admin', 'exams', 'faculties', 'orders', 
                'programs', 'specialties', 'University', 'all_news',
                'index', 'admission'
            ];
            break;
    }
    
    return $tabs;
}

// Функция для проверки доступа к текущей странице
function checkPageAccess() {
    $currentPage = basename($_SERVER['PHP_SELF'], '.php');
    
    // Страницы, доступные всем (включая неавторизованных)
    $publicPages = ['index', 'login', 'register', 'guest', 'admission', 'all_news'];
    
    if (in_array($currentPage, $publicPages)) {
        return true;
    }
    
    // Для всех остальных страниц проверяем авторизацию и права
    if (!isset($_SESSION['user_id'])) {
        header("Location: auth/login.php");
        exit();
    }
    
    if (!isTabAccessible($currentPage)) {
        die("
            <div style='
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                background: linear-gradient(135deg, #0A2463 0%, #2C3E8C 100%);
                color: white;
                font-family: Arial, sans-serif;
            '>
                <div style='
                    text-align: center;
                    padding: 40px;
                    background: rgba(255,255,255,0.1);
                    border-radius: 15px;
                    backdrop-filter: blur(10px);
                '>
                    <h1 style='color: #CC3333; margin-bottom: 20px;'>
                        <i class='fas fa-ban'></i> Доступ запрещен
                    </h1>
                    <p style='font-size: 18px; margin-bottom: 30px;'>
                        У вас недостаточно прав для просмотра этой страницы.
                    </p>
                    <a href='index.php' style='
                        background: #CC3333;
                        color: white;
                        padding: 12px 30px;
                        text-decoration: none;
                        border-radius: 8px;
                        font-weight: bold;
                        transition: all 0.3s ease;
                    '>
                        Вернуться на главную
                    </a>
                </div>
            </div>
        ");
    }
    
    return true;
}

// Функция для получения активного класса вкладки
function getTabClass($pageName) {
    $currentPage = basename($_SERVER['PHP_SELF'], '.php');
    
    if ($pageName === $currentPage) {
        return 'nav-link active';
    } else {
        return 'nav-link';
    }
}

// Функция для проверки, имеет ли пользователь доступ к любой странице справочников
function canAccessAnyReference() {
    if (!isset($_SESSION['user_role'])) {
        return false;
    }
    
    $referencePages = ['applicants', 'applications', 'employees', 'exams', 'exam_results', 
                      'faculties', 'orders', 'programs', 'roles', 'specialties', 'University'];
    
    foreach ($referencePages as $page) {
        if (isTabAccessible($page)) {
            return true;
        }
    }
    
    return false;
}