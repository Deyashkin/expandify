<?php
include 'includes/db.php';

// Тест запроса
try {
    $query = "SELECT 1";
    $stmt = $pdo->query($query);
    echo "Подключение успешно!";
} catch (PDOException $e) {
    die("Ошибка выполнения запроса: " . $e->getMessage());
}
?>