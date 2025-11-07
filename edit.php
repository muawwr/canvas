<?php
session_start();
require_once 'check_auth.php';
require_once 'db.php';

// Проверка авторизации пользователя
$is_logged_in = isset($_SESSION['user_id']);
$user_avatar = $_SESSION['user_img'] ?? 'assets/images/account/mainUser.png';
$user_name = $_SESSION['user_name'] ?? 'Гость';

// Получаем ID картины
$picture_id = intval($_GET['id'] ?? 0);

// Загружаем данные картины
try {
    $stmt = $pdo->prepare("
        SELECT p.* FROM pictures p 
        WHERE p.id = ? AND p.user_id = ?
    ");
    $stmt->execute([$picture_id, $_SESSION['user_id']]);
    $picture = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$picture) {
        header('Location: account.php');
        exit;
    }
} catch (PDOException $e) {
    header('Location: account.php');
    exit;
}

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
    <main class="edit_main container">
        <div class="edit_container">
            <div class="edit_header">
                <h1 class="edit_title">Редактирование картины</h1>
                <p class="edit_subtitle">Заполните форму, чтобы обновить картину</p>
            </div>
            <div class="add_line"></div>
            <div class="edit_content">
                <!-- Left Column -->
                <div class="edit_left">
                    <!-- Upload Area -->
                    <div class="edit_upload_area">
                        <div class="upload_icon">
                            <img src="assets/images/add/Upload.svg" alt="Upload">
                        </div>
                        <p class="upload_text">Перетащите файл или загрузите</p>
                        <input type="file" id="imageUploadEdit" class="upload_input" accept="image/*">
                    </div>

                    <!-- Image Size -->
                    <div class="edit_section">
                        <label class="edit_label">Размер картины</label>
                        <div class="edit_size_inputs">
                            <input type="number" id="editWidth" class="edit_input" placeholder="Ширина" min="1" value="<?php echo htmlspecialchars($picture['width']); ?>">
                            <span class="size_separator">x</span>
                            <input type="number" id="editHeight" class="edit_input" placeholder="Высота" min="1" value="<?php echo htmlspecialchars($picture['height']); ?>">
                        </div>
                    </div>

                    <!-- Image Title -->
                    <div class="edit_section">
                        <label class="edit_label">Название картины</label>
                        <input type="text" id="editName" class="edit_input edit_input_full" placeholder="Введите название картины" value="<?php echo htmlspecialchars($picture['name']); ?>">
                    </div>

                    <!-- Technique and Year -->
                    <div class="edit_row">
                        <div class="edit_section edit_section_half">
                            <label class="edit_label">Техника написания</label>
                            <input type="text" id="editTechnique" class="edit_input" placeholder="Гуашь, пастель" value="<?php echo htmlspecialchars($picture['technique']); ?>">
                        </div>
                        <div class="edit_section edit_section_half">
                            <label class="edit_label">Год написания</label>
                            <input type="number" id="editYear" class="edit_input" placeholder="ГГГГ" min="1000" max="2100" value="<?php echo htmlspecialchars($picture['year']); ?>">
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="edit_section">
                        <label class="edit_label">Описание картины</label>
                        <textarea id="editDescription" class="edit_textarea" placeholder="Введите описание картины"><?php echo htmlspecialchars($picture['description']); ?></textarea>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="edit_right">
                    <!-- Genre -->
                    <div class="edit_section">
                        <label class="edit_label">Жанр</label>
                        <div class="custom_select" data-select="edit-genre">
                            <div class="custom_select_trigger">
                                <span class="custom_select_text" id="genreText">
                                    <?php 
                                    $selected_genre = array_filter($genres, function($g) use ($picture) { 
                                        return $g['id'] == $picture['genre_id']; 
                                    });
                                    echo !empty($selected_genre) ? htmlspecialchars(reset($selected_genre)['name']) : 'Выберите жанр';
                                    ?>
                                </span>
                                <img src="assets/images/add/Arrow.svg" alt="Arrow" class="select_arrow">
                            </div>
                            <div class="custom_select_options">
                                <?php foreach ($genres as $genre): ?>
                                <button class="custom_select_option" data-value="<?php echo $genre['id']; ?>"><?php echo htmlspecialchars($genre['name']); ?></button>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Style -->
                    <div class="edit_section">
                        <label class="edit_label">Стиль</label>
                        <div class="custom_select" data-select="edit-style">
                            <div class="custom_select_trigger">
                                <span class="custom_select_text" id="styleText">
                                    <?php 
                                    $selected_style = array_filter($styles, function($s) use ($picture) { 
                                        return $s['id'] == $picture['style_id']; 
                                    });
                                    echo !empty($selected_style) ? htmlspecialchars(reset($selected_style)['name']) : 'Выберите стиль';
                                    ?>
                                </span>
                                <img src="assets/images/add/Arrow.svg" alt="Arrow" class="select_arrow">
                            </div>
                            <div class="custom_select_options">
                                <?php foreach ($styles as $style): ?>
                                <button class="custom_select_option" data-value="<?php echo $style['id']; ?>"><?php echo htmlspecialchars($style['name']); ?></button>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Era -->
                    <div class="edit_section">
                        <label class="edit_label">Эпоха</label>
                        <div class="custom_select" data-select="edit-era">
                            <div class="custom_select_trigger">
                                <span class="custom_select_text" id="eraText">
                                    <?php 
                                    $selected_era = array_filter($eras, function($e) use ($picture) { 
                                        return $e['id'] == $picture['era_id']; 
                                    });
                                    echo !empty($selected_era) ? htmlspecialchars(reset($selected_era)['name']) : 'Выберите эпоху';
                                    ?>
                                </span>
                                <img src="assets/images/add/Arrow.svg" alt="Arrow" class="select_arrow">
                            </div>
                            <div class="custom_select_options">
                                <?php foreach ($eras as $era): ?>
                                <button class="custom_select_option" data-value="<?php echo $era['id']; ?>"><?php echo htmlspecialchars($era['name']); ?></button>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Price You Get -->
                    <div class="edit_section">
                        <div class="edit_price_header">
                            <label class="edit_label">Цена, ₽</label>
                            <span class="edit_price_hint">Сколько вы получите</span>
                        </div>
                        <input type="number" class="edit_input edit_input_full" placeholder="Введите цену" id="editPriceYouGet" min="100" value="<?php echo htmlspecialchars($picture['price']); ?>">
                    </div>

                    <!-- Price Buyer Pays -->
                    <div class="edit_section">
                        <div class="edit_price_header">
                            <label class="edit_label">Цена, ₽</label>
                            <span class="edit_price_hint">Сколько заплатит покупатель (с комиссией)</span>
                        </div>
                        <input type="number" class="edit_input edit_input_full" placeholder="Цена с комиссией" id="editPriceBuyerPays" readonly value="<?php echo round($picture['price'] * 1.1); ?>">
                    </div>
                    <!-- Buttons -->
                    <div class="edit_buttons">
                        <a href="one_product.php?id=<?php echo $picture['id']; ?>" class="edit_btn edit_btn_cancel">Отмена</a>
                        <button class="edit_btn edit_btn_submit">
                            Отредактировать
                            <img src="assets/images/add/Right.svg" alt="Next">
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <!-- Success Modal -->
    <div class="success_modal_overlay" id="editSuccessModal" style="display: none;">
        <div class="success_modal">
            <div class="success_icon">
                <img src="assets/images/add/Success.svg" alt="Success">
            </div>
            <h2 class="success_title">Изменения отправлены на модерацию</h2>
            <button class="success_btn" id="editSuccessOkBtn">OK!</button>
        </div>
    </div>

    <!-- Toast контейнер -->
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
    .toast.success { border-left: 4px solid #FBFF83; }
    .toast.error { border-left: 4px solid #C76060; }
    .error-message {
        color: #C76060;
        font-size: 13px;
        font-family: 'InterTight', sans-serif;
        display: block;
        margin-top: 5px;
        margin-bottom: 10px;
        padding-left: 5px;
    }
    .edit_input.input-error, .edit_textarea.input-error {
        border: 2px solid #C76060 !important;
    }
    .edit_upload_area.input-error {
        border: 2px solid #C76060 !important;
    }
    .custom_select.input-error .custom_select_trigger {
        border: 2px solid #C76060 !important;
    }
    .success_modal_overlay {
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
    @keyframes slideIn {
        from { transform: translateX(400px); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    </style>

    <script>
    const pictureId = <?php echo $picture['id']; ?>;
    
    // Хранилище данных
    const formData = {
        image: null,
        width: '',
        height: '',
        name: '',
        technique: '',
        year: '',
        description: '',
        genre_id: <?php echo $picture['genre_id']; ?>,
        style_id: <?php echo $picture['style_id']; ?>,
        era_id: <?php echo $picture['era_id']; ?>,
        price: ''
    };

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

    function showFieldError(element, message) {
        clearFieldError(element);
        element.classList.add('input-error');
        const errorSpan = document.createElement('span');
        errorSpan.className = 'error-message';
        errorSpan.textContent = message;
        
        let insertAfter = element;
        if (element.id === 'editWidth' || element.id === 'editHeight') {
            const sizeContainer = element.closest('.edit_size_inputs');
            if (sizeContainer) insertAfter = sizeContainer;
        }
        
        if (insertAfter.parentElement) {
            insertAfter.parentElement.insertBefore(errorSpan, insertAfter.nextSibling);
        }
    }

    function clearFieldError(element) {
        if (element.id === 'editWidth' || element.id === 'editHeight') {
            element.classList.remove('input-error');
            const sizeContainer = element.closest('.edit_size_inputs');
            if (sizeContainer) {
                const errorMessage = sizeContainer.parentElement.querySelector('.error-message');
                if (errorMessage) errorMessage.remove();
                return;
            }
        }
        
        element.classList.remove('input-error');
        const errorMessage = element.parentElement.querySelector('.error-message');
        if (errorMessage) errorMessage.remove();
    }

    function clearAllErrors() {
        document.querySelectorAll('.error-message').forEach(el => el.remove());
        document.querySelectorAll('.input-error').forEach(el => el.classList.remove('input-error'));
    }

    // Обработка загрузки изображения
    document.getElementById('imageUploadEdit').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            formData.image = file;
            const uploadArea = document.querySelector('.edit_upload_area');
            uploadArea.style.border = '2px solid #FBFF83';
            document.querySelector('.upload_text').textContent = file.name;
            clearFieldError(uploadArea);
        }
    });

    // Очистка ошибок при вводе
    ['editWidth', 'editHeight', 'editName', 'editTechnique', 'editYear', 'editDescription', 'editPriceYouGet'].forEach(id => {
        document.getElementById(id).addEventListener('input', function() {
            clearFieldError(this);
        });
    });

    // Сохранение выбранных категорий
    document.querySelectorAll('.custom_select_option').forEach(option => {
        option.addEventListener('click', function() {
            const select = this.closest('.custom_select');
            const selectType = select.getAttribute('data-select');
            const value = this.getAttribute('data-value');
            
            if (selectType === 'edit-genre') formData.genre_id = value;
            else if (selectType === 'edit-style') formData.style_id = value;
            else if (selectType === 'edit-era') formData.era_id = value;
            
            clearFieldError(select);
        });
    });

    // Автоматический расчет цены
    document.getElementById('editPriceYouGet').addEventListener('input', function() {
        const price = parseFloat(this.value) || 0;
        const total = price + (price * 0.1);
        document.getElementById('editPriceBuyerPays').value = Math.round(total);
    });

    // Отправка формы
    document.querySelector('.edit_btn_submit').addEventListener('click', async function() {
        // Очищаем все предыдущие ошибки
        clearAllErrors();
        
        // Собираем данные из полей и сразу очищаем от пробелов
        formData.width = document.getElementById('editWidth').value.trim();
        formData.height = document.getElementById('editHeight').value.trim();
        formData.name = document.getElementById('editName').value.trim();
        formData.technique = document.getElementById('editTechnique').value.trim();
        formData.year = document.getElementById('editYear').value.trim();
        formData.description = document.getElementById('editDescription').value.trim();
        formData.price = document.getElementById('editPriceYouGet').value.trim();
        
        // Флаг для отслеживания ошибок валидации
        let hasErrors = false;
        
        // === ВАЛИДАЦИЯ ВСЕХ ПОЛЕЙ ===
        
        // 1. Валидация размеров (ширина и высота)
        const widthInput = document.getElementById('editWidth');
        const heightInput = document.getElementById('editHeight');
        const widthValue = parseInt(formData.width);
        const heightValue = parseInt(formData.height);
        
        if (!formData.width || isNaN(widthValue) || widthValue <= 0) {
            if (!formData.height || isNaN(heightValue) || heightValue <= 0) {
                showFieldError(widthInput, 'Укажите ширину и высоту картины');
                heightInput.classList.add('input-error');
            } else {
                showFieldError(widthInput, 'Укажите ширину картины');
            }
            hasErrors = true;
        } else if (!formData.height || isNaN(heightValue) || heightValue <= 0) {
            showFieldError(widthInput, 'Укажите высоту картины');
            heightInput.classList.add('input-error');
            hasErrors = true;
        }
        
        // 2. Валидация названия
        const nameInput = document.getElementById('editName');
        if (!formData.name || formData.name === '') {
            showFieldError(nameInput, 'Введите название картины');
            hasErrors = true;
        } else if (formData.name.length < 3) {
            showFieldError(nameInput, 'Название должно содержать минимум 3 символа');
            hasErrors = true;
        } else if (formData.name.length > 255) {
            showFieldError(nameInput, 'Название не должно превышать 255 символов');
            hasErrors = true;
        }
        
        // 3. Валидация техники
        const techniqueInput = document.getElementById('editTechnique');
        if (!formData.technique || formData.technique === '') {
            showFieldError(techniqueInput, 'Укажите технику написания');
            hasErrors = true;
        } else if (formData.technique.length < 2) {
            showFieldError(techniqueInput, 'Техника должна содержать минимум 2 символа');
            hasErrors = true;
        }
        
        // 4. Валидация года
        const yearInput = document.getElementById('editYear');
        const currentYear = new Date().getFullYear();
        const yearValue = parseInt(formData.year);
        
        if (!formData.year || isNaN(yearValue)) {
            showFieldError(yearInput, 'Укажите год написания');
            hasErrors = true;
        } else if (yearValue < 1000) {
            showFieldError(yearInput, 'Год должен быть больше 1000');
            hasErrors = true;
        } else if (yearValue > currentYear) {
            showFieldError(yearInput, 'Год не может быть больше текущего');
            hasErrors = true;
        }
        
        // 5. Валидация описания
        const descriptionInput = document.getElementById('editDescription');
        if (!formData.description || formData.description === '') {
            showFieldError(descriptionInput, 'Введите описание картины');
            hasErrors = true;
        } else if (formData.description.length < 10) {
            showFieldError(descriptionInput, 'Описание должно содержать минимум 10 символов');
            hasErrors = true;
        } else if (formData.description.length > 5000) {
            showFieldError(descriptionInput, 'Описание не должно превышать 5000 символов');
            hasErrors = true;
        }
        
        // 6. Валидация жанра
        const genreSelect = document.querySelector('.custom_select[data-select="edit-genre"]');
        if (!formData.genre_id || parseInt(formData.genre_id) <= 0) {
            showFieldError(genreSelect, 'Выберите жанр картины');
            hasErrors = true;
        }
        
        // 7. Валидация стиля
        const styleSelect = document.querySelector('.custom_select[data-select="edit-style"]');
        if (!formData.style_id || parseInt(formData.style_id) <= 0) {
            showFieldError(styleSelect, 'Выберите стиль написания');
            hasErrors = true;
        }
        
        // 8. Валидация эпохи
        const eraSelect = document.querySelector('.custom_select[data-select="edit-era"]');
        if (!formData.era_id || parseInt(formData.era_id) <= 0) {
            showFieldError(eraSelect, 'Выберите эпоху картины');
            hasErrors = true;
        }
        
        // 9. Валидация цены
        const priceInput = document.getElementById('editPriceYouGet');
        const priceValue = parseInt(formData.price);
        
        if (!formData.price || isNaN(priceValue) || priceValue <= 0) {
            showFieldError(priceInput, 'Укажите цену картины');
            hasErrors = true;
        } else if (priceValue < 100) {
            showFieldError(priceInput, 'Минимальная цена - 100 ₽');
            hasErrors = true;
        } else if (priceValue > 10000000) {
            showFieldError(priceInput, 'Максимальная цена - 10 000 000 ₽');
            hasErrors = true;
        }
        
        // === ПРОВЕРКА НАЛИЧИЯ ОШИБОК ===
        // Если есть хотя бы одна ошибка - останавливаем отправку
        if (hasErrors) {
            showToast('Исправьте ошибки в форме', 'error');
            return; // ВАЖНО: прерываем выполнение функции
        }
        
        // === ОТПРАВКА ДАННЫХ НА СЕРВЕР ===
        // Код выполнится только если валидация прошла успешно
        
        // Блокируем кнопку и показываем статус отправки
        const submitButton = this;
        submitButton.disabled = true;
        const originalText = submitButton.innerHTML;
        submitButton.innerHTML = '<span style="opacity: 0.7;">Отправка...</span>';
        
        try {
            // Формируем данные для отправки
            const data = new FormData();
            data.append('picture_id', pictureId);
            if (formData.image) {
                data.append('image', formData.image);
            }
            data.append('width', widthValue);
            data.append('height', heightValue);
            data.append('name', formData.name);
            data.append('technique', formData.technique);
            data.append('year', yearValue);
            data.append('description', formData.description);
            data.append('genre_id', formData.genre_id);
            data.append('style_id', formData.style_id);
            data.append('era_id', formData.era_id);
            data.append('price', priceValue);
            
            // Отправляем запрос на сервер
            const response = await fetch('api_edit_picture.php', {
                method: 'POST',
                body: data
            });
            
            // Проверяем ответ от сервера
            if (!response.ok) {
                throw new Error('Ошибка сервера: ' + response.status);
            }
            
            const result = await response.json();
            
            // Обрабатываем результат
            if (result.success) {
                // === УСПЕХ: ПОКАЗЫВАЕМ МОДАЛЬНОЕ ОКНО ===
                document.getElementById('editSuccessModal').style.display = 'flex';
            } else {
                // Показываем ошибку от сервера
                showToast(result.message || 'Ошибка при редактировании картины', 'error');
                submitButton.disabled = false;
                submitButton.innerHTML = originalText;
            }
        } catch (error) {
            // Обработка ошибок подключения
            console.error('Ошибка при отправке:', error);
            showToast('Ошибка подключения к серверу', 'error');
            submitButton.disabled = false;
            submitButton.innerHTML = originalText;
        }
    });

    document.getElementById('editSuccessOkBtn').addEventListener('click', function() {
        window.location.href = 'account.php';
    });
    </script>
</body>
</html>





