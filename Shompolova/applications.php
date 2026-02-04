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
<title>Заявки абитуриентов</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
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

<!-- Main -->
<main>
    <h4>Заявки абитуриентов</h4>
    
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

$sql = "
SELECT 
    a.application_id,
    a.applicant_id,
    app.full_name AS applicant_name,
    a.program_id,
    pr.program_name AS program_name,
    a.apply_date,
    a.status
FROM applications a
JOIN applicants app ON a.applicant_id = app.applicant_id
JOIN programs pr ON a.program_id = pr.program_id
";

$res = mysqli_query($connect, $sql);

if (!$res) {
    die('SQL ERROR: ' . mysqli_error($connect));
}

// Массив статусов: английский => русский
$status_map = [
    'submitted' => 'Отправлено',
    'under_review' => 'Не рассмотрено',
    'accepted' => 'Принято',
    'rejected' => 'Отклонено'
];

echo "<table class='table table-hover align-middle'>";
echo "<thead>";
echo "<tr>";
echo "<th>№</th><th>Абитуриент</th><th>Программа</th><th>Дата подачи</th><th>Статус</th><th colspan='2'></th>";
echo "</tr>";
echo "</thead>";

while ($row = mysqli_fetch_assoc($res)) {
    echo "<tr>";
    echo "<form action='database/update/applications_update.php' method='POST'>";
    echo "<td><input size='1' class='form-control' name='application_id' type='text' value='{$row['application_id']}' readonly></td>";

    // Абитуриент (только ФИО)
    echo "<td>
            <input class='form-control' value='{$row['applicant_name']}' readonly>
            <input type='hidden' name='applicant_id' value='{$row['applicant_id']}'>
          </td>";

    // Программа (только название)
    echo "<td>
            <input class='form-control' value='{$row['program_name']}' readonly>
            <input type='hidden' name='program_id' value='{$row['program_id']}'>
          </td>";

    echo "<td><input class='form-control' type='date' name='apply_date' value='{$row['apply_date']}'></td>";

    // Статус на русском, значение сохраняется английским
    echo "<td>
            <select class='form-select' name='status'>";
    foreach ($status_map as $eng => $rus) {
        $selected = ($row['status'] == $eng) ? "selected" : "";
        echo "<option value='{$eng}' {$selected}>{$rus}</option>";
    }
    echo "</select>
          </td>";

    echo "<td><button class='btn btn-edit btn-sm' type='submit'>Изменить</button></td>";
    echo "</form>";

    // Проверяем права на удаление
    if (isTabAccessible('applications')) {
        echo "<td><a class='btn btn-delete btn-sm' href='database/delete/applications_delete.php?application_id={$row['application_id']}'>Удалить</a></td>";
    } else {
        echo "<td><button class='btn btn-delete btn-sm' disabled title='Недостаточно прав'>Удалить</button></td>";
    }
    echo "</tr>";
}
echo "</table>";
?>

<?php if (isTabAccessible('applications')): ?>
<button class="btn btn-add mt-3" data-bs-toggle="modal" data-bs-target="#InsertModal">Добавить заявку</button>
<?php else: ?>
<button class="btn btn-add mt-3" disabled title="Недостаточно прав">Добавить заявку</button>
<?php endif; ?>
</main>

<!-- Модальное окно -->
<div class="modal fade" id="InsertModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Добавить заявку абитуриента</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST" action="database/insert/applications_insert.php">
                <div class="modal-body">

                    <h6 class="mb-3 fw-bold text-primary">Данные абитуриента</h6>

                    <div class="form-floating mb-3">
                        <input type="text" name="full_name" class="form-control" required>
                        <label>ФИО абитуриента</label>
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

                    <hr>

                    <h6 class="mb-3 fw-bold text-primary">Заявка</h6>

                    <div class="form-floating mb-3">
                        <select class="form-select" name="program_id" required>
                            <?php
                            $res = mysqli_query($connect, "SELECT program_id, program_name FROM programs");
                            while ($program = mysqli_fetch_assoc($res)) {
                                echo "<option value='{$program['program_id']}'>{$program['program_name']}</option>";
                            }
                            ?>
                        </select>
                        <label>Выберите программу</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input type="date" name="apply_date" class="form-control" required>
                        <label>Дата подачи заявки</label>
                    </div>

                    <div class="form-floating">
                        <select class="form-select" name="status">
                            <?php
                            foreach ($status_map as $eng => $rus) {
                                echo "<option value='{$eng}'>{$rus}</option>";
                            }
                            ?>
                        </select>
                        <label>Статус</label>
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