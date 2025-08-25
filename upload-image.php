<?php
header('Content-Type: application/json');

// Папка временного хранения
$uploadDir = __DIR__ . '/assets/images/posts/temp/';

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

if (!isset($_FILES['file'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Файл не найден']);
    exit;
}

$allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
$fileType = mime_content_type($_FILES['file']['tmp_name']);

if (!in_array($fileType, $allowedTypes)) {
    http_response_code(400);
    echo json_encode(['error' => 'Недопустимый тип файла']);
    exit;
}

// Сохраняем файл
$ext = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
$filename = 'img_' . uniqid() . '.' . $ext;
$filepath = $uploadDir . $filename;

if (move_uploaded_file($_FILES['file']['tmp_name'], $filepath)) {
    echo json_encode([
        'location' => '/assets/images/posts/temp/' . $filename
    ]);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Ошибка при сохранении файла']);
}
