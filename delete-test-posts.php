<?php
require_once 'includes/db.php';

$uploadBasePath = __DIR__ . '/assets/images/posts/';

// Получаем все ID постов
$stmt = $pdo->query("SELECT id FROM posts");
$postIds = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Удаляем папки изображений постов
foreach ($postIds as $postId) {
    $folder = $uploadBasePath . $postId;

    if (is_dir($folder)) {
        $files = glob("$folder/*");
        foreach ($files as $file) {
            if (is_file($file)) {
                unlink($file);
            }
        }
        rmdir($folder);
    }
}

// Удаляем посты из БД
$pdo->exec("DELETE FROM posts");
$pdo->exec("ALTER TABLE posts AUTO_INCREMENT = 1");

// Очистка папки temp (если существует)
$tempPath = $uploadBasePath . 'temp/';
if (is_dir($tempPath)) {
    $tempFiles = glob($tempPath . '*');
    foreach ($tempFiles as $file) {
        if (is_file($file)) {
            unlink($file);
        }
    }
    @rmdir($tempPath); // удалим папку, если она пуста
}

echo "<p style='color: green;'>Все посты и изображения удалены, включая временные.</p>";
