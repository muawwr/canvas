<?php
session_start();
require_once 'db.php';

// Проверка авторизации пользователя
$is_logged_in = isset($_SESSION['user_id']);
$user_avatar = $_SESSION['user_img'] ?? 'assets/images/account/mainUser.png';
$user_name = $_SESSION['user_name'] ?? 'Гость';

// Получаем категории из БД
try {
    $genres = $pdo->query("SELECT * FROM genres ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
    $styles = $pdo->query("SELECT * FROM styles ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
    $eras = $pdo->query("SELECT * FROM eras ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $genres = [];
    $styles = [];
    $eras = [];
}

// Получаем одобренные картины
try {
    $pictures = $pdo->query("
        SELECT p.*, u.name as author_name 
        FROM pictures p 
        INNER JOIN users u ON p.user_id = u.id 
        WHERE p.status = 'approved' 
        ORDER BY p.created_at DESC
    ")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $pictures = [];
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Галерея - Канвас</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="shortcut icon" href="assets/images/header/logo.svg" type="image/x-icon">

</head>
<body>
    <header class="header-gallery">
        <div class="container">
            <div class="header-gallery-content">
                <a href="main.php" class="logo-gallery">
                    <img src="assets/images/header/logo.svg" alt="Канвас" class="logo-icon">
                </a>
                <a href="main.php" class="link_main">
                    <img src="assets/images/headerNew/home.svg" alt="Главная">
                </a>
                
                <div class="search-bar">
                    <input type="text" id="searchInput" placeholder="Поиск">
                    <a href="">
                        <img src="assets/images/headerNew/Search.svg" alt="Поиск" class="search-icon-right">
                    </a>
                </div>
                
                <div class="header-actions">
                    <a href="cart.php" class="icon-btn">
                        <img src="assets/images/headerNew/Cart.svg" alt="Корзина">
                    </a>
                    <a href="fav.php" class="icon-btn">
                        <img src="assets/images/headerNew/Fav.svg" alt="Избранное">
                    </a>
                    <button class="icon-btn notification-btn">
                        <img src="assets/images/header/user.svg" alt="Уведомления">
                        <span class="notification-dot"></span>
                    </button>
                </div>
                
                <!-- Profile Button with Dropdown -->
                <div class="profile-wrapper-gallery">
                    <div class="icon-btn profile-btn profile-toggle-gallery" id="profileToggleGallery">
                    <?php if ($is_logged_in): ?>
                            <img width="40" height="40" src="<?php echo htmlspecialchars($user_avatar); ?>" 
                                 alt="<?php echo htmlspecialchars($user_name); ?>" 
                                 class="profile-avatar">
                        <?php else: ?>
                            <img src="assets/images/header/user.svg" alt="Профиль">
                        <?php endif; ?>
                    </div>
                    <?php if ($is_logged_in): ?>
                    <!-- Profile Dropdown Panel for Gallery -->
                    <div class="profile-dropdown-gallery" id="profileDropdownGallery">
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
                </div>
            </div>
            <div class="h_line"></div>
        </div>
    </header>

    <main class="gallery-main">
        <div class="container">
            <div class="gallery-controls">
                <button class="filter-btn" id="filterToggle">
                    <img src="assets/images/gallery/Filter.svg" alt="Фильтр">
                    <span>Параметры отображения</span>
                </button>
            </div>

            <!-- Filter Panel -->
            <div class="filter-panel" id="filterPanel">
                <div class="filter-sections">
                    <div class="filter-section">
                        <h3 class="filter-title"><span>I</span> Жанр</h3>
                        <div class="filter-title_line"></div>
                        <div class="filter-options">
                                <label class="filter-option" data-filter-reset="genre">
                                    <span>Все</span>
                                </label>
                                <?php foreach ($genres as $genre): ?>
                                <label class="filter-option">
                                    <input type="checkbox" class="filter-checkbox" data-filter-type="genre" data-filter-id="<?php echo $genre['id']; ?>" style="display: none;">
                                    <span><?php echo htmlspecialchars($genre['name']); ?></span>
                                </label>
                                <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="filter-section">
                        <h3 class="filter-title"><span>II</span> Стиль</h3>
                        <div class="filter-title_line"></div>
                        <div class="filter-options filter-columns">
                            <?php 
                            $half = ceil(count($styles) / 2);
                            $column1 = array_slice($styles, 0, $half);
                            $column2 = array_slice($styles, $half);
                            ?>
                            <div class="filter-column">
                                <?php foreach ($column1 as $style): ?>
                                <label class="filter-option">
                                    <input type="checkbox" class="filter-checkbox" data-filter-type="style" data-filter-id="<?php echo $style['id']; ?>" style="display: none;">
                                    <span><?php echo htmlspecialchars($style['name']); ?></span>
                                </label>
                                <?php endforeach; ?>
                            </div>
                            <div class="filter-column">
                                <?php foreach ($column2 as $style): ?>
                                <label class="filter-option">
                                    <input type="checkbox" class="filter-checkbox" data-filter-type="style" data-filter-id="<?php echo $style['id']; ?>" style="display: none;">
                                    <span><?php echo htmlspecialchars($style['name']); ?></span>
                                </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <div class="filter-section">
                        <h3 class="filter-title"><span>III</span> Эпоха</h3>
                                                <div class="filter-title_line"></div>
                        <div class="filter-options">
                            <?php foreach ($eras as $era): ?>
                            <label class="filter-option">
                                <input type="checkbox" class="filter-checkbox" data-filter-type="era" data-filter-id="<?php echo $era['id']; ?>" style="display: none;">
                                <span><?php echo htmlspecialchars($era['name']); ?></span>
                            </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="filter-section">
                        <h3 class="filter-title"><img src="assets/images/gallery/Burger.svg" alt="Сортировать по"> Сортировать по</h3>
                                                <div class="filter-title_line"></div>
                        <div class="filter-options back">
                            <!-- Price sorting - radio (choose one) -->
                            <label class="filter-option radio-option">
                                <input type="radio" name="price-sort" value="price-asc">
                                <span>Цена ↗</span>
                            </label>
                            <label class="filter-option radio-option">
                                <input type="radio" name="price-sort" value="price-desc">
                                <span>Цена ↘</span>
                            </label>
                            <!-- Additional sorting - radio (choose one) -->
                            <label class="filter-option radio-option">
                                <input type="radio" name="additional-sort" value="popularity">
                                <span>Популярность</span>
                            </label>
                            <label class="filter-option radio-option">
                                <input type="radio" name="additional-sort" value="newest">
                                <span>Новизна</span>
                            </label>
                        </div>
                    </div>
                    
                </div>
                <!-- Кнопка сброса всех фильтров -->
                <div class="filter-section">
                    <button class="filter-reset-all-btn" id="resetAllFiltersBtn">
                        <img src="assets/images/gallery/Filter.svg" alt="Сбросить" style="transform: rotate(180deg);">
                        <span>Сбросить все</span>
                    </button>
                </div>

                <button class="expand-btn" id="expandBtn">
                    <img src="assets/images/gallery/Collapse.svg" alt="">
                </button>
            </div>

            <div class="gallery-grid-masonry" id="galleryGrid">
                <?php if (!empty($pictures)): ?>
                    <?php foreach ($pictures as $picture): ?>
                    <div class="gallery-card" 
                         data-genre-id="<?php echo $picture['genre_id']; ?>"
                         data-style-id="<?php echo $picture['style_id']; ?>"
                         data-era-id="<?php echo $picture['era_id']; ?>"
                         data-name="<?php echo htmlspecialchars(mb_strtolower($picture['name'])); ?>"
                         data-author="<?php echo htmlspecialchars(mb_strtolower($picture['author_name'])); ?>"
                         data-price="<?php echo $picture['price']; ?>">
                        <a href="one_product.php?id=<?php echo $picture['id']; ?>">
                            <img src="<?php echo htmlspecialchars($picture['img']); ?>" alt="<?php echo htmlspecialchars($picture['name']); ?>">
                        </a>
                        <div class="card-author">
                            <div class="author-avatar"></div>
                            <a href="account.php?user_id=<?php echo $picture['user_id']; ?>" style="color: inherit; text-decoration: none;">
                                <span><?php echo htmlspecialchars($picture['author_name']); ?></span>
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="no-results" style="text-align: center; color: #999; padding: 60px;">
                        Нет одобренных картин
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Сообщение об отсутствии результатов поиска/фильтрации -->
            <div id="noResultsMessage" style="display: none; text-align: center; color: #999; padding: 60px; width: 100%;">
                Ничего не найдено. Попробуйте изменить параметры поиска или фильтры.
            </div>

            <button class="share-btn">
                <div class="plus"><img src="assets/images/gallery/plus.svg" alt=""></div>
                <span>Поделиться творчеством</span>
            </button>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <a href="main.php" class="logo">
                <img src="assets/images/header/logo.svg" alt="Канвас" class="logo-icon">
            </a>
        </div>
    </footer>
    
    <script src="script.js"></script>
    
    <script>
    // ======== ФИЛЬТРАЦИЯ И ПОИСК В ГАЛЕРЕЕ ========
    
    (function() {
        'use strict';
        
        // Состояние фильтров
        const filterState = {
            genres: new Set(),
            styles: new Set(),
            eras: new Set(),
            searchQuery: '',
            priceSort: null,        // 'asc' или 'desc'
            additionalSort: null    // 'popularity' или 'newest'
        };
        
        // Получаем элементы DOM
        const searchInput = document.getElementById('searchInput');
        const galleryGrid = document.getElementById('galleryGrid');
        const noResultsMessage = document.getElementById('noResultsMessage');
        const filterCheckboxes = document.querySelectorAll('.filter-checkbox');
        const filterResetBtn = document.querySelector('[data-filter-reset="genre"]');
        const priceSortRadios = document.querySelectorAll('input[name="price-sort"]');
        const additionalSortRadios = document.querySelectorAll('input[name="additional-sort"]');
        const resetAllBtn = document.getElementById('resetAllFiltersBtn');
        
        // ===== ОБРАБОТЧИКИ СОБЫТИЙ =====
        
        // Поиск по названию и автору
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                filterState.searchQuery = this.value.toLowerCase().trim();
                applyFilters();
            });
        }
        
        // Клик по чекбоксам фильтров (скрытые чекбоксы)
        filterCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const filterType = this.dataset.filterType; // 'genre', 'style', 'era'
                const filterId = this.dataset.filterId;
                
                if (this.checked) {
                    filterState[filterType + 's'].add(filterId);
                } else {
                    filterState[filterType + 's'].delete(filterId);
                }
                
                applyFilters();
            });
        });
        
        // Клик по label для переключения чекбокса и активного класса
        document.querySelectorAll('.filter-option').forEach(label => {
            label.addEventListener('click', function(e) {
                // Если это кнопка "Все" - сбрасываем все фильтры жанров
                if (this.dataset.filterReset === 'genre') {
                    e.preventDefault();
                    resetGenreFilters();
                    return;
                }
                
                const checkbox = this.querySelector('.filter-checkbox');
                if (checkbox) {
                    // Переключаем состояние чекбокса
                    checkbox.checked = !checkbox.checked;
                    
                    // Генерируем событие change для чекбокса
                    const event = new Event('change', { bubbles: true });
                    checkbox.dispatchEvent(event);
                }
            });
        });
        
        // Сортировка по цене
        priceSortRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                if (this.checked) {
                    filterState.priceSort = this.value === 'price-asc' ? 'asc' : 'desc';
                    applyFilters();
                }
            });
        });
        
        // Дополнительная сортировка
        additionalSortRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                if (this.checked) {
                    filterState.additionalSort = this.value;
                    applyFilters();
                }
            });
        });
        
        // Сброс всех фильтров
        if (resetAllBtn) {
            resetAllBtn.addEventListener('click', function(e) {
                e.preventDefault();
                resetAllFilters();
            });
        }
        
        // ===== ФУНКЦИИ СБРОСА =====
        
        // Сброс всех фильтров
        function resetAllFilters() {
            // Очищаем состояние фильтров
            filterState.genres.clear();
            filterState.styles.clear();
            filterState.eras.clear();
            filterState.searchQuery = '';
            filterState.priceSort = null;
            filterState.additionalSort = null;
            
            // Снимаем все чекбоксы
            filterCheckboxes.forEach(cb => {
                cb.checked = false;
            });
            
            // Снимаем все радио-кнопки
            priceSortRadios.forEach(radio => {
                radio.checked = false;
            });
            additionalSortRadios.forEach(radio => {
                radio.checked = false;
            });
            
            // Удаляем активные классы у всех filter-option элементов
            document.querySelectorAll('.filter-option').forEach(option => {
                option.classList.remove('active');
            });
            
            // Очищаем поле поиска
            if (searchInput) {
                searchInput.value = '';
            }
            
            // Применяем фильтры (показываем все)
            applyFilters();
        }
        
        // Сброс фильтров жанров
        function resetGenreFilters() {
            filterState.genres.clear();
            document.querySelectorAll('[data-filter-type="genre"]').forEach(cb => {
                cb.checked = false;
                // Удаляем активный класс у родительского элемента
                const parentLabel = cb.closest('.filter-option');
                if (parentLabel) {
                    parentLabel.classList.remove('active');
                }
            });
            applyFilters();
        }
        
        // ===== ФУНКЦИЯ ПРИМЕНЕНИЯ ФИЛЬТРОВ =====
        
        function applyFilters() {
            const cards = Array.from(galleryGrid.querySelectorAll('.gallery-card'));
            let visibleCount = 0;
            
            // Фильтрация
            cards.forEach(card => {
                const genreId = card.dataset.genreId;
                const styleId = card.dataset.styleId;
                const eraId = card.dataset.eraId;
                const name = card.dataset.name || '';
                const author = card.dataset.author || '';
                
                let shouldShow = true;
                
                // Проверка жанра
                if (filterState.genres.size > 0 && !filterState.genres.has(genreId)) {
                    shouldShow = false;
                }
                
                // Проверка стиля
                if (filterState.styles.size > 0 && !filterState.styles.has(styleId)) {
                    shouldShow = false;
                }
                
                // Проверка эпохи
                if (filterState.eras.size > 0 && !filterState.eras.has(eraId)) {
                    shouldShow = false;
                }
                
                // Проверка поиска (по названию или автору)
                if (filterState.searchQuery) {
                    const matchesSearch = name.includes(filterState.searchQuery) || 
                                         author.includes(filterState.searchQuery);
                    if (!matchesSearch) {
                        shouldShow = false;
                    }
                }
                
                // Показываем или скрываем карточку
                if (shouldShow) {
                    card.style.display = '';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });
            
            // Сортировка видимых карточек
            if (filterState.priceSort || filterState.additionalSort) {
                sortCards(cards.filter(card => card.style.display !== 'none'));
            }
            
            // Показываем сообщение, если ничего не найдено
            if (visibleCount === 0) {
                noResultsMessage.style.display = 'block';
                galleryGrid.style.display = 'none';
            } else {
                noResultsMessage.style.display = 'none';
                galleryGrid.style.display = '';
            }
        }
        
        // ===== ФУНКЦИЯ СОРТИРОВКИ =====
        
        function sortCards(visibleCards) {
            // Сортируем по цене, если выбрано
            if (filterState.priceSort) {
                visibleCards.sort((a, b) => {
                    const priceA = parseInt(a.dataset.price) || 0;
                    const priceB = parseInt(b.dataset.price) || 0;
                    return filterState.priceSort === 'asc' ? priceA - priceB : priceB - priceA;
                });
            }
            
            // Дополнительная сортировка
            // (для популярности и новизны нужны дополнительные данные, пока пропускаем)
            
            // Перестраиваем DOM в отсортированном порядке
            visibleCards.forEach(card => {
                galleryGrid.appendChild(card);
            });
        }
        
        // Инициализация: применяем фильтры при загрузке (если нужно)
        // applyFilters();
        
    })();
    </script>
</body>
</html> 
