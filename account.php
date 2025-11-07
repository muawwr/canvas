<?php
session_start();
// Проверка авторизации пользователя
$is_logged_in = isset($_SESSION['user_id']);
$user_avatar = $_SESSION['user_img'] ?? 'assets/images/account/mainUser.png';
$user_name = $_SESSION['user_name'] ?? 'Гость';

require_once 'check_auth.php';
require_once 'db.php';

// Определяем, чей профиль просматривается
$viewed_user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : $_SESSION['user_id'];
$is_own_profile = ($viewed_user_id === $_SESSION['user_id']);

// Получаем данные просматриваемого пользователя из БД
try {
    $stmt = $pdo->prepare("
        SELECT id, name, email, role, rank, date_of_reg, pictures_count, orders_count, img, profile_views 
        FROM users 
        WHERE id = ?
    ");
    $stmt->execute([$viewed_user_id]);
    $user_data = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user_data) {
        // Если пользователь не найден, перенаправляем на свой профиль
        header('Location: account.php');
        exit;
    }
} catch (PDOException $e) {
    error_log("Ошибка загрузки данных пользователя: " . $e->getMessage());
    header('Location: main.php');
    exit;
}

// Увеличиваем счетчик просмотров, если это чужой профиль
if (!$is_own_profile) {
    // Инициализируем массив просмотренных профилей в сессии, если его нет
    if (!isset($_SESSION['viewed_profiles'])) {
        $_SESSION['viewed_profiles'] = [];
    }
    
    // Проверяем, не был ли этот профиль уже просмотрен в текущей сессии
    if (!in_array($viewed_user_id, $_SESSION['viewed_profiles'])) {
        try {
            // Увеличиваем счетчик просмотров
            $stmt = $pdo->prepare("UPDATE users SET profile_views = profile_views + 1 WHERE id = ?");
            $stmt->execute([$viewed_user_id]);
            
            // Добавляем профиль в список просмотренных
            $_SESSION['viewed_profiles'][] = $viewed_user_id;
            
            // Обновляем данные пользователя, чтобы показать актуальное количество просмотров
            $user_data['profile_views'] = ($user_data['profile_views'] ?? 0) + 1;
        } catch (PDOException $e) {
            error_log("Ошибка обновления счетчика просмотров: " . $e->getMessage());
        }
    }
}

