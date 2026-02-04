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
<title>Сотрудники</title>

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
    <h4>Сотрудники КГТУ</h4>
    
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
    $res = mysqli_query($connect, "SELECT employees.*, roles.role_name FROM employees 
                                   LEFT JOIN roles ON employees.role_id = roles.role_id");
    if($res) {
        echo "<table class='table table-hover align-middle'>";
        echo "<thead>";
        echo "<tr>";
        echo "<th>№</th><th>Логин</th><th>Пароль</th><th>ФИО</th><th>Роль</th><th>Должность</th><th>Телефон</th><th>Email</th><th colspan='2'></th>";
        echo "</tr>";
        echo "</thead>";

        while ($row = mysqli_fetch_assoc($res)) {
            echo "<tr>";
            echo "<form action='database/update/employees_update.php' method='POST'>";
            echo "<td><input size='1' class='form-control' name='employee_id' type='text' value='{$row['employee_id']}' readonly></td>";
            echo "<td><input size='7' class='form-control' name='login' type='text' value='{$row['login']}'></td>";
            // Скрываем пароль
            echo "<td><input size='1' class='form-control' name='password' type='password' value='' placeholder='Новый пароль'></td>";
            echo "<td><input size='27' class='form-control' name='full_name' type='text' value='{$row['full_name']}'></td>";
            echo "<td>
                    <select class='form-control' name='role_id'>";
                    $roles_res = mysqli_query($connect, "SELECT * FROM roles");
                    while($role = mysqli_fetch_assoc($roles_res)) {
                        $selected = ($role['role_id'] == $row['role_id']) ? "selected" : "";
                        echo "<option value='{$role['role_id']}' $selected>{$role['role_name']}</option>";
                    }
            echo "</select></td>";
            echo "<td><input size='20' class='form-control' name='position' type='text' value='{$row['position']}'></td>";
            echo "<td><input size='15' class='form-control' name='phone' type='text' value='{$row['phone']}'></td>";
            echo "<td><input size='15' class='form-control' name='email' type='text' value='{$row['email']}'></td>";
            echo "<td><input type='submit' class='btn btn-edit btn-sm' value='Изменить'></td>";
            echo "</form>";
            
            // Проверяем права на удаление
            if (isTabAccessible('employees') && $_SESSION['user_id'] != $row['employee_id']) {
                echo "<td><a class='btn btn-delete btn-sm' href='database/delete/employees_delete.php?employee_id={$row['employee_id']}'>Удалить</a></td>";
            } else {
                echo "<td><button class='btn btn-delete btn-sm' disabled title='Недостаточно прав или нельзя удалить себя'>Удалить</button></td>";
            }
            echo "</tr>";
        }

        echo "</table>";
    } else {
        echo "<p>Ошибка SQL: ".mysqli_error($connect)."</p>";
    }
    ?>

    <?php if (isTabAccessible('employees')): ?>
    <button class="btn btn-add mt-3" data-bs-toggle="modal" data-bs-target="#InsertModal">Добавить сотрудника</button>
    <?php else: ?>
    <button class="btn btn-add mt-3" disabled title="Недостаточно прав">Добавить сотрудника</button>
    <?php endif; ?>
</main>

<!-- Модальное окно для добавления сотрудника -->
<div class="modal fade" id="InsertModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Добавить сотрудника</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST" action="database/insert/employees_insert.php">
                <div class="modal-body">
                    <div class="form-floating mb-3">
                        <input type="text" name="login" class="form-control" required>
                        <label>Логин</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="password" name="password" class="form-control" required>
                        <label>Пароль</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" name="full_name" class="form-control" required>
                        <label>ФИО</label>
                    </div>
                    <div class="form-floating mb-3">
                        <select class="form-control" name="role_id" required>
                            <?php
                            $roles_res = mysqli_query($connect, "SELECT * FROM roles");
                            while($role = mysqli_fetch_assoc($roles_res)) {
                                echo "<option value='{$role['role_id']}'>{$role['role_name']}</option>";
                            }
                            ?>
                        </select>
                        <label>Роль</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" name="position" class="form-control">
                        <label>Должность</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" name="phone" class="form-control">
                        <label>Телефон</label>
                    </div>
                    <div class="form-floating">
                        <input type="text" name="email" class="form-control">
                        <label>Email</label>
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