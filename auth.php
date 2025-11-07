<?php
session_start();
require_once 'db.php';

$errors = [];
$email = '';

// Если пользователь уже авторизован, перенаправляем на главную
if (isset($_SESSION['user_id'])) {
    header('Location: main.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    // Валидация email
    if (empty($email)) {
        $errors['email'] = 'Email обязателен для заполнения';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Введите корректный email адрес';
    }
    
    // Валидация пароля
    if (empty($password)) {
        $errors['password'] = 'Пароль обязателен для заполнения';
    }
    
    // Если нет ошибок валидации - проверяем данные в БД
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("SELECT id, name, email, password, role, img FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password'])) {
                // Авторизация успешна - создаем сессию
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role'] = $user['role'];
                $_SESSION['user_img'] = $user['img'] ?? 'assets/images/account/mainUser.png'; // Аватарка пользователя
                
                // Перенаправляем на главную страницу
                header('Location: main.php');
                exit;
            } else {
                $errors['general'] = 'Неверный email или пароль';
            }
        } catch (PDOException $e) {
            $errors['general'] = 'Ошибка при авторизации. Попробуйте позже.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Авторизация - Канвас</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="shortcut icon" href="assets/images/header/logo.svg" type="image/x-icon">
    <script src="script.js"></script>
    <style>
        .error-message {
            color: #C76060;
            font-size: 13px;
            display: block;
        }
        .general-error {
            background-color: #C76060;
            color: white;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
        }
        .input_group.error input {
            border-color: #C76060;
        }
    </style>
</head>
<body>
<header class="header">
        <div class="container">
            <div class="header-content">
                <a href="main.php" class="logo">
                    <img src="assets/images/header/logo.svg" alt="Канвас" class="logo-icon">
                </a>
                
                <nav class="navigation">
                    <a href="main.php" class="nav-item">
                        <img src="assets/images/header/home.svg" alt="Главная">
                    </a>
                    <a href="gallery.php" class="nav-item">
                        <img src="assets/images/header/gallery.svg" alt="Галерея">
                    </a>
                    <div class="nav-item profile-toggle" id="profileToggle">
                        <img src="assets/images/header/user.svg" alt="Профиль">
                    </div>
                </nav>
                
                <div class="auth-buttons">
                    <a href="auth.php" class="btn btn-login">Войти</a>
                    <a href="reg.php" class="btn btn-register">Регистрация</a>
                </div>
            </div>
        </div>
    </header>
    <div class="reg">
        <div class="reg_form">
            <form action="auth.php" method="POST" novalidate>
                <div class="form_title">
                    <div class="form_logo">
                        <img src="assets/images/header/logo.svg" alt="Канвас">
                    </div>
                    <h3>С возвращением!</h3>
                </div>
                
                <?php if (isset($errors['general'])): ?>
                    <div class="general-error">
                        <?php echo htmlspecialchars($errors['general']); ?>
                    </div>
                <?php endif; ?>
                
                <div class="form_inputs">
                    <div class="input_group <?php echo isset($errors['email']) ? 'error' : ''; ?>">
                        <div class="input_icon">
                            <img src="assets/images/reg/Mail.svg" alt="Email">
                        </div>
                        <input type="email" name="email" placeholder="Электронная почта" value="<?php echo htmlspecialchars($email); ?>" autocomplete="off">
                    </div>
                    <?php if (isset($errors['email'])): ?>
                        <span class="error-message"><?php echo htmlspecialchars($errors['email']); ?></span>
                    <?php endif; ?>
                    
                    <div class="input_group <?php echo isset($errors['password']) ? 'error' : ''; ?>">
                        <div class="input_icon">
                            <img src="assets/images/reg/Lock.svg" alt="Пароль">
                        </div>
                        <input type="password" name="password" placeholder="Пароль" autocomplete="current-password">
                    </div>
                    <?php if (isset($errors['password'])): ?>
                        <span class="error-message"><?php echo htmlspecialchars($errors['password']); ?></span>
                    <?php endif; ?>
                </div>
                
                <button type="submit" class="submit_btn">
                    <span>Авторизоваться</span>
                    <img src="assets/images/reg/Right.svg" alt="Далее">
                </button>
                
                <div class="form_footer">
                    <p>Нет аккаунта? <a href="reg.php">Регистрация</a></p>
                </div>
            </form>
        </div>
        
        <div class="reg_image">
            <img src="assets/images/reg/reg.png" alt="Арт">
        </div>
    </div>
</body>
</html>






