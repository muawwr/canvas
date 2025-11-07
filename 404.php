<?php
session_start();
// Проверка авторизации пользователя
$is_logged_in = isset($_SESSION['user_id']);
$user_avatar = $_SESSION['user_img'] ?? 'assets/images/account/mainUser.png';
$user_name = $_SESSION['user_name'] ?? 'Гость';

require_once 'check_auth.php';
require_once 'check_admin.php';
require_once 'db.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Страница не найдена</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="shortcut icon" href="assets/images/header/logo.svg" type="image/x-icon">
    <style>
        .error-404 {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 80vh;
            text-align: center;
            padding: 40px 20px;
        }
        
        .error-404-number {
            font-family: 'Neue Haas Grotesk', sans-serif;
            font-size: 180px;
            font-weight: 700;
            color: #FBFF83;
            line-height: 1;
            margin: 0;
            text-shadow: 0 0 30px rgba(251, 255, 131, 0.3);
        }
        
        .error-404-title {
            font-family: 'Neue Haas Grotesk', sans-serif;
            font-size: 36px;
            font-weight: 600;
            color: #E0E0E0;
            margin: 20px 0 10px;
        }
        
        .error-404-text {
            font-family: 'InterTight', sans-serif;
            font-size: 18px;
            color: #999;
            margin: 0 0 40px;
            max-width: 500px;
        }
        
        .error-404-button {
            display: inline-block;
            padding: 20px 50px;
            background-color: #FBFF83;
            border: none;
            border-radius: 12px;
            font-family: 'InterTight', sans-serif;
            font-weight: 600;
            font-size: 16px;
            color: #1D1D1D;
            text-decoration: none;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .error-404-button:hover {
            background-color: #f5f97a;
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(251, 255, 131, 0.3);
        }
        
        @media (max-width: 768px) {
            .error-404-number {
                font-size: 120px;
            }
            
            .error-404-title {
                font-size: 28px;
            }
            
            .error-404-text {
                font-size: 16px;
            }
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
                    <a href="main.php" class="nav-item active">
                        <img src="assets/images/header/home.svg" alt="Главная">
                    </a>
                    <a href="gallery.php" class="nav-item">
                        <img src="assets/images/header/gallery.svg" alt="Галерея">
                    </a>
                    <div class="nav-item profile-toggle" id="profileToggle">
                        <?php if ($is_logged_in): ?>
                            
                            <img width="40" height="40" src="<?php echo htmlspecialchars($user_avatar); ?>" 
                                 alt="<?php echo htmlspecialchars($user_name); ?>" 
                                 class="profile-avatar">
                        <?php else: ?>
                            <img src="assets/images/header/user.svg" alt="Профиль">
                        <?php endif; ?>
                    </div>
                </nav>
                <?php if ($is_logged_in): ?>
                <!-- Profile Dropdown Panel -->
                <div class="profile-dropdown" id="profileDropdown">
                    <a href="cart.php" class="profile-dropdown-item">
                        <img src="assets/images/header/Cart.svg" alt="Корзина">
                    </a>
                    <a href="fav.php" class="profile-dropdown-item">
                        <img src="assets/images/header/fav.svg" alt="Избранное">
                    </a>
                    <a href="account.php" class="profile-dropdown-item">
                        <img src="assets/images/header/account.svg" alt="Настройки">
                    </a>
                    <a href="add.php" class="profile-dropdown-item">
                        <img src="assets/images/header/add.svg" alt="Добавить">
                    </a>
                    <a href="orders.php" class="profile-dropdown-item">
                        <img src="assets/images/header/orders.svg" alt="Заказы">
                    </a>
                    <a href="logout.php" class="profile-dropdown-item">
                        <img src="assets/images/header/Logout.svg" alt="Выход">
                    </a>
                </div>
                <?php endif; ?>
                <?php if (!$is_logged_in): ?>
                    <div class="auth-buttons">
                        <a href="auth.php" class="btn btn-login">Войти</a>
                        <a href="reg.php" class="btn btn-register">Регистрация</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main>
        <div class="error-404 container">
            <h1 class="error-404-number">404</h1>
            <h2 class="error-404-title">Страница не найдена</h2>
            <p class="error-404-text">
                К сожалению, запрашиваемая страница не существует или у вас нет прав доступа к ней.
            </p>
            <a href="main.php" class="error-404-button">Вернуться на главную</a>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
          <div class="footer-logo">
              <img src="assets/images/footer/logo.svg" alt="Канвас" class="footer-logo-icon">
              <span class="footer-logo-text">Канвас</span>
          </div>
            <div class="footer-content">
                <div class="footer-column">
                    <h4 class="footer-title">Пользователь</h4>
                    <ul class="footer-links">
                        <li><a href="auth.php">Авторизация</a></li>
                        <li><a href="account.php">Личный кабинет</a></li>
                        <li><a href="cart.php">Корзина</a></li>
                        <li><a href="fav.php">Избранное</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h4 class="footer-title">Галерея</h4>
                    <ul class="footer-links">
                        <li><a href="gallery.php">Каталог</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <p class="footer-year">2025</p>
                    <p class="footer-email">info@kanvas.ru</p>
                    <a href="#" class="footer-link">Политика конфиденциальности</a>
                    <div class="social-links">
                        <a href="#" class="social-link">
                            <img src="assets/images/footer/tg.svg" alt="Telegram">
                        </a>
                        <a href="#" class="social-link">
                            <img src="assets/images/footer/vk.svg" alt="VKontakte">
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <script src="script.js"></script>
</body>
</html>

