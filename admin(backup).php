<?php
include 'includes/db.php';

$successMessage = null;

if (isset($_POST['submit'])) {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    $stmt = $pdo->prepare("INSERT INTO posts (title, content, created_at) VALUES (?, ?, NOW())");
    $stmt->execute([$title, $content]);

    $postId = $pdo->lastInsertId();

    if (!empty($_FILES['image']['tmp_name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
        $fileType = mime_content_type($_FILES['image']['tmp_name']);

        if (in_array($fileType, $allowedTypes)) {
            $uploadDir = "assets/images/posts/$postId/";
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $imagePath = $uploadDir . 'cover.jpg';
            move_uploaded_file($_FILES['image']['tmp_name'], $imagePath);

            $stmt = $pdo->prepare("UPDATE posts SET image = ? WHERE id = ?");
            $stmt->execute(['cover.jpg', $postId]);
        } else {
            echo "<p style='color: red;'>Недопустимый тип файла. Разрешены только JPG, PNG, WEBP.</p>";
        }
    }

    $successMessage = "Пост успешно добавлен!";
}
?>

<!-- Контейнер для сообщения -->
<p id="successMessage" style="display: none; color: green;">Пост успешно добавлен!</p>

<!-- Форма -->
<form id="postForm" action="admin.php" method="post" enctype="multipart/form-data">
    <input type="text" name="title" placeholder="Заголовок" required><br>
    <textarea name="content" placeholder="Текст поста" required></textarea><br>
    <input type="file" name="image" accept="image/*"><br>
    <button type="submit" name="submit">Сохранить пост</button>
</form>


<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('postForm');
        const message = document.getElementById('successMessage');

        <?php if ($successMessage): ?>
        // Показываем сообщение
        message.style.display = 'block';

        // Скрываем сообщение через 3 секунды
        setTimeout(() => {
            message.style.display = 'none';
        }, 2000);

        // Очищаем форму
        form.reset();
        <?php endif; ?>
    });
</script>

