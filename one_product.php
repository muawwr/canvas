<?php
session_start();
require_once 'db.php';

// Проверка авторизации пользователя (не обязательна для просмотра товара)
$is_logged_in = isset($_SESSION['user_id']);
$user_avatar = $_SESSION['user_img'] ?? 'assets/images/account/mainUser.png';
$user_name = $_SESSION['user_name'] ?? 'Гость';

// Получаем ID картины из параметра
$picture_id = intval($_GET['id'] ?? 0);

// Получаем данные картины
try {
    $stmt = $pdo->prepare("
        SELECT p.*, u.name as author_name, 
               g.name as genre_name, s.name as style_name, e.name as era_name
        FROM pictures p 
        INNER JOIN users u ON p.user_id = u.id 
        INNER JOIN genres g ON p.genre_id = g.id
        INNER JOIN styles s ON p.style_id = s.id
        INNER JOIN eras e ON p.era_id = e.id
        WHERE p.id = ? AND p.status = 'approved'
    ");
    $stmt->execute([$picture_id]);
    $picture = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$picture) {
        header('Location: gallery.php');
        exit;
    }
} catch (PDOException $e) {
    header('Location: gallery.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Канвас - Платформа для искусства</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="shortcut icon" href="assets/images/header/logo.svg" type="image/x-icon">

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
                    <a href="gallery.php" class="nav-item active">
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
                            <img src="assets/images/admin/admin.svg" alt="Админ-панель">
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
    <main>
    <div class="one_product container">
        <div>
            <a class="btn_back" href="gallery.php"><img src="assets/images/oneProduct/back.svg" alt=""></a>
        </div>
        <div class="product_image">
            <img src="<?php echo htmlspecialchars($picture['img']); ?>" alt="<?php echo htmlspecialchars($picture['name']); ?>">
        </div>
        <div class="product_info">
            <div class="product_card_author">
                <div class="product_author_avatar"></div>
                <a href="account.php?user_id=<?php echo $picture['user_id']; ?>" style="color: inherit; text-decoration: none;">
                    <span><?php echo htmlspecialchars($picture['author_name']); ?></span>
                </a>
            </div>
            <h3 class="product_name"><?php echo htmlspecialchars($picture['name']); ?></h3>
            <div class="description_accordion">
                <p class="description"><?php echo nl2br(htmlspecialchars($picture['description'])); ?></p>
            </div>
            <div class="filters">
                <div class="filter_card">
                    <div class="dote"></div>
                    <p class="filter"><?php echo htmlspecialchars($picture['genre_name']); ?></p>
                </div>
                <div class="filter_card">
                    <div class="dote"></div>
                    <p class="filter"><?php echo htmlspecialchars($picture['style_name']); ?></p>
                </div>
                <div class="filter_card">
                    <div class="dote"></div>
                    <p class="filter"><?php echo htmlspecialchars($picture['era_name']); ?></p>
                </div>
            </div>
            <div class="product_about">
                <div class="product_about_card">
                    <div class="info_card">
                        <p class="info_title">Техника</p>
                        <p class="info_text"><?php echo htmlspecialchars($picture['technique']); ?></p>
                    </div>
                    <div class="product_line"></div>
                </div>
                <div class="product_about_card">
                    <div class="info_card">
                        <p class="info_title">Размеры</p>
                        <p class="info_text"><?php echo $picture['width']; ?> ✕ <?php echo $picture['height']; ?> см</p>
                    </div>
                    <div class="product_line"></div>
                </div>
                <div class="product_about_card">
                    <div class="info_card">
                        <p class="info_title">Год</p>
                        <p class="info_text"><?php echo htmlspecialchars($picture['year']); ?></p>
                    </div>
                    <div class="product_line"></div>
                </div>
                <div class="product_about_card">
                    <div class="info_card">
                        <p class="info_title">Цена</p>
                        <p class="info_text price"><?php echo number_format($picture['price'], 0, '.', ' '); ?> ₽</p>
                    </div>
                    <div class="product_line"></div>
                </div>
            </div>
            <div class="product_buttons">
                <?php if ($is_logged_in && $_SESSION['user_id'] == $picture['user_id']): ?>
                    <!-- Кнопки для владельца картины -->
                    <a href="edit.php?id=<?php echo $picture['id']; ?>" class="edit_product_btn">
                        <img src="assets/images/oneProduct/edit.svg" alt="Редактировать">
                        Редактировать
                    </a>
                    <button class="delete_product_btn" onclick="showDeleteModal(<?php echo $picture['id']; ?>, '<?php echo htmlspecialchars($picture['name'], ENT_QUOTES); ?>')">
                        <img src="assets/images/oneProduct/Trash.svg" alt="Удалить">
                        Удалить
                    </button>
                <?php else: ?>
                    <!-- Кнопки для других пользователей -->
                    <div class="fav">
                        <img src="assets/images/oneProduct/Fav.svg" alt="">
                    </div>
                    <a href="cart.php">
                    <div class="cart">
                        В корзину<img src="assets/images/oneProduct/Right.svg" alt="">
                    </div>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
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
    
    <!-- Delete Modal -->
    <div class="delete_modal_overlay" id="deleteModal" style="display: none;">
        <div class="delete_modal">
            <div class="delete_icon">
                <span>?</span>
            </div>
            <h2 class="delete_title" id="deleteTitle">Удалить картину?</h2>
            <div class="delete_buttons">
                <button class="delete_btn delete_btn_back" onclick="closeDeleteModal()">
                    <img src="assets/images/add/Left.svg" alt="Back">
                    Назад
                </button>
                <button class="delete_btn delete_btn_confirm" id="deleteConfirmBtn">
                    Подтвердить
                </button>
            </div>
        </div>
    </div>

    <!-- Toast контейнер -->
    <div id="toast-container" style="position: fixed; top: 20px; right: 20px; z-index: 10000;"></div>

    <style>
    .edit_product_btn, .delete_product_btn {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 20px 50px;
        border-radius: 20px;
        font-family: 'InterTight', sans-serif;
        font-size: 16px;
        font-weight: 400;
        cursor: pointer;
        transition: all 0.3s;
        border: none;
        text-decoration: none;
    }
    .edit_product_btn {
        background: #939393;
        color: #222222;
        border: 1px solid #939393;
    }
    .edit_product_btn:hover {
        background-color: #0D0D0D;
        color: #e0e0e0;
    }
    .edit_product_btn:hover img{
        filter: brightness(0) saturate(100%) invert(88%) sepia(0%) saturate(0%) hue-rotate(0deg) brightness(150%) contrast(88%);

    }
    .delete_product_btn {
        background-color: #603A3A;
        color: #BA5D5D;
        border: 1px solid #603A3A;
    }
    .delete_product_btn:hover {
        background-color: #0D0D0D;
    }
    .edit_product_btn img, .delete_product_btn img {
        width: 20px;
        height: 20px;
    }
    .delete_modal_overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 9999;
    }
    .toast {
        background: #2D2D2D;
        color: #E0E0E0;
        padding: 16px 24px;
        border-radius: 12px;
        margin-bottom: 10px;
        min-width: 300px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        animation: slideIn 0.3s ease-out;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .toast.success { border-left: 4px solid #FBFF83; }
    .toast.error { border-left: 4px solid #C76060; }
    @keyframes slideIn {
        from { transform: translateX(400px); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    </style>

    <script src="script.js"></script>
    <script>
    let pictureToDelete = null;
    
    function showToast(message, type = 'success') {
        const container = document.getElementById('toast-container');
        const toast = document.createElement('div');
        toast.className = `toast ${type}`;
        const icon = type === 'success' ? '✓' : '✗';
        toast.innerHTML = `<span style="font-size:20px">${icon}</span><span>${message}</span>`;
        container.appendChild(toast);
        setTimeout(() => {
            toast.style.animation = 'slideOut 0.3s ease-out forwards';
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }
    
    function showDeleteModal(id, name) {
        pictureToDelete = id;
        document.getElementById('deleteTitle').textContent = `Удалить картину "${name}"?`;
        document.getElementById('deleteModal').style.display = 'flex';
    }
    
    function closeDeleteModal() {
        document.getElementById('deleteModal').style.display = 'none';
        pictureToDelete = null;
    }
    
    document.getElementById('deleteConfirmBtn').addEventListener('click', async function() {
        if (!pictureToDelete) return;
        
        this.disabled = true;
        this.textContent = 'Удаление...';
        
        try {
            const formData = new FormData();
            formData.append('picture_id', pictureToDelete);
            
            const response = await fetch('api_delete_picture.php', {
                method: 'POST',
                body: formData
            });
            
            const result = await response.json();
            
            if (result.success) {
                showToast('Картина успешно удалена', 'success');
                setTimeout(() => {
                    window.location.href = 'account.php';
                }, 1500);
            } else {
                showToast(result.message || 'Ошибка при удалении', 'error');
                this.disabled = false;
                this.textContent = 'Подтвердить';
            }
        } catch (error) {
            showToast('Ошибка подключения к серверу', 'error');
            this.disabled = false;
            this.textContent = 'Подтвердить';
        }
    });
    </script>
</body>

</html>





