<?php
session_start();
include("database/db.php");
include("check_access.php");

// Проверяем доступ к странице
checkPageAccess();
?>
<!doctype html>
<html lang="ru">

<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Абитуриенты КГТУ</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Общий CSS -->
<link rel="stylesheet" href="css/admin_style.css">
</head>

<body>

<!-- Sidebar -->
<nav class="sidebar">
    <ul class="nav flex-column">
        <li class="nav-item"><a class="<?php echo getTabClass('index_admin'); ?>" href="index_admin.php">Главная страница</a></li>
        
        <?php if (canAccessAnyReference()): ?>
        <div class="sidebar-heading">Справочники</div>
        
        <?php if (isTabAccessible('applicants')): ?>
        <li class="nav-item"><a class="<?php echo getTabClass('applicants'); ?>" href="applicants.php">Абитуриенты</a></li>
        <?php endif; ?>
        
        <?php if (isTabAccessible('applications')): ?>
        <li class="nav-item"><a class="<?php echo getTabClass('applications'); ?>" href="applications.php">Заявки абитуриентов</a></li>
        <?php endif; ?>
        
        <?php if (isTabAccessible('employees')): ?>
        <li class="nav-item"><a class="<?php echo getTabClass('employees'); ?>" href="employees.php">Сотрудники</a></li>
        <?php endif; ?>
        
        <?php if (isTabAccessible('exams')): ?>
        <li class="nav-item"><a class="<?php echo getTabClass('exams'); ?>" href="exams.php">Экзамены</a></li>
        <?php endif; ?>
        
        <?php if (isTabAccessible('exam_results')): ?>
        <li class="nav-item"><a class="<?php echo getTabClass('exam_results'); ?>" href="exam_results.php">Результаты</a></li>
        <?php endif; ?>
        
        <?php if (isTabAccessible('faculties')): ?>
        <li class="nav-item"><a class="<?php echo getTabClass('faculties'); ?>" href="faculties.php">Факультеты</a></li>
        <?php endif; ?>
        
        <?php if (isTabAccessible('orders')): ?>
        <li class="nav-item"><a class="<?php echo getTabClass('orders'); ?>" href="orders.php">Приказы</a></li>
        <?php endif; ?>
        
        <?php if (isTabAccessible('programs')): ?>
        <li class="nav-item"><a class="<?php echo getTabClass('programs'); ?>" href="programs.php">Программы</a></li>
        <?php endif; ?>
        
        <?php if (isTabAccessible('roles')): ?>
        <li class="nav-item"><a class="<?php echo getTabClass('roles'); ?>" href="roles.php">Роли</a></li>
        <?php endif; ?>
        
        <?php if (isTabAccessible('specialties')): ?>
        <li class="nav-item"><a class="<?php echo getTabClass('specialties'); ?>" href="specialties.php">Специальности</a></li>
        <?php endif; ?>
        
        <?php if (isTabAccessible('University')): ?>
        <li class="nav-item"><a class="<?php echo getTabClass('University'); ?>" href="University.php">Университет КГТУ</a></li>
        <?php endif; ?>
        
        <li class="nav-item"><a class="nav-link" href="all_news.php"></a></li>
        <?php endif; ?>
    </ul>
    
    <!-- Блок авторизации -->
    <div class="sidebar-footer">
        <div class="auth-buttons">
            <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] != 0): ?>
                <div class="user-info">
                    <strong><?php echo htmlspecialchars($_SESSION['full_name']); ?></strong><br>
                    <small>
                        <?php 
                        // Переводим роли на русский язык
                        $role = $_SESSION['user_role'] ?? 'Роль';
                        
                        if ($role == 'applicant') {
                            echo 'Заявитель';
                        } elseif ($role == 'Администратор' || $role == 'admin') {
                            echo 'Администратор';
                        } elseif ($role == 'Менеджер' || $role == 'manager') {
                            echo 'Менеджер';
                        } elseif ($role == 'Секретарь по приёму' || $role == 'employee') {
                            echo 'Секретарь по приёму';
                        } elseif ($role == 'Гость' || $role == 'guest') {
                            echo 'Гость';
                        } else {
                            echo htmlspecialchars($role);
                        }
                        ?>
                    </small>
                </div>
                <a href="auth/logout.php" class="btn-logout">Выйти</a>
                <a href="index.php" class="btn-home">На главную</a>
            <?php else: ?>
                <a href="auth/login.php" class="btn-login">Войти</a>
                <a href="auth/register.php" class="btn-login">Регистрация</a>
                <a href="auth/guest.php" class="btn-guest">Гость</a>
                <a href="index.php" class="btn-home">На главную</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- Основной контент -->
