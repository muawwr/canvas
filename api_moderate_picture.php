<?php
session_start();
require_once 'db.php';

// Проверка прав администратора
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 2) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Доступ запрещен']);
    exit;
}

$response = ['success' => false, 'message' => ''];

try {
    $action = $_POST['action'] ?? '';
    $picture_id = intval($_POST['picture_id'] ?? 0);
    
    if ($picture_id <= 0) {
        throw new Exception('Неверный ID картины');
    }
    
    if ($action === 'approve') {
        // Одобрение картины
        $stmt = $pdo->prepare("UPDATE pictures SET status = 'approved' WHERE id = ?");
        $stmt->execute([$picture_id]);
        
        $response['success'] = true;
        $response['message'] = 'Картина одобрена';
        
    } elseif ($action === 'reject') {
        // Отклонение картины
        $stmt = $pdo->prepare("UPDATE pictures SET status = 'rejected' WHERE id = ?");
        $stmt->execute([$picture_id]);
        
        // Уменьшаем счетчик картин у пользователя
        $stmt = $pdo->prepare("
            UPDATE users u
            INNER JOIN pictures p ON p.user_id = u.id
            SET u.pictures_count = GREATEST(0, u.pictures_count - 1)
            WHERE p.id = ?
        ");
        $stmt->execute([$picture_id]);
        
        $response['success'] = true;
        $response['message'] = 'Картина отклонена';
        
    } else {
        throw new Exception('Неверное действие');
    }
    
} catch (Exception $e) {
    $response['success'] = false;
    $response['message'] = $e->getMessage();
} catch (PDOException $e) {
    $response['success'] = false;
    $response['message'] = 'Ошибка базы данных';
    error_log('DB Error in moderate_picture: ' . $e->getMessage());
}

header('Content-Type: application/json');
echo json_encode($response, JSON_UNESCAPED_UNICODE);
?>

