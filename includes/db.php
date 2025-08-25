<?php
// Параметры подключения к базе данных
$host = 'MySQL-8.2'; // Хост базы данных
$dbname = 'expandify_blog'; // Имя базы данных
$username = 'root'; // Имя пользователя MySQL (по умолчанию root)
$password = ''; // Пароль (по умолчанию пустой)

try {
    // Создаем подключение к базе данных
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    // Устанавливаем режим обработки ошибок
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Выводим сообщение об ошибке, если подключение не удалось
    die("Ошибка подключения к базе данных: " . $e->getMessage());
}
?>