<?php
session_start();
require_once 'db.php';

header('Content-Type: application/json');
$response = ['success' => false, 'message' => ''];

// Проверка авторизации
if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Необходима авторизация']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $user_id = $_SESSION['user_id'];
        $name = trim($_POST['name'] ?? '');
        
        // Валидация имени
        if (empty($name)) {
            throw new Exception('Введите имя');
        }
        
        if (mb_strlen($name) < 2) {
            throw new Exception('Имя должно содержать минимум 2 символа');
        }
        
        if (mb_strlen($name) > 50) {
            throw new Exception('Имя не должно превышать 50 символов');
        }
        
        // Обработка загрузки аватара
        $avatar_path = null;
        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
            $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            $file_type = $_FILES['avatar']['type'];
            
            // Проверка типа файла
            if (!in_array($file_type, $allowed_types)) {
                throw new Exception('Допустимые форматы: JPG, PNG, GIF, WEBP');
            }
            
            // Проверка размера (макс 5 МБ)
            if ($_FILES['avatar']['size'] > 5 * 1024 * 1024) {
                throw new Exception('Размер изображения не должен превышать 5 МБ');
            }
            
            // Получаем старый аватар для удаления
            $stmt = $pdo->prepare("SELECT img FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $old_avatar = $stmt->fetchColumn();
            
            // Создаем директорию для аватаров, если ее нет
            $upload_dir = 'uploads/avatars/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            // Генерируем уникальное имя файла
            $extension = pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION);
            $filename = 'avatar_' . $user_id . '_' . time() . '.' . $extension;
            $avatar_path = $upload_dir . $filename;
            
            // Перемещаем загруженный файл
            if (!move_uploaded_file($_FILES['avatar']['tmp_name'], $avatar_path)) {
                throw new Exception('Ошибка при загрузке файла');
            }
            
            // Удаляем старый аватар, если он не стандартный
            if ($old_avatar && $old_avatar !== 'assets/images/account/mainUser.png' && file_exists($old_avatar)) {
                unlink($old_avatar);
            }
        }
        
        // Обновляем данные в БД
        if ($avatar_path) {
            // Обновляем имя и аватар
            $stmt = $pdo->prepare("UPDATE users SET name = ?, img = ? WHERE id = ?");
            $stmt->execute([$name, $avatar_path, $user_id]);
            
            // Обновляем аватар в сессии
            $_SESSION['user_img'] = $avatar_path;
            
            $response['avatar_url'] = $avatar_path;
        } else {
            // Обновляем только имя
            $stmt = $pdo->prepare("UPDATE users SET name = ? WHERE id = ?");
            $stmt->execute([$name, $user_id]);
        }
        
        // Обновляем имя в сессии
        $_SESSION['user_name'] = $name;
        
        $response['success'] = true;
        $response['message'] = 'Профиль успешно обновлен';
        
    } catch (Exception $e) {
        $response['success'] = false;
        $response['message'] = $e->getMessage();
    } catch (PDOException $e) {
        $response['success'] = false;
        $response['message'] = 'Ошибка базы данных';
        error_log('DB Error in api_update_profile: ' . $e->getMessage());
    }
} else {
    $response['message'] = 'Неверный метод запроса';
}

echo json_encode($response, JSON_UNESCAPED_UNICODE);
?>

