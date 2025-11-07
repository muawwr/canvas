<?php
session_start();
// Проверка авторизации пользователя
$is_logged_in = isset($_SESSION['user_id']);
$user_avatar = $_SESSION['user_img'] ?? 'assets/images/account/mainUser.png';
$user_name = $_SESSION['user_name'] ?? 'Гость';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Канвас - Платформа для искусства</title>
    <link rel="shortcut icon" href="assets/images/header/logo.svg" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/style.css">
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
                    <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 2): ?>
                        <!-- Меню для администратора -->
                        <a href="admin.php" class="profile-dropdown-item">
                            <img class="p_d_a" src="assets/images/admin/admin.svg" alt="Админ-панель">
                        </a>
                        <a href="logout.php" class="profile-dropdown-item">
                            <img src="assets/images/header/Logout.svg" alt="Выход">
                        </a>
                    <?php else: ?>
                        <!-- Меню для обычного пользователя -->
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
                    <?php endif; ?>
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

    <!-- Mobile Header -->
    <header class="mobile-header">
        <div class="mobile-header-content">
            <a href="main.php" class="mobile-logo">
                <img src="assets/images/header/logo.svg" alt="Канвас">
            </a>
            <button class="burger-menu" id="burgerMenu">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </header>

    <!-- Mobile Sidebar Overlay -->
    <div class="mobile-overlay" id="mobileOverlay"></div>

    <!-- Mobile Sidebar Menu -->
    <div class="mobile-sidebar" id="mobileSidebar">
        <div class="mobile-sidebar-content">
            <a href="main.php" class="mobile-menu-item mobile-menu-item-active">
                <img src="assets/images/header/home.svg" alt="Главная">
            </a>
            <a href="gallery.php" class="mobile-menu-item">
                <img src="assets/images/header/gallery.svg" alt="Галерея">
            </a>
            <div class="mobile-menu-item mobile-profile-toggle" id="mobileProfileToggle">
                <?php if ($is_logged_in): ?>
                    <img src="<?php echo htmlspecialchars($user_avatar); ?>" 
                         alt="<?php echo htmlspecialchars($user_name); ?>" 
                         class="profile-avatar">
                <?php else: ?>
                    <img src="assets/images/header/user.svg" alt="Профиль">
                <?php endif; ?>
            </div>
 
        </div>
    </div>

    <!-- Mobile Profile Dropdown Panel -->
    <div class="mobile-profile-dropdown" id="mobileProfileDropdown">
        <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 2): ?>
            <!-- Меню для администратора -->
            <a href="admin.php" class="mobile-profile-dropdown-item">
                <img class="p_d_a" src="assets/images/admin/admin.svg" alt="Админ-панель">
            </a>
            <a href="logout.php" class="mobile-profile-dropdown-item">
                <img src="assets/images/header/Logout.svg" alt="Выход">
            </a>
        <?php else: ?>
            <!-- Меню для обычного пользователя -->
            <a href="cart.php" class="mobile-profile-dropdown-item">
                <img src="assets/images/header/Cart.svg" alt="Корзина">
            </a>
            <a href="fav.php" class="mobile-profile-dropdown-item">
                <img src="assets/images/header/fav.svg" alt="Избранное">
            </a>
            <a href="account.php" class="mobile-profile-dropdown-item">
                <img src="assets/images/header/account.svg" alt="Настройки">
            </a>
            <a href="add.php" class="mobile-profile-dropdown-item">
                <img src="assets/images/header/add.svg" alt="Добавить">
            </a>
            <a href="orders.php" class="mobile-profile-dropdown-item">
                <img src="assets/images/header/orders.svg" alt="Заказы">
            </a>
            <a href="logout.php" class="mobile-profile-dropdown-item">
                <img src="assets/images/header/Logout.svg" alt="Выход">
            </a>
        <?php endif; ?>
    </div>

    <main>
        <!-- Hero Section -->
        <section class="hero section-spacing">
            <div class="hero-banner">
                <div class="hero-content container">
                    <div class="hero-text">
                        <p class="hero-subtitle">Безграничное творческое <br> пространство для покупки и <br> продажи искусства</p>
                    </div>
                    <div class="hero-title">
                        <img src="assets/images/banner/canvas.svg" alt="">
                    </div>
            </div>
        </section>

        <!-- Gallery Section -->
        <div class="gallery container">
