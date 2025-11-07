<?php
session_start();
require_once 'db.php';

// Проверка авторизации
if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Необходима авторизация']);
    exit;
}

$response = ['success' => false, 'message' => ''];

try {
    // Получение данных из POST
    $width = intval($_POST['width'] ?? 0);
    $height = intval($_POST['height'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $technique = trim($_POST['technique'] ?? '');
    $year = intval($_POST['year'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $genre_id = intval($_POST['genre_id'] ?? 0);
    $style_id = intval($_POST['style_id'] ?? 0);
    $era_id = intval($_POST['era_id'] ?? 0);
    $price = intval($_POST['price'] ?? 0);
    $user_id = $_SESSION['user_id'];
    
    // Валидация названия
    if (empty($name)) {
        throw new Exception('Введите название картины');
    }
    if (mb_strlen($name) < 3) {
        throw new Exception('Название должно содержать минимум 3 символа');
    }
    if (mb_strlen($name) > 255) {
        throw new Exception('Название не должно превышать 255 символов');
    }
    
    // Валидация размеров
    if ($width <= 0) {
        throw new Exception('Укажите ширину картины');
    }
    if ($height <= 0) {
        throw new Exception('Укажите высоту картины');
    }
    if ($width > 10000 || $height > 10000) {
        throw new Exception('Размеры картины слишком большие');
    }
    
    // Валидация техники
    if (empty($technique)) {
        throw new Exception('Укажите технику написания');
    }
    if (mb_strlen($technique) > 255) {
        throw new Exception('Техника не должна превышать 255 символов');
    }
    
    // Валидация года
    if ($year < 1000) {
        throw new Exception('Укажите корректный год написания');
    }
    if ($year > date('Y')) {
        throw new Exception('Год не может быть больше текущего');
    }
    
    // Валидация описания
    if (empty($description)) {
        throw new Exception('Введите описание картины');
    }
    if (mb_strlen($description) < 10) {
        throw new Exception('Описание должно содержать минимум 10 символов');
    }
    if (mb_strlen($description) > 5000) {
        throw new Exception('Описание не должно превышать 5000 символов');
    }
    
    // Валидация категорий
    if ($genre_id <= 0) {
        throw new Exception('Выберите жанр картины');
    }
    if ($style_id <= 0) {
        throw new Exception('Выберите стиль написания');
    }
    if ($era_id <= 0) {
        throw new Exception('Выберите эпоху картины');
    }
    
    // Валидация цены
    if ($price <= 0) {
        throw new Exception('Укажите цену картины');
    }
    if ($price < 100) {
        throw new Exception('Минимальная цена - 100 ₽');
    }
    if ($price > 100000000) {
        throw new Exception('Цена слишком высокая');
    }
    
    // Обработка загрузки изображения
    if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Загрузите изображение картины');
    }
    
    $file = $_FILES['image'];
    $allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
    
    if (!in_array($file['type'], $allowed_types)) {
        throw new Exception('Допустимы только изображения (JPEG, PNG, WEBP)');
    }
    
    // Проверка размера (макс 10МБ)
    if ($file['size'] > 10 * 1024 * 1024) {
        throw new Exception('Размер файла не должен превышать 10МБ');
    }
    
    // Создание директории если не существует
    $upload_dir = 'uploads/pictures/';
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    
    // Генерация уникального имени файла
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid('picture_') . '_' . time() . '.' . $ext;
    $filepath = $upload_dir . $filename;
    
    // Перемещение загруженного файла
    if (!move_uploaded_file($file['tmp_name'], $filepath)) {
        throw new Exception('Ошибка при загрузке файла');
    }
    
    // Сохранение в БД
    $stmt = $pdo->prepare("
        INSERT INTO pictures 
        (user_id, img, width, height, name, technique, year, description, genre_id, style_id, era_id, price, status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')
    ");
    
    $stmt->execute([
        $user_id,
        $filepath,
        $width,
        $height,
        $name,
        $technique,
        $year,
        $description,
        $genre_id,
        $style_id,
        $era_id,
        $price
    ]);
    
    $picture_id = $pdo->lastInsertId();
    
    // Обновление счетчика картин у пользователя
    $stmt = $pdo->prepare("UPDATE users SET pictures_count = pictures_count + 1 WHERE id = ?");
    $stmt->execute([$user_id]);
    
    $response['success'] = true;
    $response['message'] = 'Картина отправлена на модерацию';
    $response['picture_id'] = $picture_id;
    
} catch (Exception $e) {
    $response['success'] = false;
    $response['message'] = $e->getMessage();
} catch (PDOException $e) {
    $response['success'] = false;
    $response['message'] = 'Ошибка базы данных';
    error_log('DB Error in add_picture: ' . $e->getMessage());
}

header('Content-Type: application/json');
echo json_encode($response, JSON_UNESCAPED_UNICODE);
?>

