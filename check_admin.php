<?php
// Проверка прав администратора
// Роли: 1 - обычный пользователь, 2 - администратор

session_start();

// Проверка на авторизацию
if (!isset($_SESSION['user_id'])) {
    header('Location: auth.php');
    exit;
}

// Проверка роли администратора
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 2) {
    // Если не администратор - показываем 404
    header('HTTP/1.0 404 Not Found');
    include('404.php');
    exit;
}
?>

