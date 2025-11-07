<?php
session_start();
// Проверка авторизации пользователя
$is_logged_in = isset($_SESSION['user_id']);
$user_avatar = $_SESSION['user_img'] ?? 'assets/images/account/mainUser.png';
$user_name = $_SESSION['user_name'] ?? 'Гость';

require_once 'check_auth.php';
require_once 'db.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Канвас - Платформа для искусства</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="shortcut icon" href="assets/images/header/logo.svg" type="image/x-icon">

    <script src="script.js"></script>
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
                    <div class="nav-item profile-toggle active" id="profileToggle">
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
    <main class="orders_main container">
        <div class="orders_header">
            <h1 class="orders_title">Заказы: <span class="orders_badge">3</span></h1>
        </div>
        <div class="orders_list">
            <!-- Order 1 - Completed -->

            <div class="order_card">
                <div class="order_section_main">
                    <h3>Информация о картине</h3>
                    <div class="order_section">
                        <div class="order_painting_info">
                            <div class="order_painting_image">
                                <img src="assets/images/orders/o.png" alt="Картина">
                            </div>
                            <div class="order_painting_details">
                                <div class="order_detail">
                                    <p class="order_painting_name">Картина:</p>
                                    <p class="order_painting_title">Дидижей</p>
                                </div>
                                <div class="order_detail">
                                    <p class="order_painting_price">Цена:</p>
                                    <p class="order_painting_price_value">24.000 <span>₽</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="order_section_main">
                    <h3>Информация о покупателе</h3>
                    <div class="order_section">
                        <div class="order_buyer_info">
                            <div class="order_buyer_row">
                                <p class="order_buyer_label">Покупатель:</p>
                                <div class="order_buyer_name">
                                    <span>Соплика</span>
                                    <div class="order_buyer_badge">
                                        <img src="assets/images/orders/star.svg" alt="Badge">
                                    </div>
                                </div>
                            </div>
                            <div class="order_buyer_row">
                                <p class="order_buyer_label">Пункт выдачи:</p>
                                <p class="order_buyer_value">г. Самара, ул. Девятаева, д 46</p>
                            </div>
                            <div class="order_buyer_row">
                                <p class="order_buyer_label">Уникальный код:</p>
                                <div class="order_code">
                                    <span class="code_digit">1</span>
                                    <span class="code_digit">2</span>
                                    <span class="code_digit">3</span>
                                    <span class="code_digit">4</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="order_section_main">
                    <h3>Статус</h3>
                    <div class=" order_status_section">
                        <div class="order_status order_status_completed">
                            <img src="assets/images/orders/success.svg" alt="Completed">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order 2 - Cancelled -->
            <div class="order_card">
                <div class="order_section_main">
                    <div class="order_section">
                        <div class="order_painting_info">
                            <div class="order_painting_image">
                                <img src="assets/images/orders/o.png" alt="Картина">
                            </div>
                            <div class="order_painting_details">
                                <div class="order_detail">
                                    <p class="order_painting_name">Картина:</p>
                                    <p class="order_painting_title">Дидижей</p>
                                </div>
                                <div class="order_detail">
                                    <p class="order_painting_price">Цена:</p>
                                    <p class="order_painting_price_value">24.000 <span>₽</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="order_section_main">
                    <div class="order_section">
                        <div class="order_buyer_info">
                            <div class="order_buyer_row">
                                <p class="order_buyer_label">Покупатель:</p>
                                <div class="order_buyer_name">
                                    <span>Соплика</span>
                                    <div class="order_buyer_badge">
                                        <img src="assets/images/orders/star.svg" alt="Badge">
                                    </div>
                                </div>
                            </div>
                            <div class="order_buyer_row">
                                <p class="order_buyer_label">Пункт выдачи:</p>
                                <p class="order_buyer_value">г. Самара, ул. Девятаева, д 46</p>
                            </div>
                            <div class="order_buyer_row">
                                <p class="order_buyer_label">Уникальный код:</p>
                                <div class="order_code">
                                    <span class="code_digit">1</span>
                                    <span class="code_digit">2</span>
                                    <span class="code_digit">3</span>
                                    <span class="code_digit">4</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="order_section_main">
                    <div class=" order_status_section">
                        <div class="order_status order_status_cancelled">
                            <img src="assets/images/orders/decline.svg" alt="Cancelled">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order 3 - Pending -->
            <div class="order_card">
                <div class="order_section_main">
                    <div class="order_section">
                        <div class="order_painting_info">
                            <div class="order_painting_image">
                                <img src="assets/images/orders/o.png" alt="Картина">
                            </div>
                            <div class="order_painting_details">
                                <div class="order_detail">
                                    <p class="order_painting_name">Картина:</p>
                                    <p class="order_painting_title">Дидижей</p>
                                </div>
                                <div class="order_detail">
                                    <p class="order_painting_price">Цена:</p>
                                    <p class="order_painting_price_value">24.000 <span>₽</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="order_section_main">
                    <div class="order_section">
                        <div class="order_buyer_info">
                            <div class="order_buyer_row">
                                <p class="order_buyer_label">Покупатель:</p>
                                <div class="order_buyer_name">
                                    <span>Соплика</span>
                                    <div class="order_buyer_badge">
                                        <img src="assets/images/orders/star.svg" alt="Badge">
                                    </div>
                                </div>
                            </div>
                            <div class="order_buyer_row">
                                <p class="order_buyer_label">Пункт выдачи:</p>
                                <p class="order_buyer_value">г. Самара, ул. Девятаева, д 46</p>
                            </div>
                            <div class="order_buyer_row">
                                <p class="order_buyer_label">Уникальный код:</p>
                                <div class="order_code">
                                    <span class="code_digit">1</span>
                                    <span class="code_digit">2</span>
                                    <span class="code_digit">3</span>
                                    <span class="code_digit">4</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="order_section_main">
                    <div class=" order_status_section">
                        <div class="order_status order_status_pending">
                            <img src="assets/images/orders/Timer.svg" alt="Pending">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>

</html>





