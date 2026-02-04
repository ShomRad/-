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
<title>Программы</title>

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
    <h4>Образовательные программы</h4>
    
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
    $res = mysqli_query($connect, "SELECT programs.*, specialties.specialty_name 
                                   FROM programs 
                                   LEFT JOIN specialties ON programs.specialty_id = specialties.specialty_id");
    if($res) {
        echo "<table class='table table-hover align-middle'>";
        echo "<thead>";
        echo "<tr>";
        echo "<th>№</th><th>Название программы</th><th>Специальность</th><th>Срок обучения (лет)</th><th colspan='2'></th>";
        echo "</tr>";
        echo "</thead>";

        while ($row = mysqli_fetch_assoc($res)) {
            echo "<tr>";
            echo "<form action='database/update/programs_update.php' method='POST'>";
            echo "<td><input size='1' class='form-control' name='program_id' type='text' value='{$row['program_id']}' readonly></td>";
            echo "<td><input size='1' class='form-control' name='program_name' type='text' value='{$row['program_name']}'></td>";
            echo "<td>
                    <select class='form-control' name='specialty_id'>";
                    $specialties_res = mysqli_query($connect, "SELECT * FROM specialties");
                    while($specialty = mysqli_fetch_assoc($specialties_res)) {
                        $selected = ($specialty['specialty_id'] == $row['specialty_id']) ? "selected" : "";
                        echo "<option value='{$specialty['specialty_id']}' $selected>{$specialty['specialty_name']}</option>";
                    }
            echo "</select></td>";
            echo "<td><input size='1' class='form-control' name='duration_years' type='number' value='{$row['duration_years']}'></td>";
            echo "<td><input size='1' type='submit' class='btn btn-edit btn-sm' value='Изменить'></td>";
            echo "</form>";
            echo "<td><a class='btn btn-delete btn-sm' href='database/delete/programs_delete.php?program_id={$row['program_id']}'>Удалить</a></td>";
            echo "</tr>";
        }

        echo "</table>";
    } else {
        echo "<p>Ошибка SQL: ".mysqli_error($connect)."</p>";
    }
    ?>

    <button class="btn btn-add mt-3" data-bs-toggle="modal" data-bs-target="#InsertModal">Добавить программу</button>
</main>

<!-- Модальное окно для добавления программы -->
<div class="modal fade" id="InsertModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Добавить программу</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST" action="database/insert/programs_insert.php">
                <div class="modal-body">
                    <div class="form-floating mb-3">
                        <input type="text" name="program_name" class="form-control" required>
                        <label>Название программы</label>
                    </div>
                    <div class="form-floating mb-3">
                        <select class="form-control" name="specialty_id" required>
                            <option value="">Выберите специальность</option>
                            <?php
                            $specialties_res = mysqli_query($connect, "SELECT * FROM specialties");
                            while($specialty = mysqli_fetch_assoc($specialties_res)) {
                                echo "<option value='{$specialty['specialty_id']}'>{$specialty['specialty_name']}</option>";
                            }
                            ?>
                        </select>
                        <label>Специальность</label>
                    </div>
                    <div class="form-floating">
                        <input type="number" name="duration_years" class="form-control" min="1" max="6" value="4">
                        <label>Срок обучения (лет)</label>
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