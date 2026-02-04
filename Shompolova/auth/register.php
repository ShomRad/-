<?php
session_start();

// Если уже авторизован — отправляем на главную
if (isset($_SESSION["user_id"]) && $_SESSION["user_id"] != 0) {
    header("Location: ../index_admin.php");
    exit();
}

require_once "../database/db.php";

// Проверка соединения с БД
if (!$connect) {
    die("Ошибка подключения к базе данных");
}

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $birth_date = $_POST["birth_date"];
    
    // Валидация данных
    if (empty($full_name) || empty($email) || empty($birth_date)) {
        $error = "Заполните все обязательные поля (ФИО, Email, Дата рождения)";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Введите корректный email адрес";
    } else {
        // Проверяем, нет ли уже такого абитуриента
        $check = mysqli_query($connect, 
            "SELECT applicant_id FROM applicants WHERE email = '$email'"
        );
        
        if (!$check) {
            $error = "Ошибка проверки email: " . mysqli_error($connect);
        } elseif (mysqli_num_rows($check) > 0) {
            $error = "Абитуриент с таким email уже зарегистрирован!";
        } else {
            // Регистрируем абитуриента
            $sql = "INSERT INTO applicants (full_name, birth_date, email, phone) 
                    VALUES ('$full_name', '$birth_date', '$email', '$phone')";
            
            if (mysqli_query($connect, $sql)) {
                $applicant_id = mysqli_insert_id($connect);
                
                // Создаем заявку для абитуриента (по умолчанию первая программа)
                $program_id = 1; // ID первой программы
                $apply_date = date('Y-m-d');
                
                $sql_app = "INSERT INTO applications (applicant_id, program_id, apply_date, status) 
                           VALUES ('$applicant_id', '$program_id', '$apply_date', 'submitted')";
                
                if (mysqli_query($connect, $sql_app)) {
                    $success = "Регистрация успешна! Вам создана заявка. Теперь вы можете войти в систему используя ваш email.";
                } else {
                    $error = "Заявка не создана: " . mysqli_error($connect);
                }
            } else {
                $error = "Ошибка регистрации: " . mysqli_error($connect);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../css/admin_style.css">
    <title>Регистрация абитуриента - КГТУ</title>

    <style>
        .register-container {
            width: 500px;
            margin: 60px auto;
            background: white;
            padding: 35px;
            border-radius: 12px;
            border: 1px solid #e0e0f0;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        }
        
        .register-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .register-header h3 {
            color: #4f4e68;
            margin: 0 0 10px 0;
        }
        
        .register-header p {
            color: #7d7ba5;
            font-size: 14px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 500;
            font-size: 14px;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 1px;
            border-radius: 8px;
            border: 1px solid #ddd;
            font-size: 15px;
            transition: 0.15s;
        }
        
        .form-control:focus {
            border-color: #b0c4ff;
            box-shadow: 0 0 0 0.2rem rgba(176, 196, 255, 0.25);
            outline: none;
        }
        
        .btn-register {
            background: #9add86b6;
            color: #388628;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 16px;
            width: 100%;
            cursor: pointer;
            transition: 0.15s;
            margin-top: 10px;
        }
        
        .btn-register:hover {
            background: #80d27f;
        }
        
        .error {
            background: #ffcccc;
            color: #8b1e1e;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #ffb6b6;
        }
        
        .success {
            background: #9add86b6;
            color: #388628;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #80d27f;
        }
        
        .register-links {
            text-align: center;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid #eee;
        }
        
        .register-links a {
            color: #667eea;
            text-decoration: none;
            font-size: 14px;
        }
        
        .register-links a:hover {
            text-decoration: underline;
        }
        
        .note {
            background: #f8f9fa;
            border: 1px dashed #dee2e6;
            border-radius: 8px;
            padding: 15px;
            margin-top: 20px;
            font-size: 13px;
            color: #6c757d;
        }
        
        .note strong {
            color: #495057;
        }
    </style>
</head>
<body>

<div class="register-container">
    <div class="register-header">
        <h3>Регистрация абитуриента</h3>
        <p>Заполните данные для подачи заявки в КГТУ</p>
    </div>

    <?php if ($error): ?>
    <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <?php if ($success): ?>
    <div class="success"><?php echo $success; ?></div>
    <?php endif; ?>

    <form action="" method="POST">
        <div class="form-group">
            <label for="full_name">ФИО *</label>
            <input type="text" id="full_name" name="full_name" class="form-control" 
                   value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>" 
                   required placeholder="Иванов Иван Иванович">
        </div>
        
        <div class="form-group">
            <label for="email">Email *</label>
            <input type="email" id="email" name="email" class="form-control" 
                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                   required placeholder="example@mail.ru">
        </div>
        
        <div class="form-group">
            <label for="birth_date">Дата рождения *</label>
            <input type="date" id="birth_date" name="birth_date" class="form-control" 
                   value="<?php echo isset($_POST['birth_date']) ? $_POST['birth_date'] : ''; ?>" 
                   required>
        </div>
        
        <div class="form-group">
            <label for="phone">Телефон</label>
            <input type="text" id="phone" name="phone" class="form-control" 
                   value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>" 
                   placeholder="+7 (900) 123-45-67">
        </div>
        
        <button type="submit" class="btn-register">Зарегистрироваться</button>
    </form>
    
    <div class="note">
        <strong>Важно:</strong> После регистрации вам будет создана заявка на поступление. 
        Для входа в систему используйте указанный email.
    </div>
    
    <div class="register-links">
        Уже есть аккаунт? <a href="login.php">Войти</a>
    </div>
</div>

</body>
</html>