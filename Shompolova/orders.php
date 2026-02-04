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
<title>Приказы</title>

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
    <h4>Приказы о зачислении/отчислении</h4>
    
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
    $res = mysqli_query($connect, "SELECT orders.*, applicants.full_name 
                                   FROM orders 
                                   LEFT JOIN applicants ON orders.applicant_id = applicants.applicant_id");
    if($res) {
        echo "<table class='table table-hover align-middle'>";
        echo "<thead>";
        echo "<tr>";
        echo "<th>№</th><th>Абитуриент</th><th>Тип приказа</th><th>Дата приказа</th><th>Номер документа</th><th>Описание</th><th colspan='2'></th>";
        echo "</tr>";
        echo "</thead>";

        while ($row = mysqli_fetch_assoc($res)) {
            echo "<tr>";
            echo "<form action='database/update/orders_update.php' method='POST'>";
            echo "<td><input class='form-control' name='order_id' type='text' value='{$row['order_id']}' readonly></td>";
            echo "<td>
                    <select class='form-control' name='applicant_id'>";
                    $applicants_res = mysqli_query($connect, "SELECT * FROM applicants");
                    while($applicant = mysqli_fetch_assoc($applicants_res)) {
                        $selected = ($applicant['applicant_id'] == $row['applicant_id']) ? "selected" : "";
                        echo "<option value='{$applicant['applicant_id']}' $selected>{$applicant['full_name']}</option>";
                    }
            echo "</select></td>";
            echo "<td>
                    <select class='form-control' name='order_type'>
                        <option value='enrollment' ".($row['order_type']=='enrollment'?'selected':'').">Зачисление</option>
                        <option value='expulsion' ".($row['order_type']=='expulsion'?'selected':'').">Отчисление</option>
                    </select>
                  </td>";
            echo "<td><input class='form-control' name='order_date' type='date' value='{$row['order_date']}'></td>";
            echo "<td><input class='form-control' name='document_number' type='text' value='{$row['document_number']}'></td>";
            echo "<td><textarea class='form-control' name='description'>{$row['description']}</textarea></td>";
            echo "<td><input type='submit' class='btn btn-edit btn-sm' value='Изменить'></td>";
            echo "</form>";
            echo "<td><a class='btn btn-delete btn-sm' href='database/delete/orders_delete.php?order_id={$row['order_id']}'>Удалить</a></td>";
            echo "</tr>";
        }

        echo "</table>";
    } else {
        echo "<p>Ошибка SQL: ".mysqli_error($connect)."</p>";
    }
    ?>

    <button class="btn btn-add mt-3" data-bs-toggle="modal" data-bs-target="#InsertModal">Добавить приказ</button>
</main>

<!-- Модальное окно для добавления приказа -->
<div class="modal fade" id="InsertModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Добавить приказ</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST" action="database/insert/orders_insert.php">
                <div class="modal-body">
                    <div class="form-floating mb-3">
                        <select class="form-control" name="applicant_id" required>
                            <option value="">Выберите абитуриента</option>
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
                        <select class="form-control" name="order_type" required>
                            <option value="enrollment">Зачисление</option>
                            <option value="expulsion">Отчисление</option>
                        </select>
                        <label>Тип приказа</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="date" name="order_date" class="form-control" required>
                        <label>Дата приказа</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" name="document_number" class="form-control">
                        <label>Номер документа</label>
                    </div>
                    <div class="form-floating">
                        <textarea name="description" class="form-control" style="height: 100px"></textarea>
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