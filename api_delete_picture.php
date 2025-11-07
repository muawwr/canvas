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
    $picture_id = intval($_POST['picture_id'] ?? 0);
    $user_id = $_SESSION['user_id'];
    
    if ($picture_id <= 0) {
        throw new Exception('Неверный ID картины');
    }
    
    // Проверяем, что картина принадлежит пользователю
    $stmt = $pdo->prepare("SELECT id, img, user_id FROM pictures WHERE id = ?");
    $stmt->execute([$picture_id]);
    $picture = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$picture) {
        throw new Exception('Картина не найдена');
    }
    
    if ($picture['user_id'] != $user_id) {
        throw new Exception('У вас нет прав на удаление этой картины');
    }
    
    // Удаляем файл изображения
    if (file_exists($picture['img'])) {
        unlink($picture['img']);
    }
    
    // Удаляем запись из БД
    $stmt = $pdo->prepare("DELETE FROM pictures WHERE id = ?");
    $stmt->execute([$picture_id]);
    
    // Уменьшаем счетчик картин у пользователя
    $stmt = $pdo->prepare("UPDATE users SET pictures_count = GREATEST(0, pictures_count - 1) WHERE id = ?");
    $stmt->execute([$user_id]);
    
    $response['success'] = true;
    $response['message'] = 'Картина успешно удалена';
    
} catch (Exception $e) {
    $response['success'] = false;
    $response['message'] = $e->getMessage();
} catch (PDOException $e) {
    $response['success'] = false;
    $response['message'] = 'Ошибка базы данных';
    error_log('DB Error in delete_picture: ' . $e->getMessage());
}

header('Content-Type: application/json');
echo json_encode($response, JSON_UNESCAPED_UNICODE);
?>

