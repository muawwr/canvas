<?php
session_start();
require_once 'db.php';

$errors = [];
$success = false;
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_repeat = $_POST['password_repeat'] ?? '';
    
    // Валидация имени
    if (empty($name)) {
        $errors['name'] = 'Имя обязательно для заполнения';
    } elseif (mb_strlen($name) < 2) {
        $errors['name'] = 'Имя должно содержать минимум 2 символа';
    } elseif (mb_strlen($name) > 255) {
        $errors['name'] = 'Имя не должно превышать 255 символов';
    }
    
    // Валидация email
    if (empty($email)) {
        $errors['email'] = 'Email обязателен для заполнения';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Введите корректный email адрес';
    } elseif (mb_strlen($email) > 255) {
        $errors['email'] = 'Email не должен превышать 255 символов';
    } else {
        // Проверка на уникальность email
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors['email'] = 'Пользователь с таким email уже зарегистрирован';
        }
    }
    
    // Валидация пароля
    if (empty($password)) {
        $errors['password'] = 'Пароль обязателен для заполнения';
    } elseif (mb_strlen($password) < 6) {
        $errors['password'] = 'Пароль должен содержать минимум 6 символов';
    } elseif (mb_strlen($password) > 255) {
        $errors['password'] = 'Пароль не должен превышать 255 символов';
    }
    
    // Валидация повтора пароля
    if (empty($password_repeat)) {
        $errors['password_repeat'] = 'Подтверждение пароля обязательно';
    } elseif ($password !== $password_repeat) {
        $errors['password_repeat'] = 'Пароли не совпадают';
    }
    
    // Если нет ошибок - регистрируем пользователя
    if (empty($errors)) {
        try {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $current_date = date('Y-m-d');
            $default_avatar = 'assets/images/account/mainUser.png'; // Аватарка по умолчанию
            
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, rank, date_of_reg, pictures_count, orders_count, img) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $name,
                $email,
                $hashed_password,
                1, // role: 1 - обычный пользователь, 2 - администратор
                'НОВИЧОК', // rank по умолчанию
                $current_date,
                0, // pictures_count
                0, // orders_count
                $default_avatar // аватарка по умолчанию
            ]);
            
            $success = true;
            $name = '';
            $email = '';
            
            // Перенаправление на страницу авторизации через 2 секунды
            header("refresh:2;url=auth.php");
        } catch (PDOException $e) {
            $errors['general'] = 'Ошибка при регистрации. Попробуйте позже.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация - Канвас</title>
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
            <form action="reg.php" method="POST" novalidate>
                <div class="form_title">
                    <div class="form_logo">
                        <img src="assets/images/header/logo.svg" alt="Канвас">
                    </div>
                    <h3>Добро пожаловать <br> в Канвас!</h3>
                </div>
                
                <?php if (isset($errors['general'])): ?>
                    <div class="general-error">
                        <?php echo htmlspecialchars($errors['general']); ?>
                    </div>
                <?php endif; ?>
                
                <div class="form_inputs">
                    <div class="input_group <?php echo isset($errors['name']) ? 'error' : ''; ?>">
                        <div class="input_icon">
                            <img src="assets/images/reg/User.svg" alt="Пользователь">
                        </div>
                        <input type="text" name="name" placeholder="Отображаемое имя" value="<?php echo htmlspecialchars($name); ?>" autocomplete="off">
                    </div>
                    <?php if (isset($errors['name'])): ?>
                        <span class="error-message"><?php echo htmlspecialchars($errors['name']); ?></span>
                    <?php endif; ?>
                    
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
                        <input type="password" name="password" placeholder="Пароль" autocomplete="new-password">
                    </div>
                    <?php if (isset($errors['password'])): ?>
                        <span class="error-message"><?php echo htmlspecialchars($errors['password']); ?></span>
                    <?php endif; ?>
                    
                    <div class="input_group <?php echo isset($errors['password_repeat']) ? 'error' : ''; ?>">
                        <div class="input_icon">
                            <img src="assets/images/reg/Lock.svg" alt="Подтверждение пароля">
                        </div>
                        <input type="password" name="password_repeat" placeholder="Повтор пароля" autocomplete="new-password">
                    </div>
                    <?php if (isset($errors['password_repeat'])): ?>
                        <span class="error-message"><?php echo htmlspecialchars($errors['password_repeat']); ?></span>
                    <?php endif; ?>
                </div>
                
                <button type="submit" class="submit_btn">
                    <span>Зарегистрироваться</span>
                    <img src="assets/images/reg/Right.svg" alt="Далее">
                </button>
                
                <div class="form_footer">
                    <p>Есть аккаунт? <a href="auth.php">Авторизация</a></p>
                </div>
            </form>
        </div>
        
        <div class="reg_image">
            <img src="assets/images/reg/reg.png" alt="Арт">
        </div>
    </div>
</body>
</html>