<div class="title">


            <p class="section-subtitle">веб-платформа</p>
            <h2 class="section-title">ГАЛЕРЕЯ</h2>
            <div class="line"></div>
        </div>
          
            <div class="wrap">
              <!-- верхний текстовый блок -->
              <div class="lead">
                <div>
                  <p>
                    пространство, где коллекционирование искусства <br> становится личной историей.
                    Мы объединяем мастеров <br> и тех, кто ценит изысканность, качество и смысл <br> в каждой детали.
                  </p>
                </div>
              </div>
          
              <!-- изображения -->
              <figure class="tile i1">
                <img src="assets/images/mainGallery/1.png" alt="">
              </figure>
          
              <figure class="tile i2">
                <img src="assets/images/mainGallery/2.png" alt="">
              </figure>
          
              <figure class="tile i3">
                <img src="assets/images/mainGallery/3.png" alt="">
              </figure>
          
              <figure class="tile i4">
                <img src="assets/images/mainGallery/5.png" alt="">
              </figure>
          
              <figure class="tile i5">
                <img src="assets/images/mainGallery/4.png" alt="">
              </figure>
          
              <figure class="tile i6">
                <img src="assets/images/mainGallery/6.png" alt="">
              </figure>
          
              <figure class="tile i7">
                <img src="assets/images/mainGallery/7.png" alt="">
              </figure>
            </div>
          </div>

        <!-- Artists Section -->
        <section class="artists container section-spacing">

                <div class="artists-content">
                    <div class="title">
                    <p class="section-subtitle">популярные</p>
                    <h2 class="section-title">ХУДОЖНИКИ</h2>
            <div class="line"></div>
        </div>
                    
        <section class="artists container">
              <div class="artists-carousel">
                <div class="artists-track">
          
                  <div class="artist-card">
                    <div class="artist-avatar">
                      <img src="assets/images/artists/1.png" alt="Митрофан">
                    </div>
                    <h3 class="artist-name">Митрофан</h3>
                    <p class="artist-sales">483 продажи</p>
                  </div>
          
                  <div class="artist-card">
                    <div class="artist-avatar">
                      <img src="assets/images/artists/2.png" alt="Солянка">
                    </div>
                    <h3 class="artist-name">Солянка</h3>
                    <p class="artist-sales">483 продажи</p>
                  </div>
          
                  <div class="artist-card">
                    <div class="artist-avatar">
                      <img src="assets/images/artists/3.png" alt="Солянка">
                    </div>
                    <h3 class="artist-name">Солянка</h3>
                    <p class="artist-sales">483 продажи</p>
                  </div>
                  <div class="artist-card">
                    <div class="artist-avatar">
                      <img src="assets/images/artists/3.png" alt="Солянка">
                    </div>
                    <h3 class="artist-name">Солянка</h3>
                    <p class="artist-sales">483 продажи</p>
                  </div>
                  <div class="artist-card">
                    <div class="artist-avatar">
                      <img src="assets/images/artists/3.png" alt="Солянка">
                    </div>
                    <h3 class="artist-name">Солянка</h3>
                    <p class="artist-sales">483 продажи</p>
                  </div>
                  <div class="artist-card">
                    <div class="artist-avatar">
                      <img src="assets/images/artists/3.png" alt="Солянка">
                    </div>
                    <h3 class="artist-name">Солянка</h3>
                    <p class="artist-sales">483 продажи</p>
                  </div>
                </div>
              </div>
          </section>
        </section>
    </main>

    <!-- Footer -->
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
                
                <div class="footer-column footer-column-mobile">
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
    <script src="script.js"></script>
</body>
</html>





