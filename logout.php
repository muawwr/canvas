<?php
session_start();

// Уничтожаем все данные сессии
$_SESSION = [];

// Уничтожаем сессию
session_destroy();

// Удаляем cookie сессии
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// Перенаправляем на страницу авторизации
header('Location: auth.php');
exit;
?>

