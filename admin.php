<?php
session_start();
require_once 'db.php';

// Получаем категории из БД ПЕРЕД проверкой прав
try {
    $genres = $pdo->query("SELECT * FROM genres ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
    $styles = $pdo->query("SELECT * FROM styles ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
    $eras = $pdo->query("SELECT * FROM eras ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $genres = [];
    $styles = [];
    $eras = [];
    // Добавляем отладку
    error_log("Ошибка загрузки категорий: " . $e->getMessage());
}

// Получаем пользователей из БД
try {
    $users = $pdo->query("SELECT id, name, email, role, rank, date_of_reg, pictures_count, orders_count, img FROM users ORDER BY date_of_reg DESC")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $users = [];
    error_log("Ошибка загрузки пользователей: " . $e->getMessage());
}

// Получаем картины на модерацию
try {
    $pending_pictures = $pdo->query("
        SELECT p.*, u.name as author_name 
        FROM pictures p 
        INNER JOIN users u ON p.user_id = u.id 
        WHERE p.status = 'pending' 
        ORDER BY p.created_at DESC
    ")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $pending_pictures = [];
    error_log("Ошибка загрузки картин на модерацию: " . $e->getMessage());
}

// Проверка авторизации пользователя
$is_logged_in = isset($_SESSION['user_id']);
$user_avatar = $_SESSION['user_img'] ?? 'assets/images/account/mainUser.png';
$user_name = $_SESSION['user_name'] ?? 'Гость';

require_once 'check_auth.php';
require_once 'check_admin.php';
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель - Канвас</title>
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
    <main class="admin_main container">
        <!-- Tabs -->
        <div class="admin_tabs">
            <button class="admin_tab admin_tab_active" data-tab="processing">На обработку</button>
            <button class="admin_tab" data-tab="deals">Сделки</button>
            <button class="admin_tab" data-tab="users">Пользователи</button>
            <button class="admin_tab" data-tab="categories">Категории</button>
        </div>

        <!-- Table: На обработку -->
        <div class="admin_table_wrapper" data-table="processing">
            <table class="admin_table">
                <thead>
                    <tr>
                        <th style="width: 100px;">ID</th>
                        <th style="width: 225px;">Дата создания</th>
                        <th style="width: 225px;">Автор</th>
                        <th style="width: 225px;">Стоимость</th>
                        <th style="width: 225px;">Картина</th>
                        <th style="width: 225px;">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($pending_pictures)): ?>
                        <?php foreach ($pending_pictures as $picture): ?>
                        <tr data-picture-id="<?php echo $picture['id']; ?>">
                            <td style="width: 100px;"><?php echo htmlspecialchars($picture['id']); ?></td>
                            <td style="width: 225px;"><?php echo date('d.m.Y', strtotime($picture['created_at'])); ?></td>
                            <td style="width: 225px;"><?php echo htmlspecialchars($picture['author_name']); ?></td>
                            <td style="width: 225px;"><?php echo number_format($picture['price'], 0, '.', ' '); ?> ₽</td>
                            <td style="width: 225px;">
                                <button class="admin_btn_watch" onclick="viewPicture('<?php echo htmlspecialchars($picture['img']); ?>', '<?php echo htmlspecialchars($picture['name']); ?>')">
                                    <img src="assets/images/admin/watch.svg" alt="View">
                                </button>
                            </td>
                            <td class="admin_actions">
                                <button class="admin_btn admin_btn_accept" onclick="moderatePicture(<?php echo $picture['id']; ?>, 'approve')">
                                    <img src="assets/images/admin/accept.svg" alt="Accept">
                                </button>
                                <button class="admin_btn admin_btn_decline" onclick="moderatePicture(<?php echo $picture['id']; ?>, 'reject')">
                                    <img src="assets/images/admin/decline.svg" alt="Decline">
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 40px; color: #999;">
                                Нет картин на модерации
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Table: Сделки -->
        <div class="admin_table_wrapper" data-table="deals">
            <table class="admin_table">
                <thead>
                    <tr>
                        <th style="width: 100px;">ID</th>
                        <th style="width: 225px;">Дата сделки</th>
                        <th style="width: 225px;">Продавец</th>
                        <th style="width: 225px;">Покупатель</th>
                        <th style="width: 225px;">Стоимость</th>
                        <th style="width: 225px;">ID картин</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="width: 100px;">1</td>
                        <td style="width: 225px;">17.10.2025</td>
                        <td style="width: 225px;">Samolan</td>
                        <td style="width: 225px;">Samolan</td>
                        <td style="width: 225px;">40,000 ₽</td>
                        <td style="width: 225px;">1</td>
                    </tr>
                    <tr>
                        <td>1</td>
                        <td>17.10.2025</td>
                        <td>Samolan</td>
                        <td>Samolan</td>
                        <td>40,000 ₽</td>
                        <td>1</td>
                    </tr>
                    <tr>
                        <td>1</td>
                        <td>17.10.2025</td>
                        <td>Samolan</td>
                        <td>Samolan</td>
                        <td>40,000 ₽</td>
                        <td>1</td>
                    </tr>
                    <tr>
                        <td>1</td>
                        <td>17.10.2025</td>
                        <td>Samolan</td>
                        <td>Samolan</td>
                        <td>40,000 ₽</td>
                        <td>1</td>
                    </tr>
                    <tr>
                        <td>1</td>
                        <td>17.10.2025</td>
                        <td>Samolan</td>
                        <td>Samolan</td>
                        <td>40,000 ₽</td>
                        <td>1</td>
                    </tr>
                    <tr>
                        <td>1</td>
                        <td>17.10.2025</td>
                        <td>Samolan</td>
                        <td>Samolan</td>
                        <td>40,000 ₽</td>
                        <td>1</td>
                    </tr>
                    <tr>
                        <td>1</td>
                        <td>17.10.2025</td>
                        <td>Samolan</td>
                        <td>Samolan</td>
                        <td>40,000 ₽</td>
                        <td>1</td>
                    </tr>
                    <tr>
                        <td>1</td>
                        <td>17.10.2025</td>
                        <td>Samolan</td>
                        <td>Samolan</td>
                        <td>40,000 ₽</td>
                        <td>1</td>
                    </tr>
                    <tr>
                        <td>1</td>
                        <td>17.10.2025</td>
                        <td>Samolan</td>
                        <td>Samolan</td>
                        <td>40,000 ₽</td>
                        <td>1</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Table: Пользователи -->
        <div class="admin_table_wrapper" data-table="users">
            <table class="admin_table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Дата регистрации</th>
                        <th>Имя</th>
                        <th>Ранг</th>
                        <th>Количество картин</th>
                        <th>Количество сделок</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($users)): ?>
                        <?php foreach ($users as $user): ?>
                        <tr class="admin_user_row" data-user-id="<?php echo $user['id']; ?>" style="cursor: pointer;">
                            <td style="width: 100px;"><?php echo htmlspecialchars($user['id']); ?></td>
                            <td style="width: 225px;"><?php echo date('d.m.Y', strtotime($user['date_of_reg'])); ?></td>
                            <td style="width: 225px;"><?php echo htmlspecialchars($user['name']); ?></td>
                            <td style="width: 225px;"><?php echo htmlspecialchars($user['rank']); ?></td>
                            <td style="width: 225px;"><?php echo htmlspecialchars($user['pictures_count']); ?></td>
                            <td style="width: 225px;"><?php echo htmlspecialchars($user['orders_count']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 40px; color: #999;">
                                Пользователи не найдены
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Table: Категории -->
        <div class="admin_table_wrapper admin_categories" data-table="categories">
            <div class="categories_container">
                <!-- Left: Add Form -->
                <div class="categories_add">
                    <h2 class="categories_add_title">Добавление категорий</h2>
                    <p class="categories_add_subtitle">Заполните данные о стиле, жанре и временном периоде</p>

                    <div class="category_form_section">
                        <label class="category_label">Жанр</label>
                        <div class="category_input_wrapper">
                            <input type="text" class="category_input" id="genre_input" placeholder="Введите жанр вашей картины">
                            <button class="category_add_btn" data-type="genre" onclick="addCategory('genre')">+</button>
                        </div>
                    </div>

                    <div class="category_form_section">
                        <label class="category_label">Стиль</label>
                        <div class="category_input_wrapper">
                            <input type="text" class="category_input" id="style_input" placeholder="Введите стиль написания">
                            <button class="category_add_btn" data-type="style" onclick="addCategory('style')">+</button>
                        </div>
                    </div>

                    <div class="category_form_section">
                        <label class="category_label">Эпоха</label>
                        <div class="category_input_wrapper">
                            <input type="text" class="category_input" id="era_input" placeholder="Введите эпоху картины">
                            <button class="category_add_btn" data-type="era" onclick="addCategory('era')">+</button>
                        </div>
                    </div>
                </div>

                <!-- Right: Categories List -->
                <div class="categories_list">
                    
                    <!-- Genres -->
                    <div class="category_section">
                        <h3 class="category_section_title"><span>I</span> Жанры</h3>
                        <div class="category_items" id="genres_list">
                            <?php foreach ($genres as $genre): ?>
                            <div class="category_item" data-id="<?php echo $genre['id']; ?>">
                                <span><?php echo htmlspecialchars($genre['name']); ?></span>
                                <button class="category_delete_btn" onclick="deleteCategory('genre', <?php echo $genre['id']; ?>)">
                                    <img src="assets/images/admin/delete.svg" alt="Delete">
                                </button>
                            </div>
                            <?php endforeach; ?>
                            <?php if (empty($genres)): ?>
                            <p class="no_categories">Жанры не добавлены</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Styles -->
                    <div class="category_section">
                        <h3 class="category_section_title"><span>II</span> Стили</h3>
                        <div class="category_items category_items_columns" id="styles_list">
                            <?php 
                            $half = ceil(count($styles) / 2);
                            $column1 = array_slice($styles, 0, $half);
                            $column2 = array_slice($styles, $half);
                            ?>
                            <div class="category_column">
                                <?php foreach ($column1 as $style): ?>
                                <div class="category_item" data-id="<?php echo $style['id']; ?>">
                                    <span><?php echo htmlspecialchars($style['name']); ?></span>
                                    <button class="category_delete_btn" onclick="deleteCategory('style', <?php echo $style['id']; ?>)">
                                        <img src="assets/images/admin/delete.svg" alt="Delete">
                                    </button>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="category_column">
                                <?php foreach ($column2 as $style): ?>
                                <div class="category_item" data-id="<?php echo $style['id']; ?>">
                                    <span><?php echo htmlspecialchars($style['name']); ?></span>
                                    <button class="category_delete_btn" onclick="deleteCategory('style', <?php echo $style['id']; ?>)">
                                        <img src="assets/images/admin/delete.svg" alt="Delete">
                                    </button>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <?php if (empty($styles)): ?>
                            <p class="no_categories">Стили не добавлены</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Eras -->
                    <div class="category_section">
                        <h3 class="category_section_title"><span>III</span> Эпоха</h3>
                        <div class="category_items" id="eras_list">
                            <?php foreach ($eras as $era): ?>
                            <div class="category_item" data-id="<?php echo $era['id']; ?>">
                                <span><?php echo htmlspecialchars($era['name']); ?></span>
                                <button class="category_delete_btn" onclick="deleteCategory('era', <?php echo $era['id']; ?>)">
                                    <img src="assets/images/admin/delete.svg" alt="Delete">
                                </button>
                            </div>
                            <?php endforeach; ?>
                            <?php if (empty($eras)): ?>
                            <p class="no_categories">Эпохи не добавлены</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <!-- Toast контейнер для уведомлений -->
    <div id="toast-container" style="position: fixed; top: 20px; right: 20px; z-index: 10000;"></div>
    
    <style>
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
    
    .toast.success {
        border-left: 4px solid #FBFF83;
    }
    
    .toast.error {
        border-left: 4px solid #C76060;
    }
    
    .toast-icon {
        font-size: 20px;
    }
    
    @keyframes slideIn {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(400px);
            opacity: 0;
        }
    }
    
    .category_item {
        animation: fadeIn 0.3s ease-out;
    }
    
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .category_item.removing {
        animation: fadeOut 0.3s ease-out forwards;
    }
    
    @keyframes fadeOut {
        from {
            opacity: 1;
            transform: translateY(0);
        }
        to {
            opacity: 0;
            transform: translateY(-10px);
        }
    }
    </style>
    
    <script>
    // Функция показа toast уведомления
    function showToast(message, type = 'success') {
        const container = document.getElementById('toast-container');
        const toast = document.createElement('div');
        toast.className = `toast ${type}`;
        
        const icon = type === 'success' ? '✓' : '✗';
        toast.innerHTML = `
            <span class="toast-icon">${icon}</span>
            <span>${message}</span>
        `;
        
        container.appendChild(toast);
        
        // Удаление toast через 3 секунды
        setTimeout(() => {
            toast.style.animation = 'slideOut 0.3s ease-out forwards';
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }
    
    // Функция добавления категории
    function addCategory(type) {
        const input = document.getElementById(type + '_input');
        const name = input.value.trim();
        
        if (!name) {
            showToast('Введите название категории', 'error');
            return;
        }
        
        // Отправка AJAX запроса
        const formData = new FormData();
        formData.append('action', 'add');
        formData.append('type', type);
        formData.append('name', name);
        
        fetch('api_categories.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast('Категория добавлена', 'success');
                input.value = '';
                
                // Добавляем элемент в DOM без перезагрузки
                addCategoryToDOM(type, data.id, name);
            } else {
                showToast('Ошибка: ' + data.message, 'error');
            }
        })
        .catch(error => {
            showToast('Ошибка при добавлении категории', 'error');
            console.error('Error:', error);
        });
    }
    
    // Функция добавления категории в DOM
    function addCategoryToDOM(type, id, name) {
        // Определяем контейнер в зависимости от типа
        let container;
        if (type === 'genre') {
            container = document.getElementById('genres_list');
            // Удаляем сообщение "не добавлены" если есть
            const noCategories = container.querySelector('.no_categories');
            if (noCategories) noCategories.remove();
        } else if (type === 'style') {
            container = document.getElementById('styles_list');
            const noCategories = container.querySelector('.no_categories');
            if (noCategories) noCategories.remove();
            
            // Для стилей добавляем в первую колонку
            container = container.querySelector('.category_column');
        } else if (type === 'era') {
            container = document.getElementById('eras_list');
            const noCategories = container.querySelector('.no_categories');
            if (noCategories) noCategories.remove();
        }
        
        // Создаем элемент категории
        const categoryItem = document.createElement('div');
        categoryItem.className = 'category_item';
        categoryItem.setAttribute('data-id', id);
        categoryItem.innerHTML = `
            <span>${escapeHtml(name)}</span>
            <button class="category_delete_btn" onclick="deleteCategory('${type}', ${id})">
                <img src="assets/images/admin/delete.svg" alt="Delete">
            </button>
        `;
        
        container.appendChild(categoryItem);
    }
    
    // Функция удаления категории
    function deleteCategory(type, id) {
        const formData = new FormData();
        formData.append('action', 'delete');
        formData.append('type', type);
        formData.append('id', id);
        
        // Находим элемент для удаления
        const categoryItem = document.querySelector(`[data-id="${id}"]`);
        
        fetch('api_categories.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast('Категория удалена', 'success');
                
                // Удаляем элемент из DOM с анимацией
                if (categoryItem) {
                    categoryItem.classList.add('removing');
                    setTimeout(() => {
                        categoryItem.remove();
                        
                        // Проверяем, остались ли элементы
                        checkEmptyCategories(type);
                    }, 300);
                }
            } else {
                showToast('Ошибка: ' + data.message, 'error');
            }
        })
        .catch(error => {
            showToast('Ошибка при удалении категории', 'error');
            console.error('Error:', error);
        });
    }
    
    // Проверка пустых категорий
    function checkEmptyCategories(type) {
        let container, listId;
        
        if (type === 'genre') {
            listId = 'genres_list';
        } else if (type === 'style') {
            listId = 'styles_list';
        } else if (type === 'era') {
            listId = 'eras_list';
        }
        
        container = document.getElementById(listId);
        const items = container.querySelectorAll('.category_item');
        
        if (items.length === 0) {
            const emptyMessage = document.createElement('p');
            emptyMessage.className = 'no_categories';
            
            if (type === 'genre') {
                emptyMessage.textContent = 'Жанры не добавлены';
            } else if (type === 'style') {
                emptyMessage.textContent = 'Стили не добавлены';
            } else if (type === 'era') {
                emptyMessage.textContent = 'Эпохи не добавлены';
            }
            
            container.appendChild(emptyMessage);
        }
    }
    
    // Экранирование HTML
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    // Поддержка Enter для добавления категорий
    document.getElementById('genre_input').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            addCategory('genre');
        }
    });
    
    document.getElementById('style_input').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            addCategory('style');
        }
    });
    
    document.getElementById('era_input').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            addCategory('era');
        }
    });
    
    // Модерация картины
    function moderatePicture(pictureId, action) {
        const formData = new FormData();
        formData.append('picture_id', pictureId);
        formData.append('action', action);
        
        fetch('api_moderate_picture.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast(data.message, 'success');
                // Удаляем строку с анимацией
                const row = document.querySelector(`tr[data-picture-id="${pictureId}"]`);
                if (row) {
                    row.style.opacity = '0';
                    row.style.transform = 'translateX(-20px)';
                    row.style.transition = 'all 0.3s ease';
                    setTimeout(() => row.remove(), 300);
                }
            } else {
                showToast('Ошибка: ' + data.message, 'error');
            }
        })
        .catch(error => {
            showToast('Ошибка при модерации', 'error');
            console.error('Error:', error);
        });
    }
    
    // Просмотр картины
    function viewPicture(imgPath, pictureName) {
        const overlay = document.createElement('div');
        overlay.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.9);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10000;
            cursor: pointer;
        `;
        
        const img = document.createElement('img');
        img.src = imgPath;
        img.style.cssText = `
            max-width: 90%;
            max-height: 90%;
            object-fit: contain;
            border-radius: 12px;
        `;
        
        const title = document.createElement('div');
        title.textContent = pictureName;
        title.style.cssText = `
            position: absolute;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: #2D2D2D;
            color: #E0E0E0;
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 18px;
        `;
        
        overlay.appendChild(img);
        overlay.appendChild(title);
        document.body.appendChild(overlay);
        
        overlay.addEventListener('click', () => overlay.remove());
    }
    
    // ===== ПЕРЕХОД НА ПРОФИЛЬ ПОЛЬЗОВАТЕЛЯ =====
    
    // Обработчик кликов на строки таблицы пользователей
    document.querySelectorAll('.admin_user_row').forEach(row => {
        row.addEventListener('click', function() {
            const userId = this.getAttribute('data-user-id');
            if (userId) {
                window.location.href = `account.php?user_id=${userId}`;
            }
        });
        
        // Добавляем визуальный эффект при наведении
        row.addEventListener('mouseenter', function() {
            this.style.backgroundColor = '#1A1A1A';
            this.style.transition = 'background-color 0.2s ease';
        });
        
        row.addEventListener('mouseleave', function() {
            this.style.backgroundColor = '';
        });
    });
    
    </script>
</body>
</html>





