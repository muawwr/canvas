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
                            
                            <img width="40px" height="40px" src="<?php echo htmlspecialchars($user_avatar); ?>" 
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
        <div class="cart_main container">
            <div class="main_page_title">
                <h3 class="main_title">В корзине:</h3>
                <div class="count_page">
                    3
                </div>
            </div>
            
            <div class="cart_content">
                <div class="cart_items">
                    <div class="cart_item">
                        <label class="cart_checkbox">
                            <input type="checkbox">
                            <span class="checkmark"></span>
                        </label>
                        <div class="cart_item_image">
                            <img src="assets/images/gallery/1.png" alt="ДиДиДжей">
                        </div>
                        <div class="cart_item_info">
                            <h4 class="cart_item_name">ДиДиДжей</h4>
                            <p class="cart_item_author">Антон Силиванов</p>
                        </div>
                        <p class="cart_item_price">18.000 <span>₽</span></p>
                        <button class="cart_item_delete">
                            <img src="assets/images/cart/Trashcan.svg" alt="">
                        </button>
                    </div>

                    <div class="cart_item">
                        <label class="cart_checkbox">
                            <input type="checkbox">
                            <span class="checkmark"></span>
                        </label>
                        <div class="cart_item_image">
                            <img src="assets/images/gallery/2.png" alt="Уточка">
                        </div>
                        <div class="cart_item_info">
                            <h4 class="cart_item_name">Уточка</h4>
                            <p class="cart_item_author">Квичков</p>
                        </div>
                        <p class="cart_item_price">12.500 <span>₽</span></p>
                        <button class="cart_item_delete">
                            <img src="assets/images/cart/Trashcan.svg" alt="">
                        </button>
                    </div>

                    <div class="cart_item">
                        <label class="cart_checkbox">
                            <input type="checkbox">
                            <span class="checkmark"></span>
                        </label>
                        <div class="cart_item_image">
                            <img src="assets/images/gallery/3.png" alt="La Curado Monto">
                        </div>
                        <div class="cart_item_info">
                            <h4 class="cart_item_name">La Curado Monto</h4>
                            <p class="cart_item_author">Salmon</p>
                        </div>
                        <p class="cart_item_price">18.000 <span>₽</span></p>
                        <button class="cart_item_delete">
                            <img src="assets/images/cart/Trashcan.svg" alt="">
                        </button>
                    </div>
                </div>
<div class="cart_all_info">
                <div class="cart_checkout">
                    <div class="cart_count">
                        <label class="checkout_count">Кол-во картин</label>
                        <div class="checkout_count_value">2</div>
                    </div>
                    <div class="checkout_line"></div>

                    <div class="cart_checkout_field">
                        <label class="checkout_label">Заполните пункт выдачи</label>
                        <div class="checkout_input_wrapper">
                            <input type="text" placeholder="г." class="checkout_input">
                        </div>
                    </div>

                    <div class="cart_checkout_field">
                        <label class="checkout_label">Фамилия и имя получателя</label>
                        <input type="text" placeholder="Иванов Иван" class="checkout_input">
                    </div>

                    <div class="cart_total">
                        <span class="total_label">ИТОГО</span>
                        <span class="total_price">12.500 <span>₽</span></span>
                    </div>
</div>
                    <button class="checkout_button">
                        <img src="assets/images/cart/Subtract.svg" alt="">
                        <span> Перейти к оформлению</span>
                    </button>
                </div>
            </div>
        </div>
    </main>
    </body>
    </html>





