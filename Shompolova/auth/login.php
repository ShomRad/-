<?php
session_start();
// Если уже авторизован — отправляем на главную
if (isset($_SESSION["user_id"]) && $_SESSION["user_id"] != 0) {
    header("Location: ../index_admin.php");
    exit();
}
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Вход в систему - КГТУ</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/admin_style.css">
    
    <style>
        body {
            background: #f8f8ff;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        
        .login-container {
            width: 100%;
            max-width: 450px;
            padding: 20px;
        }
        
        .login-card {
            background: white;
            border-radius: 12px;
            border: 1px solid #e0e0f0;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        
        .login-header {
            background: #eeedfa;
            color: #4f4e68;
            padding: 25px 20px;
            text-align: center;
            border-bottom: 1px solid #dad7f2;
        }
        
        .login-header h3 {
            margin: 0;
            font-weight: 600;
            font-size: 24px;
        }
        
        .login-header p {
            margin: 10px 0 0;
            font-size: 14px;
            color: #7d7ba5;
        }
        
        .login-body {
            padding: 30px;
        }
        
        .form-floating {
            margin-bottom: 20px;
        }
        
        .form-control {
            padding: 12px 15px;
            border-radius: 8px;
            border: 1px solid #ddd;
            font-size: 15px;
            transition: 0.15s;
        }
        
        .form-control:focus {
            border-color: #b0c4ff;
            box-shadow: 0 0 0 0.2rem rgba(176, 196, 255, 0.25);
        }
        
        .btn-login-primary {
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
        }
        
        .btn-login-primary:hover {
            background: #80d27f;
        }
        
        .btn-guest-login {
            background: #c6b5f1c7;
            color: #5b4792;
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
        
        .btn-guest-login:hover {
            background: #af9be6;
        }
        
        .alert {
            border-radius: 8px;
            margin-bottom: 20px;
            padding: 12px 15px;
        }
        
        .alert-danger {
            background: #ffcccc;
            color: #8b1e1e;
            border: 1px solid #ffb6b6;
        }
        
        .alert-success {
            background: #9add86b6;
            color: #388628;
            border: 1px solid #80d27f;
        }
        
        .test-credentials {
            background: #f8f9fa;
            border: 1px dashed #dee2e6;
            border-radius: 8px;
            padding: 15px;
            margin-top: 25px;
        }
        
        .test-credentials h6 {
            color: #6c757d;
            margin-bottom: 10px;
            font-size: 14px;
            font-weight: 600;
        }
        
        .credential-item {
            margin-bottom: 8px;
            font-size: 13px;
        }
        
        .credential-item strong {
            color: #495057;
        }
        
        .credential-role {
            display: inline-block;
            background: #e9ecef;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 12px;
            margin-left: 5px;
        }
        
        .login-links {
            text-align: center;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid #eee;
        }
        
        .login-links a {
            color: #667eea;
            text-decoration: none;
            font-size: 14px;
        }
        
        .login-links a:hover {
            text-decoration: underline;
        }

        .btn-login-primary,
        .btn-guest-login {
            width: 100%;
            height: 50px; /* фиксированная высота */
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 5px;
        }

    </style>
</head>
<body>

<div class="login-container">
    <div class="login-card">
        <div class="login-header">
            <h3>КГТУ Администрирование</h3>
            <p>Система управления приемной комиссией</p>
        </div>
        
        <div class="login-body">
            <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($_GET['error']); ?>
            </div>
            <?php endif; ?>
            
            <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($_GET['success']); ?>
            </div>
            <?php endif; ?>
            
            <form action="login_process.php" method="POST">
                <div class="form-floating">
                    <input type="text" name="email" class="form-control" id="email" placeholder="Логин" required>
                    <label for="email">Логин (Email)</label>
                </div>
                
                <div class="form-floating">
                    <input type="password" name="password" class="form-control" id="password" placeholder="Пароль" required>
                    <label for="password">Пароль</label>
                </div>
                
                <button type="submit" class="btn-login-primary">Войти в систему</button>
            </form>
            
            <a href="guest.php" class="btn-guest-login">Войти как гость</a>
            
            <div class="test-credentials">
                <h6>Тестовые доступы:</h6>
                <div class="credential-item">
                    <strong>Логин:</strong> admin <span class="credential-role">Екатерина Александровна</span><br>
                    <strong>Пароль:</strong> admin
                </div>
                <div class="credential-item">
                    <strong>Логин:</strong> admin1 <span class="credential-role">Главный администратор</span><br>
                    <strong>Пароль:</strong> hash1
                </div>
                <div class="credential-item">
                    <strong>Логин:</strong> manager1 <span class="credential-role">Менеджер</span><br>
                    <strong>Пароль:</strong> hash3
                </div>
                <div class="credential-item">
                    <strong>Логин:</strong> employee1 <span class="credential-role">Секретарь по приёму</span><br>
                    <strong>Пароль:</strong> hash5
                </div>
                <div class="credential-item">
                    <strong>Для абитуриента:</strong> Используйте ваш email и пароль из заявки
                </div>
            </div>
            
            <div class="login-links">
                Нет аккаунта? <a href="register.php">Зарегистрироваться</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>