// Получаем картины просматриваемого пользователя
try {
    $stmt = $pdo->prepare("
        SELECT * FROM pictures 
        WHERE user_id = ? AND status = 'approved' 
        ORDER BY created_at DESC
    ");
    $stmt->execute([$viewed_user_id]);
    $user_pictures = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $user_pictures = [];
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
    <main class="account_main container">
        <div class="account_profile">
            <!-- Avatar (обычный и редактируемый режим) -->
            <div class="account_avatar" id="accountAvatar">
                <img src="<?php echo htmlspecialchars($user_data['img']); ?>" alt="Profile" id="avatarImage">
                <?php if ($is_own_profile): ?>
                <!-- Оверлей для загрузки нового аватара (скрыт по умолчанию) -->
                <div class="avatar_upload_overlay" id="avatarUploadOverlay" style="display: none;">
                    <img src="assets/images/account/update_img.svg" alt="Изменить" style="width: 40px; height: 40px;    filter: brightness(0) saturate(100%) invert(88%) sepia(0%) saturate(0%) hue-rotate(0deg) brightness(150%) contrast(88%);">
                    <input type="file" id="avatarUploadInput" accept="image/*" style="display: none;">
                </div>
                <?php endif; ?>
            </div>
            <div class="account_badge">
                <img src="assets/images/account/expert.svg" alt="<?php echo htmlspecialchars($user_data['rank']); ?>">
                <span><?php echo strtoupper(htmlspecialchars($user_data['rank'])); ?></span>
            </div>
            <!-- Имя пользователя (обычный режим) -->
            <h1 class="account_name" id="accountNameDisplay"><?php echo htmlspecialchars($user_data['name']); ?></h1>
            <!-- Имя пользователя (режим редактирования) -->
            <?php if ($is_own_profile): ?>
            <input type="text" class="account_name_edit" id="accountNameEdit" value="<?php echo htmlspecialchars($user_data['name']); ?>" style="display: none;" maxlength="50">
            <?php endif; ?>
            
        </div>
        <div class="account_stats">
            <!-- Кнопка редактирования/применения -->
            <?php if ($is_own_profile): ?>
            <button class="account_edit_btn" id="editProfileBtn">
                <img src="assets/images/account/edit.svg" alt="Редактировать" style="width: 15px; height: 15px; margin-right: 10px;">
                <span id="editBtnText">Редактировать</span>
            </button>
            <?php endif; ?>
            <div class="account_stat">
                <span class="stat_number"><?php echo $user_data['pictures_count']; ?></span>
                <span class="stat_label">картин</span>
            </div>
            <div class="account_stat">
                <span class="stat_number"><?php echo $user_data['orders_count']; ?></span>
                <span class="stat_label">заказов</span>
            </div>
            <div class="account_stat">
                <span class="stat_number"><?php echo $user_data['profile_views'] ?? 0; ?></span>
                <span class="stat_label">просмотров</span>
            </div>
        </div>

        <!-- Gallery -->
        <div class="gallery-grid-masonry">
            <?php if (!empty($user_pictures)): ?>
                <?php foreach ($user_pictures as $picture): ?>
                <div class="gallery-card">
                    <a href="one_product.php?id=<?php echo $picture['id']; ?>">
                        <img src="<?php echo htmlspecialchars($picture['img']); ?>" alt="<?php echo htmlspecialchars($picture['name']); ?>">
                    </a>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="gallery-card" style="text-align: center; color: #999; padding: 60px;">
                    У вас пока нет добавленных картин
                </div>
            <?php endif; ?>
        </div>
    </main>
    
    <script src="script.js"></script>
    
    <?php if ($is_own_profile): ?>
    <!-- Toast контейнер для уведомлений -->
    <div id="toast-container" style="position: fixed; top: 20px; right: 20px; z-index: 10000;"></div>
    
    <script>
    // ======== РЕДАКТИРОВАНИЕ ПРОФИЛЯ ========
    (function() {
        'use strict';
        
        let isEditMode = false;
        let newAvatarFile = null;
        
        // Элементы DOM
        const editBtn = document.getElementById('editProfileBtn');
        const editBtnText = document.getElementById('editBtnText');
        const editBtnIcon = editBtn.querySelector('img');
        const nameDisplay = document.getElementById('accountNameDisplay');
        const nameEdit = document.getElementById('accountNameEdit');
        const avatarUploadOverlay = document.getElementById('avatarUploadOverlay');
        const avatarUploadInput = document.getElementById('avatarUploadInput');
        const avatarImage = document.getElementById('avatarImage');
        const accountAvatar = document.getElementById('accountAvatar');
        
        // Toast уведомления
        function showToast(message, type = 'success') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            toast.className = `toast ${type}`;
            toast.style.cssText = `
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
                border-left: 4px solid ${type === 'success' ? '#FBFF83' : '#C76060'};
            `;
            const icon = type === 'success' ? '✓' : '✗';
            toast.innerHTML = `<span style="font-size:20px">${icon}</span><span>${message}</span>`;
            container.appendChild(toast);
            setTimeout(() => {
                toast.style.animation = 'slideOut 0.3s ease-out forwards';
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }
        
        // Переключение режима редактирования
        editBtn.addEventListener('click', function() {
            if (!isEditMode) {
                // Включаем режим редактирования
                enterEditMode();
            } else {
                // Сохраняем изменения
                saveProfile();
            }
        });
        
        function enterEditMode() {
            isEditMode = true;
            
            // Скрываем обычное отображение имени, показываем input
            nameDisplay.style.display = 'none';
            nameEdit.style.display = 'block';
            nameEdit.focus();
            
            // Показываем оверлей для загрузки аватара
            avatarUploadOverlay.style.display = 'flex';
            accountAvatar.style.cursor = 'pointer';
            
            // Изменяем иконку и текст кнопки
            editBtnIcon.src = 'assets/images/account/accept.svg';
            editBtnIcon.alt = 'Применить';
            editBtnText.textContent = 'Применить';
            editBtn.style.background = 'transparent';
            editBtn.style.color = '#E0E0E0';
            editBtn.style.border = '1px solid #E0E0E0';
        }
        
        function exitEditMode() {
            isEditMode = false;
            newAvatarFile = null;
            
            // Показываем обычное отображение имени, скрываем input
            nameDisplay.style.display = 'block';
            nameEdit.style.display = 'none';
            
            // Скрываем оверлей загрузки аватара
            avatarUploadOverlay.style.display = 'none';
            accountAvatar.style.cursor = 'default';
            
            // Возвращаем иконку и текст кнопки
            editBtnIcon.src = 'assets/images/account/edit.svg';
            editBtnIcon.alt = 'Редактировать';
            editBtnText.textContent = 'Редактировать';
            editBtn.style.background = '';
            editBtn.style.color = '';
            editBtn.style.border = '';
        }
        
        // Клик по аватару для загрузки нового
        accountAvatar.addEventListener('click', function() {
            if (isEditMode) {
                avatarUploadInput.click();
            }
        });
        
        // Обработка выбора нового аватара
        avatarUploadInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Проверка типа файла
                if (!file.type.startsWith('image/')) {
                    showToast('Пожалуйста, выберите изображение', 'error');
                    return;
                }
                
                // Проверка размера (макс 5 МБ)
                if (file.size > 5 * 1024 * 1024) {
                    showToast('Размер изображения не должен превышать 5 МБ', 'error');
                    return;
                }
                
                newAvatarFile = file;
                
                // Предпросмотр нового аватара
                const reader = new FileReader();
                reader.onload = function(e) {
                    avatarImage.src = e.target.result;
                };
                reader.readAsDataURL(file);
                
                showToast('Аватар выбран. Нажмите "Применить" для сохранения', 'success');
            }
        });
        
        // Сохранение профиля
        async function saveProfile() {
            const newName = nameEdit.value.trim();
            
            // Валидация имени
            if (!newName) {
                showToast('Введите имя', 'error');
                nameEdit.focus();
                return;
            }
            
            if (newName.length < 2) {
                showToast('Имя должно содержать минимум 2 символа', 'error');
                nameEdit.focus();
                return;
            }
            
            if (newName.length > 50) {
                showToast('Имя не должно превышать 50 символов', 'error');
                nameEdit.focus();
                return;
            }
            
            // Блокируем кнопку
            editBtn.disabled = true;
            editBtnText.textContent = 'Сохранение...';
            
            try {
                const formData = new FormData();
                formData.append('name', newName);
                if (newAvatarFile) {
                    formData.append('avatar', newAvatarFile);
                }
                
                const response = await fetch('api_update_profile.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    // Обновляем отображение имени
                    nameDisplay.textContent = newName;
                    
                    // Если был обновлен аватар, обновляем его путь
                    if (result.avatar_url) {
                        avatarImage.src = result.avatar_url + '?t=' + Date.now();
                        // Обновляем аватар в хедере, если есть
                        const headerAvatar = document.querySelector('header .profile-avatar');
                        if (headerAvatar) {
                            headerAvatar.src = result.avatar_url + '?t=' + Date.now();
                        }
                    }
                    
                    showToast('Профиль успешно обновлен', 'success');
                    exitEditMode();
                } else {
                    showToast(result.message || 'Ошибка при сохранении', 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showToast('Ошибка подключения к серверу', 'error');
            } finally {
                editBtn.disabled = false;
                if (isEditMode) {
                    editBtnText.textContent = 'Применить';
                }
            }
        }
        
        // Отмена по ESC
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && isEditMode) {
                // Возвращаем оригинальное значение имени
                nameEdit.value = nameDisplay.textContent;
                // Возвращаем оригинальный аватар, если был изменен
                if (newAvatarFile) {
                    avatarImage.src = '<?php echo htmlspecialchars($user_data['img']); ?>';
                }
                exitEditMode();
                showToast('Редактирование отменено', 'error');
            }
        });
        
    })();
    </script>
    
    <style>
    /* Стили для редактирования профиля */
    .account_name_edit {
        font-family: 'Neue Haas Grotesk', sans-serif;
    font-size: 32px;
    font-weight: 400;
    color: #E0E0E0;
    margin: 20px 0 20px 27px;
    border: none !important;
    outline: none !important;
    background: transparent;
    border-bottom: 2px solid #E0E0E0;
    max-width: 400px;
    }
    
    .account_name_edit:focus {
        background: transparent !important;
    }
    
    .avatar_upload_overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.7);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        opacity: 0;
    }
    
    .account_avatar:hover .avatar_upload_overlay {
        opacity: 1;
    }
    
    .avatar_upload_overlay img {
        filter: brightness(0) saturate(100%) invert(88%) sepia(61%) saturate(612%) hue-rotate(359deg) brightness(104%) contrast(98%);
        animation: rotate 2s linear infinite;
    }
    
    @keyframes rotate {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    
    .account_edit_btn {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px 50px;
        background-color: #e0e0e0;
        border: 1px solid #e0e0e0;
        border-radius: 25px;
        color: #1d1d1d;
        font-family: 'InterTight', sans-serif;
        font-size: 16px;
        font-weight: 400;
        width: 235px;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        margin-bottom: 20px;
    }
    
    .account_edit_btn:hover {
        background-color: transparent;
        border: 1px solid #e0e0e0;
        color: #e0e0e0;
    }

    .account_edit_btn:hover img {
        filter: brightness(0) saturate(100%) invert(88%) sepia(0%) saturate(0%) hue-rotate(0deg) brightness(150%) contrast(88%);
    }

    .account_edit_btn img {
        width: 15px;
        height: 15px;
    }
    
    .account_edit_btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }
    
    @keyframes slideIn {
        from { transform: translateX(400px); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    
    @keyframes slideOut {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(400px); opacity: 0; }
    }
    </style>
    <?php endif; ?>
</body>
</html>





