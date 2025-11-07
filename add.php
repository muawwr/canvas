<?php
session_start();
require_once 'check_auth.php';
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
    <div class="add_steps">
        <div class="add_step active" data-step-indicator="1">
            <span class="step_number">1</span>
        </div>
        <div class="step_line" data-step-line="1"></div>
        <div class="add_step" data-step-indicator="2">
            <span class="step_number">2</span>
        </div>
        <div class="step_line" data-step-line="2"></div>
        <div class="add_step" data-step-indicator="3">
            <span class="step_number">3</span>
        </div>
        <div class="step_line" data-step-line="3"></div>
        <div class="add_step" data-step-indicator="4">
            <span class="step_number">₽</span>
        </div>
        <div class="step_line end" data-step-line="4"></div>
    </div>
    <main class="add_main container">
        <!-- Step 1 Modal -->
        <div class="add_modal active" data-step="1">
            <div class="add_modal_content">
                <h1 class="add_title">Загрузка картины</h1>
                <p class="add_subtitle">Заполните форму и загрузите изображение, чтобы добавить <br> картину в галерею.</p>
                    <div class="add_line"></div>

                <!-- Upload Area -->
                <div class="add_upload_area">
                    <div class="upload_icon">
                        <img src="assets/images/add/Upload.svg" alt="Upload">
                    </div>
                    <p class="upload_text">Перетащите файл или загрузите</p>
                    <input type="file" id="imageUpload" class="upload_input" accept="image/*">
                </div>

                <!-- Image Size -->
                <div class="add_section">
                    <label class="add_label">Размер картины</label>
                    <div class="add_size_inputs">
                        <input type="number" id="pictureWidth" class="add_input" placeholder="Ширина" min="1">
                        <span class="size_separator">x</span>
                        <input type="number" id="pictureHeight" class="add_input" placeholder="Высота" min="1">
                    </div>
                </div>

                <!-- Image Title -->
                <div class="add_section">
                    <label class="add_label">Название картины</label>
                    <input type="text" id="pictureName" class="add_input add_input_full" placeholder="Введите название картины">
                </div>

                <!-- Buttons -->
                <div class="add_buttons">
                    <button class="add_btn add_btn_cancel">Отмена</button>
                    <button class="add_btn add_btn_next" data-next="2">
                        Следующий шаг
                        <img src="assets/images/add/Right.svg" alt="Next">
                    </button>
                </div>
            </div>
        </div>

        <!-- Step 2 Modal -->
        <div class="add_modal" data-step="2">
            <div class="add_modal_content">
                <h1 class="add_title">Шаг 2</h1>
                <p class="add_subtitle">Заполните дополнительную информацию о картине</p>
                <div class="add_line"></div>

                <!-- Technique and Year -->
                <div class="add_row">
                    <div class="add_section add_section_half">
                        <label class="add_label">Техника написания</label>
                        <input type="text" id="pictureTechnique" class="add_input" placeholder="Гуашь, пастель">
                    </div>
                    <div class="add_section add_section_half">
                        <label class="add_label">Год написания</label>
                        <input type="number" id="pictureYear" class="add_input" placeholder="ГГГГ" min="1000" max="2100">
                    </div>
                </div>

                <!-- Description -->
                <div class="add_section">
                    <label class="add_label">Описание картины</label>
                    <textarea id="pictureDescription" class="add_textarea" placeholder="Введите описание картины"></textarea>
                </div>

                <!-- Buttons -->
                <div class="add_buttons">
                    <button class="add_btn add_btn_back" data-prev="1">
                        <img src="assets/images/add/Left.svg" alt="Back">
                        Назад
                    </button>
                    <button class="add_btn add_btn_next" data-next="3">
                        Следующий шаг
                        <img src="assets/images/add/Right.svg" alt="Next">
                    </button>
                </div>
            </div>
        </div>

        <!-- Step 3 Modal -->
        <div class="add_modal" data-step="3">
            <div class="add_modal_content">
                <h1 class="add_title">Шаг 3</h1>
                <p class="add_subtitle">Заполните данные о стиле, жанре и временном периоде</p>
                <div class="add_line"></div>

                <!-- Genre -->
                <div class="add_section">
                    <label class="add_label">Жанр</label>
                    <div class="custom_select" data-select="genre">
                        <div class="custom_select_trigger">
                            <span class="custom_select_text">Выберите жанр вашей картины</span>
                            <img src="assets/images/add/Arrow.svg" alt="Arrow" class="select_arrow">
                        </div>
                        <div class="custom_select_options">
                            <?php foreach ($genres as $genre): ?>
                            <button class="custom_select_option" data-value="<?php echo $genre['id']; ?>"><?php echo htmlspecialchars($genre['name']); ?></button>
                            <?php endforeach; ?>
                            <?php if (empty($genres)): ?>
                            <button class="custom_select_option" disabled>Жанры не добавлены</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Style -->
                <div class="add_section">
                    <label class="add_label">Стиль</label>
                    <div class="custom_select" data-select="style">
                        <div class="custom_select_trigger">
                            <span class="custom_select_text">Выберите стиль написания</span>
                            <img src="assets/images/add/Arrow.svg" alt="Arrow" class="select_arrow">
                        </div>
                        <div class="custom_select_options">
                            <?php foreach ($styles as $style): ?>
                            <button class="custom_select_option" data-value="<?php echo $style['id']; ?>"><?php echo htmlspecialchars($style['name']); ?></button>
                            <?php endforeach; ?>
                            <?php if (empty($styles)): ?>
                            <button class="custom_select_option" disabled>Стили не добавлены</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Era -->
                <div class="add_section">
                    <label class="add_label">Эпоха</label>
                    <div class="custom_select" data-select="era">
                        <div class="custom_select_trigger">
                            <span class="custom_select_text">Выбери эпоху картины</span>
                            <img src="assets/images/add/Arrow.svg" alt="Arrow" class="select_arrow">
                        </div>
                        <div class="custom_select_options">
                            <?php foreach ($eras as $era): ?>
                            <button class="custom_select_option" data-value="<?php echo $era['id']; ?>"><?php echo htmlspecialchars($era['name']); ?></button>
                            <?php endforeach; ?>
                            <?php if (empty($eras)): ?>
                            <button class="custom_select_option" disabled>Эпохи не добавлены</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="add_buttons">
                    <button class="add_btn add_btn_back" data-prev="2">
                        <img src="assets/images/add/Left.svg" alt="Back">
                        Назад
                    </button>
                    <button class="add_btn add_btn_next" data-next="4">
                        Следующий шаг
                        <img src="assets/images/add/Right.svg" alt="Next">
                    </button>
                </div>
            </div>
        </div>

        <!-- Step 4 Modal -->
        <div class="add_modal" data-step="4">
            <div class="add_modal_content">
                <h1 class="add_title">Расчет стоимости</h1>
                <p class="add_subtitle">Заполните данные о желаемой цене</p>
                <div class="add_line"></div>

                <!-- Price You Get -->
                <div class="add_section">
                    <div class="add_price_header">
                        <label class="add_label">Цена, ₽</label>
                        <span class="add_price_hint">Сколько вы получите</span>
                    </div>
                    <input type="text" class="add_input add_input_full" placeholder="Введите цену вашей картины" id="priceYouGet">
                </div>

                <!-- Price Buyer Pays -->
                <div class="add_section">
                    <div class="add_price_header">
                        <label class="add_label">Цена, ₽</label>
                        <span class="add_price_hint">Сколько заплатит покупатель (с комиссией)</span>
                    </div>
                    <input type="text" class="add_input add_input_full" placeholder="Введите сколько оплатит покупатель" id="priceBuyerPays" readonly>
                </div>

                <!-- Agreement Checkbox -->
                <div class="add_agreement">
                    <label class="add_checkbox">
                        <input type="checkbox" id="agreeTerms">
                        <span class="checkbox_custom"></span>
                        <span class="checkbox_text">Я принимаю условия <a href="#" class="agreement_link">Соглашение пользователя КАНВАС</a></span>
                    </label>
                </div>

                <!-- Buttons -->
                <div class="add_buttons">
                    <button class="add_btn add_btn_back" data-prev="3">
                        <img src="assets/images/add/Left.svg" alt="Back">
                        Назад
                    </button>
                    <button class="add_btn add_btn_submit">
                        Выставить на продажу
                    </button>
                </div>
            </div>
        </div>
    </main>

    <!-- Success Modal -->
    <div class="success_modal_overlay" id="successModal">
        <div class="success_modal">
            <div class="success_icon">
                <img src="assets/images/add/Success.svg" alt="Success">
            </div>
            <h2 class="success_title">Ваша картина будет выставлена<br>в галерею после модерации</h2>
            <button class="success_btn" id="successOkBtn">OK!</button>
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
    @keyframes slideIn {
        from { transform: translateX(400px); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideOut {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(400px); opacity: 0; }
    }
    .success_modal_overlay.active {
        display: flex !important;
    }
    .error-message {
        color: #C76060;
        font-size: 13px;
        font-family: 'InterTight', sans-serif;
        display: block;
        margin-top: 5px;
        margin-bottom: 10px;
        padding-left: 5px;
    }
    .add_input.input-error, .add_textarea.input-error {
        border: 2px solid #C76060 !important;
    }
    .add_upload_area.input-error {
        border: 2px solid #C76060 !important;
    }
    .custom_select.input-error .custom_select_trigger {
        border: 2px solid #C76060 !important;
    }
    </style>

    <script>
    // Функция показа toast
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
    
    // Функция отображения ошибки под полем
    function showFieldError(element, message) {
        // Удаляем предыдущую ошибку если есть
        clearFieldError(element);
        
        // Добавляем класс ошибки к элементу
        element.classList.add('input-error');
        
        // Создаем элемент с сообщением об ошибке
        const errorSpan = document.createElement('span');
        errorSpan.className = 'error-message';
        errorSpan.textContent = message;
        
        // Определяем куда вставлять ошибку
        let insertAfter = element;
        
        // Для полей ширины и высоты вставляем после контейнера .add_size_inputs
        if (element.id === 'pictureWidth' || element.id === 'pictureHeight') {
            const sizeContainer = element.closest('.add_size_inputs');
            if (sizeContainer) {
                insertAfter = sizeContainer;
            }
        }
        
        // Вставляем после элемента
        if (insertAfter.parentElement) {
            insertAfter.parentElement.insertBefore(errorSpan, insertAfter.nextSibling);
        }
    }
    
    // Функция очистки ошибки поля
    function clearFieldError(element) {
        // Для полей ширины и высоты ищем ошибку после контейнера .add_size_inputs
        if (element.id === 'pictureWidth' || element.id === 'pictureHeight') {
            element.classList.remove('input-error');
            const sizeContainer = element.closest('.add_size_inputs');
            if (sizeContainer) {
                const errorMessage = sizeContainer.parentElement.querySelector('.error-message');
                if (errorMessage) {
                    errorMessage.remove();
                }
                return;
            }
        }
        
        // Для остальных полей
        element.classList.remove('input-error');
        const errorMessage = element.parentElement.querySelector('.error-message');
        if (errorMessage) {
            errorMessage.remove();
        }
    }
    
    // Функция очистки всех ошибок
    function clearAllErrors() {
        document.querySelectorAll('.error-message').forEach(el => el.remove());
        document.querySelectorAll('.input-error').forEach(el => el.classList.remove('input-error'));
    }

    // Хранилище данных формы
    const formData = {
        image: null,
        width: '',
        height: '',
        name: '',
        technique: '',
        year: '',
        description: '',
        genre_id: '',
        style_id: '',
        era_id: '',
        price: ''
    };

    // Обработка загрузки изображения
    document.getElementById('imageUpload').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            formData.image = file;
            const uploadArea = document.querySelector('.add_upload_area');
            uploadArea.style.border = '2px solid #FBFF83';
            document.querySelector('.upload_text').textContent = file.name;
            // Очищаем ошибку при загрузке файла
            clearFieldError(uploadArea);
        }
    });
    
    // Очистка ошибок при вводе в поля
    document.getElementById('pictureWidth').addEventListener('input', function() {
        clearFieldError(this);
    });
    
    document.getElementById('pictureHeight').addEventListener('input', function() {
        clearFieldError(this);
    });
    
    document.getElementById('pictureName').addEventListener('input', function() {
        clearFieldError(this);
    });
    
    document.getElementById('pictureTechnique').addEventListener('input', function() {
        clearFieldError(this);
    });
    
    document.getElementById('pictureYear').addEventListener('input', function() {
        clearFieldError(this);
    });
    
    document.getElementById('pictureDescription').addEventListener('input', function() {
        clearFieldError(this);
    });
    
    document.getElementById('priceYouGet').addEventListener('input', function() {
        clearFieldError(this);
    });

    // Сохранение данных при переходе между шагами
    function saveCurrentStepData() {
        // Шаг 1
        formData.width = document.getElementById('pictureWidth')?.value || '';
        formData.height = document.getElementById('pictureHeight')?.value || '';
        formData.name = document.getElementById('pictureName')?.value || '';
        
        // Шаг 2
        formData.technique = document.getElementById('pictureTechnique')?.value || '';
        formData.year = document.getElementById('pictureYear')?.value || '';
        formData.description = document.getElementById('pictureDescription')?.value || '';
        
        // Шаг 4
        formData.price = document.getElementById('priceYouGet')?.value || '';
    }
    
    // Валидация Шага 1
    function validateStep1() {
        clearAllErrors();
        let hasErrors = false;
        
        // Сохраняем данные
        saveCurrentStepData();
        
        // Валидация изображения
        const uploadArea = document.querySelector('.add_upload_area');
        if (!formData.image) {
            showFieldError(uploadArea, 'Загрузите изображение картины');
            hasErrors = true;
        }
        
        // Валидация ширины и высоты
        const widthInput = document.getElementById('pictureWidth');
        const heightInput = document.getElementById('pictureHeight');
        const widthValue = parseInt(formData.width) || 0;
        const heightValue = parseInt(formData.height) || 0;
        
        let sizeError = false;
        let sizeErrorMessage = '';
        let addHeightError = false;
        
        if ((!formData.width || widthValue <= 0) && (!formData.height || heightValue <= 0)) {
            sizeErrorMessage = 'Укажите ширину и высоту картины';
            addHeightError = true;
            sizeError = true;
        } else if (!formData.width || widthValue <= 0) {
            sizeErrorMessage = 'Укажите ширину картины';
            sizeError = true;
        } else if (!formData.height || heightValue <= 0) {
            sizeErrorMessage = 'Укажите высоту картины';
            addHeightError = true;
            sizeError = true;
        }
        
        if (sizeError) {
            showFieldError(widthInput, sizeErrorMessage);
            // Если нужно выделить и высоту, добавляем класс после вызова showFieldError
            if (addHeightError) {
                heightInput.classList.add('input-error');
            }
            hasErrors = true;
        }
        
        // Валидация названия
        const nameInput = document.getElementById('pictureName');
        if (!formData.name || formData.name.trim() === '') {
            showFieldError(nameInput, 'Введите название картины');
            hasErrors = true;
        } else if (formData.name.length < 3) {
            showFieldError(nameInput, 'Название должно содержать минимум 3 символа');
            hasErrors = true;
        }
        
        return !hasErrors;
    }
    
    // Валидация Шага 2
    function validateStep2() {
        clearAllErrors();
        let hasErrors = false;
        
        // Сохраняем данные
        saveCurrentStepData();
        
        // Валидация техники
        const techniqueInput = document.getElementById('pictureTechnique');
        if (!formData.technique || formData.technique.trim() === '') {
            showFieldError(techniqueInput, 'Укажите технику написания');
            hasErrors = true;
        }
        
        // Валидация года
        const yearInput = document.getElementById('pictureYear');
        const currentYear = new Date().getFullYear();
        if (!formData.year || formData.year < 1000) {
            showFieldError(yearInput, 'Укажите корректный год');
            hasErrors = true;
        } else if (formData.year > currentYear) {
            showFieldError(yearInput, 'Год не может быть больше текущего');
            hasErrors = true;
        }
        
        // Валидация описания
        const descriptionInput = document.getElementById('pictureDescription');
        if (!formData.description || formData.description.trim() === '') {
            showFieldError(descriptionInput, 'Введите описание картины');
            hasErrors = true;
        } else if (formData.description.length < 10) {
            showFieldError(descriptionInput, 'Описание должно содержать минимум 10 символов');
            hasErrors = true;
        }
        
        return !hasErrors;
    }
    
    // Валидация Шага 3
    function validateStep3() {
        clearAllErrors();
        let hasErrors = false;
        
        // Валидация жанра
        const genreSelect = document.querySelector('.custom_select[data-select="genre"]');
        if (!formData.genre_id) {
            showFieldError(genreSelect, 'Выберите жанр картины');
            hasErrors = true;
        }
        
        // Валидация стиля
        const styleSelect = document.querySelector('.custom_select[data-select="style"]');
        if (!formData.style_id) {
            showFieldError(styleSelect, 'Выберите стиль написания');
            hasErrors = true;
        }
        
        // Валидация эпохи
        const eraSelect = document.querySelector('.custom_select[data-select="era"]');
        if (!formData.era_id) {
            showFieldError(eraSelect, 'Выберите эпоху картины');
            hasErrors = true;
        }
        
        return !hasErrors;
    }

    // Сохранение выбранных категорий
    document.querySelectorAll('.custom_select_option').forEach(option => {
        option.addEventListener('click', function() {
            const select = this.closest('.custom_select');
            const selectType = select.getAttribute('data-select');
            const value = this.getAttribute('data-value');
            
            if (selectType === 'genre') formData.genre_id = value;
            else if (selectType === 'style') formData.style_id = value;
            else if (selectType === 'era') formData.era_id = value;
            
            // Очищаем ошибку при выборе значения
            clearFieldError(select);
        });
    });

    // Автоматический расчет цены с комиссией (10%)
    document.getElementById('priceYouGet').addEventListener('input', function() {
        const price = parseFloat(this.value) || 0;
        const commission = price * 0.1;
        const total = price + commission;
        document.getElementById('priceBuyerPays').value = Math.round(total);
    });
    
    // Перехват кнопок "Следующий шаг" для валидации
    document.querySelectorAll('[data-next]').forEach(button => {
        button.addEventListener('click', function(e) {
            const nextStep = this.getAttribute('data-next');
            let isValid = false;
            
            // Определяем текущий шаг и валидируем
            if (nextStep === '2') {
                isValid = validateStep1();
            } else if (nextStep === '3') {
                isValid = validateStep2();
            } else if (nextStep === '4') {
                isValid = validateStep3();
            }
            
            // Если валидация не прошла, останавливаем переход
            if (!isValid) {
                e.stopImmediatePropagation();
                e.preventDefault();
                showToast('Заполните все обязательные поля', 'error');
                return false;
            }
        }, true); // Используем capture phase чтобы перехватить событие раньше
    });
    
    // Очистка ошибок при переходе назад
    document.querySelectorAll('[data-prev]').forEach(button => {
        button.addEventListener('click', function() {
            clearAllErrors();
        });
    });

    // Обработка отправки формы
    document.querySelector('.add_btn_submit').addEventListener('click', async function() {
        // Сохраняем текущие данные
        saveCurrentStepData();
        
        // Очищаем предыдущие ошибки
        clearAllErrors();
        
        let hasErrors = false;
        
        // Проверка согласия
        if (!document.getElementById('agreeTerms').checked) {
            showToast('Необходимо принять условия соглашения', 'error');
            return;
        }
        
        // Валидация цены (шаг 4)
        const priceInput = document.getElementById('priceYouGet');
        if (!formData.price || formData.price <= 0) {
            showFieldError(priceInput, 'Укажите цену картины');
            hasErrors = true;
        } else if (formData.price < 100) {
            showFieldError(priceInput, 'Минимальная цена - 100 ₽');
            hasErrors = true;
        }
        
        // Если есть ошибки - не отправляем форму
        if (hasErrors) {
            showToast('Исправьте ошибки в форме', 'error');
            return;
        }
        
        // Создаем FormData для отправки
        const data = new FormData();
        data.append('image', formData.image);
        data.append('width', formData.width);
        data.append('height', formData.height);
        data.append('name', formData.name);
        data.append('technique', formData.technique);
        data.append('year', formData.year);
        data.append('description', formData.description);
        data.append('genre_id', formData.genre_id);
        data.append('style_id', formData.style_id);
        data.append('era_id', formData.era_id);
        data.append('price', formData.price);
        
        // Отключаем кнопку
        this.disabled = true;
        this.textContent = 'Отправка...';
        
        try {
            const response = await fetch('api_add_picture.php', {
                method: 'POST',
                body: data
            });
            
            const result = await response.json();
            
            if (result.success) {
                // Показываем модальное окно успеха
                document.getElementById('successModal').classList.add('active');
            } else {
                showToast(result.message || 'Ошибка при добавлении', 'error');
                this.disabled = false;
                this.textContent = 'Выставить на продажу';
            }
        } catch (error) {
            showToast('Ошибка подключения к серверу', 'error');
            console.error('Error:', error);
            this.disabled = false;
            this.textContent = 'Выставить на продажу';
        }
    });

    // Закрытие успешного модального окна
    document.getElementById('successOkBtn').addEventListener('click', function() {
        window.location.href = 'account.php';
    });

    // Кнопка "Отмена"
    document.querySelector('.add_btn_cancel')?.addEventListener('click', function() {
        window.location.href = 'main.php';
    });
    </script>
</body>

</html>





