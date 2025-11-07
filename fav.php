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
    <main>
        <div class="favourites container">
            <div class="main_page_title">
                <h3 class="main_title">Избранные:</h3>
                <div class="count_page">
                    13
                </div>
            </div>
            <div class="gallery-grid-masonry">
                <div class="gallery-card">
                    <img src="assets/images/gallery/1.png" alt="Artwork">
                    <div class="card-author">
                        <div class="author-avatar"></div>
                        <span>Елена Дмитрова</span>
                    </div>
                    <img src="assets/images/cart/Fav.svg" alt="" class="fav_button">
                </div>

                <div class="gallery-card">
                    <img src="assets/images/gallery/3.png" alt="Artwork">
                    <div class="card-author">
                        <div class="author-avatar"></div>
                        <span>Елена Дмитрова</span>
                    </div>
                                        <img src="assets/images/cart/Fav.svg" alt="" class="fav_button">
                </div>

                <div class="gallery-card">
                    <img src="assets/images/gallery/4.png" alt="Artwork">
                    <div class="card-author">
                        <div class="author-avatar"></div>
                        <span>Елена Дмитрова</span>
                    </div>
                                        <img src="assets/images/cart/Fav.svg" alt="" class="fav_button">
                </div> 

                <div class="gallery-card">
                    <img src="assets/images/gallery/5.png" alt="Artwork">
                    <div class="card-author">
                        <div class="author-avatar"></div>
                        <span>Елена Дмитрова</span>
                    </div>
                                        <img src="assets/images/cart/Fav.svg" alt="" class="fav_button">
                </div>

                <div class="gallery-card">
                    <img src="assets/images/gallery/6.png" alt="Artwork">
                    <div class="card-author">
                        <div class="author-avatar"></div>
                        <span>Елена Дмитрова</span>
                    </div>
                                        <img src="assets/images/cart/Fav.svg" alt="" class="fav_button">
                </div>

                <div class="gallery-card">
                    <img src="assets/images/gallery/7.png" alt="Artwork">
                    <div class="card-author">
                        <div class="author-avatar"></div>
                        <span>Елена Дмитрова</span>
                    </div>
                                        <img src="assets/images/cart/Fav.svg" alt="" class="fav_button">
                </div>

                <div class="gallery-card">
                    <img src="assets/images/gallery/8.png" alt="Artwork">
                    <div class="card-author">
                        <div class="author-avatar"></div>
                        <span>Елена Дмитрова</span>
                    </div>
                                        <img src="assets/images/cart/Fav.svg" alt="" class="fav_button">
                </div>
                <div class="gallery-card">
                    <img src="assets/images/gallery/3.png" alt="Artwork">
                    <div class="card-author">
                        <div class="author-avatar"></div>
                        <span>Елена Дмитрова</span>
                    </div>
                                        <img src="assets/images/cart/Fav.svg" alt="" class="fav_button">
                </div>

                <div class="gallery-card">
                    <img src="assets/images/gallery/4.png" alt="Artwork">
                    <div class="card-author">
                        <div class="author-avatar"></div>
                        <span>Елена Дмитрова</span>
                    </div>
                                        <img src="assets/images/cart/Fav.svg" alt="" class="fav_button">
                </div> 

                <div class="gallery-card">
                    <img src="assets/images/gallery/5.png" alt="Artwork">
                    <div class="card-author">
                        <div class="author-avatar"></div>
                        <span>Елена Дмитрова</span>
                    </div>
                                        <img src="assets/images/cart/Fav.svg" alt="" class="fav_button">
                </div>

                <div class="gallery-card">
                    <img src="assets/images/gallery/6.png" alt="Artwork">
                    <div class="card-author">
                        <div class="author-avatar"></div>
                        <span>Елена Дмитрова</span>
                    </div>
                                        <img src="assets/images/cart/Fav.svg" alt="" class="fav_button">
                </div>

                <div class="gallery-card">
                    <img src="assets/images/gallery/7.png" alt="Artwork">
                    <div class="card-author">
                        <div class="author-avatar"></div>
                        <span>Елена Дмитрова</span>
                    </div>
                                        <img src="assets/images/cart/Fav.svg" alt="" class="fav_button">
                </div>

                <div class="gallery-card">
                    <img src="assets/images/gallery/8.png" alt="Artwork">
                    <div class="card-author">
                        <div class="author-avatar"></div>
                        <span>Елена Дмитрова</span>
                    </div>
                                        <img src="assets/images/cart/Fav.svg" alt="" class="fav_button">
                </div>
                </div>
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
                        <li><a href="#">Авторизация</a></li>
                        <li><a href="#">Личный кабинет</a></li>
                        <li><a href="#">Корзина</a></li>
                        <li><a href="#">Избранное</a></li>
                        <li><a href="#">Настройки</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h4 class="footer-title">Галерея</h4>
                    <ul class="footer-links">
                        <li><a href="#">Авторизация</a></li>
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
</body>

</html>