<main>
    <h4>Абитуриенты КГТУ</h4>
    
    <?php
    // Показываем сообщения об успехе/ошибке
    if (isset($_GET['success'])) {
        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">';
        echo htmlspecialchars($_GET['success']);
        echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
        echo '</div>';
    }
    
    if (isset($_GET['error'])) {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">';
        echo htmlspecialchars($_GET['error']);
        echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
        echo '</div>';
    }
    ?>

    <?php
    // Получаем список абитуриентов с ФИО сотрудника
    $res = mysqli_query($connect, "
        SELECT a.*, e.full_name AS employee_name 
        FROM applicants a 
        LEFT JOIN employees e ON a.employee_id = e.employee_id
    ");

    echo "<div class='table-container'>";
    echo "<table class='table table-hover align-middle'>";
    echo "<thead>";
    echo "<tr>";
    echo "<th>№</th><th>ФИО</th><th>Дата рождения</th><th>Email</th><th>Телефон</th><th>Секретарь приёма</th><th colspan='2'>Действия</th>";
    echo "</tr>";
    echo "</thead>";

    while ($row = mysqli_fetch_assoc($res)) {
        echo "<tr>";
        echo "<form action='database/update/applicants_update.php' method='POST'>";
        echo "<td><input size='1' class='form-control' name='applicant_id' type='text' value='{$row['applicant_id']}' readonly></td>";
        echo "<td><input size='25' class='form-control' name='full_name' type='text' value='{$row['full_name']}'></td>";
        echo "<td><input size='12' class='form-control' name='birth_date' type='date' value='{$row['birth_date']}'></td>";
        echo "<td><input size='18' class='form-control' name='email' type='email' value='{$row['email']}'></td>";
        echo "<td><input size='18' class='form-control' name='phone' type='text' value='{$row['phone']}'></td>";

        // Сотрудник: выводим select с ФИО
        echo "<td>";
        echo "<select class='form-select' name='employee_id'>";
        echo "<option value=''>Не назначен</option>";
        $res_employees = mysqli_query($connect, "SELECT employee_id, full_name FROM employees");
        while ($emp = mysqli_fetch_assoc($res_employees)) {
            $selected = ($emp['employee_id'] == $row['employee_id']) ? "selected" : "";
            echo "<option value='{$emp['employee_id']}' $selected>{$emp['full_name']}</option>";
        }
        echo "</select>";
        echo "</td>";

        echo "<td><input type='submit' class='btn btn-edit btn-sm' value='Изменить'></td>";
        echo "</form>";
        
        // Проверяем права на удаление
        if (isTabAccessible('applicants')) {
            echo "<td><a class='btn btn-delete btn-sm' href='database/delete/applicants_delete.php?applicant_id={$row['applicant_id']}'>Удалить</a></td>";
        } else {
            echo "<td><button class='btn btn-delete btn-sm' disabled title='Недостаточно прав'>Удалить</button></td>";
        }
        echo "</tr>";
    }
    echo "</table>";
    echo "</div>";
    ?>

    <?php if (isTabAccessible('applicants')): ?>
    <button class="btn btn-add mt-3" data-bs-toggle="modal" data-bs-target="#InsertModal">Добавить абитуриента</button>
    <?php else: ?>
    <button class="btn btn-add mt-3" disabled title="Недостаточно прав">Добавить абитуриента</button>
    <?php endif; ?>
</main>

<!-- Модальное окно -->
<div class="modal fade" id="InsertModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Добавить абитуриента</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST" action="database/insert/applicants_insert.php">
                <div class="modal-body">
                    <div class="form-floating mb-3">
                        <input type="text" name="full_name" class="form-control" required>
                        <label>ФИО</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="date" name="birth_date" class="form-control" required>
                        <label>Дата рождения</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="email" name="email" class="form-control">
                        <label>Email</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" name="phone" class="form-control">
                        <label>Телефон</label>
                    </div>
                    <div class="form-floating">
                        <select class="form-select" name="employee_id">
                            <option value="">Выберите секретаря приёма документов</option>
                            <?php
                            $res_employees = mysqli_query($connect, "SELECT employee_id, full_name FROM employees");
                            while ($emp = mysqli_fetch_assoc($res_employees)) {
                                echo "<option value='{$emp['employee_id']}'>{$emp['full_name']}</option>";
                            }
                            ?>
                        </select>
                        <label>Секретарь по приёму</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
                    <button type="submit" class="btn btn-add">Добавить</button>
                </div>
            </form>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>