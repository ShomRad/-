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
<title>Результаты экзаменов</title>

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
    <h4>Результаты экзаменов</h4>
    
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
    // Измененный SQL с JOIN для получения ФИО абитуриента и названия экзамена
    $res = mysqli_query($connect, "
        SELECT er.result_id, a.full_name AS applicant_name, e.exam_name, er.score, er.attempt_number
        FROM exam_results er
        LEFT JOIN applicants a ON er.applicant_id = a.applicant_id
        LEFT JOIN exams e ON er.exam_id = e.exam_id
    ");

    if($res) {
        echo "<table class='table table-hover align-middle'>";
        echo "<thead>";
        echo "<tr>";
        echo "<th>№</th><th>ФИО абитуриента</th><th>Экзамен</th><th>Балл</th><th>Попытка</th><th colspan='2'></th>";
        echo "</tr>";
        echo "</thead>";

        while ($row = mysqli_fetch_assoc($res)) {
            echo "<tr>";
            echo "<form action='database/update/exam_results_update.php' method='POST'>";
            echo "<td><input size='1' class='form-control' name='result_id' type='text' value='{$row['result_id']}' readonly></td>";
            echo "<td><input size='10' class='form-control' name='applicant_name' type='text' value='{$row['applicant_name']}' readonly></td>";
            echo "<td><input size='10' class='form-control' name='exam_name' type='text' value='{$row['exam_name']}' readonly></td>";
            echo "<td><input size='1' class='form-control' name='score' type='text' value='{$row['score']}'></td>";
            echo "<td><input size='1' class='form-control' name='attempt_number' type='text' value='{$row['attempt_number']}'></td>";
            echo "<td><input type='submit' class='btn btn-edit btn-sm' value='Изменить'></td>";
            echo "</form>";
            echo "<td><a class='btn btn-delete btn-sm' href='database/delete/exam_results_delete.php?result_id={$row['result_id']}'>Удалить</a></td>";
            echo "</tr>";
        }

        echo "</table>";
    } else {
        echo "<p>Ошибка SQL: ".mysqli_error($connect)."</p>";
    }
    ?>

    <button class="btn btn-add mt-3" data-bs-toggle="modal" data-bs-target="#InsertModal">Добавить результат</button>
</main>

<!-- Модальное окно для добавления результата -->
<div class="modal fade" id="InsertModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Добавить результат экзамена</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST" action="database/insert/exam_results_insert.php">
                <div class="modal-body">
                    <div class="form-floating mb-3">
                        <select name="applicant_id" class="form-control" required>
                            <?php
                            $applicants_res = mysqli_query($connect, "SELECT * FROM applicants");
                            while($applicant = mysqli_fetch_assoc($applicants_res)) {
                                echo "<option value='{$applicant['applicant_id']}'>{$applicant['full_name']}</option>";
                            }
                            ?>
                        </select>
                        <label>Абитуриент</label>
                    </div>
                    <div class="form-floating mb-3">
                        <select name="exam_id" class="form-control" required>
                            <?php
                            $exams_res = mysqli_query($connect, "SELECT * FROM exams");
                            while($exam = mysqli_fetch_assoc($exams_res)) {
                                echo "<option value='{$exam['exam_id']}'>{$exam['exam_name']}</option>";
                            }
                            ?>
                        </select>
                        <label>Экзамен</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" name="score" class="form-control" required>
                        <label>Балл</label>
                    </div>
                    <div class="form-floating">
                        <input type="text" name="attempt_number" class="form-control">
                        <label>Попытка</label>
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