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
<title>Специальности</title>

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
    <h4>Специальности факультетов</h4>
    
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
    $res = mysqli_query($connect, "
        SELECT s.specialty_id, s.specialty_name, s.description, s.faculty_id, f.faculty_name 
        FROM specialties s 
        JOIN faculties f ON s.faculty_id = f.faculty_id
        ORDER BY s.specialty_id ASC
    ");

    if($res) {
        echo "<table class='table table-hover align-middle'>";
        echo "<thead>";
        echo "<tr>";
        echo "<th>№</th><th>Название специальности</th><th>Факультет</th><th>Описание</th><th colspan='2'></th>";
        echo "</tr>";
        echo "</thead>";

        while ($row = mysqli_fetch_assoc($res)) {
            echo "<tr>";
            echo "<form action='database/update/specialties_update.php' method='POST'>";
            echo "<td><input size='1' class='form-control' name='specialty_id' type='text' value='{$row['specialty_id']}' readonly></td>";
            echo "<td><input size='10' class='form-control' name='specialty_name' type='text' value='{$row['specialty_name']}'></td>";
            echo "<td>
                    <select class='form-control' name='faculty_id' required>
                        <option value='{$row['faculty_id']}' selected>{$row['faculty_name']}</option>";

            // Получаем список факультетов для выбора
            $faculties = mysqli_query($connect, "SELECT * FROM faculties WHERE faculty_id != {$row['faculty_id']}");
            while($fac = mysqli_fetch_assoc($faculties)) {
                echo "<option value='{$fac['faculty_id']}'>{$fac['faculty_name']}</option>";
            }
            echo "</select></td>";

            echo "<td><input size='25' class='form-control' name='description' type='text' value='{$row['description']}'></td>";
            echo "<td><input type='submit' class='btn btn-edit' value='Изменить'></td>";
            echo "</form>";
            echo "<td><a class='btn btn-delete' href='database/delete/specialties_delete.php?specialty_id={$row['specialty_id']}'>Удалить</a></td>";
            echo "</tr>";
        }

        echo "</table>";
    } else {
        echo "<p>Ошибка SQL: ".mysqli_error($connect)."</p>";
    }
    ?>

    <button class="btn btn-add mt-3" data-bs-toggle="modal" data-bs-target="#InsertModal">Добавить специальность</button>
</main>

<!-- Модальное окно для добавления специальности -->
<div class="modal fade" id="InsertModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Добавить специальность</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST" action="database/insert/specialties_insert.php">
                <div class="modal-body">
                    <div class="form-floating mb-3">
                        <input type="text" name="specialty_name" class="form-control" required>
                        <label>Название специальности</label>
                    </div>
                    <div class="form-floating mb-3">
                        <select name="faculty_id" class="form-control" required>
                            <option value="">Выберите факультет</option>
                            <?php
                            $faculties = mysqli_query($connect, "SELECT * FROM faculties ORDER BY faculty_id ASC");
                            while($fac = mysqli_fetch_assoc($faculties)) {
                                echo "<option value='{$fac['faculty_id']}'>{$fac['faculty_name']}</option>";
                            }
                            ?>
                        </select>
                        <label>Факультет</label>
                    </div>
                    <div class="form-floating">
                        <input type="text" name="description" class="form-control">
                        <label>Описание</label>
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