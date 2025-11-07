<?php
require_once 'db.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $genres = $pdo->query("SELECT * FROM genres ORDER BY name")->fetchAll();
    $styles = $pdo->query("SELECT * FROM styles ORDER BY name")->fetchAll();
    $eras = $pdo->query("SELECT * FROM era ORDER BY name")->fetchAll();
    
    echo json_encode([
        'success' => true,
        'genres' => $genres,
        'styles' => $styles,
        'eras' => $era
    ], JSON_UNESCAPED_UNICODE);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Ошибка при получении категорий'
    ], JSON_UNESCAPED_UNICODE);
}
?>

