<?php
session_start();
require_once 'db.php';

// Проверка авторизации и прав администратора
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 2) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Доступ запрещен']);
    exit;
}

$response = ['success' => false, 'message' => ''];

try {
    $action = $_POST['action'] ?? '';
    $type = $_POST['type'] ?? '';
    
    // Определяем таблицу
    $table = '';
    switch ($type) {
        case 'genre':
            $table = 'genres';
            break;
        case 'style':
            $table = 'styles';
            break;
        case 'era':
            $table = 'eras';
            break;
        default:
            throw new Exception('Неверный тип категории');
    }
    
    if ($action === 'add') {
        $name = trim($_POST['name'] ?? '');
        
        if (empty($name)) {
            throw new Exception('Название категории не может быть пустым');
        }
        
        if (mb_strlen($name) > 255) {
            throw new Exception('Название слишком длинное (максимум 255 символов)');
        }
        
        // Проверка на дубликаты
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM {$table} WHERE name = ?");
        $stmt->execute([$name]);
        if ($stmt->fetchColumn() > 0) {
            throw new Exception('Такая категория уже существует');
        }
        
        // Добавление категории
        $stmt = $pdo->prepare("INSERT INTO {$table} (name) VALUES (?)");
        $stmt->execute([$name]);
        
        $response['success'] = true;
        $response['message'] = 'Категория успешно добавлена';
        $response['id'] = $pdo->lastInsertId();
        
    } elseif ($action === 'delete') {
        $id = intval($_POST['id'] ?? 0);
        
        if ($id <= 0) {
            throw new Exception('Неверный ID категории');
        }
        
        // Удаление категории
        $stmt = $pdo->prepare("DELETE FROM {$table} WHERE id = ?");
        $stmt->execute([$id]);
        
        if ($stmt->rowCount() > 0) {
            $response['success'] = true;
            $response['message'] = 'Категория успешно удалена';
        } else {
            throw new Exception('Категория не найдена');
        }
        
    } else {
        throw new Exception('Неверное действие');
    }
    
} catch (Exception $e) {
    $response['success'] = false;
    $response['message'] = $e->getMessage();
} catch (PDOException $e) {
    $response['success'] = false;
    $response['message'] = 'Ошибка базы данных: ' . $e->getMessage();
}

header('Content-Type: application/json');
echo json_encode($response, JSON_UNESCAPED_UNICODE);
?>
