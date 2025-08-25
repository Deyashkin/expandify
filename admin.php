<?php
include 'includes/db.php';

$successMessage = null;
$postId = null;

function moveTempImagesToPost($content, $postId) {
    $tempPath = __DIR__ . "/assets/images/posts/temp/";
    $targetPath = __DIR__ . "/assets/images/posts/$postId/";

    if (!is_dir($tempPath)) return $content;
    if (!is_dir($targetPath)) mkdir($targetPath, 0755, true);

    preg_match_all('#/assets/images/posts/temp/(img_\d+\.(jpg|jpeg|png|webp))#i', $content, $matches);

    foreach ($matches[1] as $filename) {
        $source = $tempPath . $filename;
        $destination = $targetPath . $filename;

        if (file_exists($source)) {
            rename($source, $destination);
            $content = str_replace("/assets/images/posts/temp/$filename", "/assets/images/posts/$postId/$filename", $content);
        }
    }

    // Удаляем temp-папку, если пуста
    if (is_dir($tempPath) && count(glob($tempPath . '*')) === 0) {
        rmdir($tempPath);
    }

    return $content;
}

if (isset($_POST['submit'])) {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    // 1. Создаём пост с временным пустым content
    $stmt = $pdo->prepare("INSERT INTO posts (title, content, created_at) VALUES (?, '', NOW())");
    $stmt->execute([$title]);
    $postId = $pdo->lastInsertId();

    // 2. Переносим изображения и обновляем пути в контенте
    $updatedContent = moveTempImagesToPost($content, $postId);

    // 3. Обновляем контент в базе
    $stmt = $pdo->prepare("UPDATE posts SET content = ? WHERE id = ?");
    $stmt->execute([$updatedContent, $postId]);

    // 4. Обложка поста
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

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Добавить пост</title>

    <!-- TinyMCE -->
    <script src="https://cdn.tiny.cloud/1/j07jv0r10vv0jm6sykd0nmey0l13we52qr2cgvyqfdm8e3dw/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            tinymce.init({
                selector: 'textarea[name="content"]',
                height: 400,
                menubar: false,
                plugins: 'image link lists code',
                toolbar: 'undo redo | styles | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist | image link code',
                automatic_uploads: true,
                images_upload_url: 'upload-image.php',
                images_upload_credentials: true,
            });
        });
    </script>

    <style>
        body {
            font-family: sans-serif;
            max-width: 800px;
            margin: 40px auto;
            padding: 0 20px;
        }
        input, textarea {
            width: 100%;
            padding: 8px;
            margin-bottom: 15px;
            font-size: 16px;
        }
        button {
            padding: 10px 18px;
            background-color: #007BFF;
            color: white;
            border: none;
            font-size: 16px;
            cursor: pointer;
            border-radius: 6px;
        }
        button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

<?php if ($successMessage): ?>
    <p id="successMessage" style="color: green;"><?= $successMessage ?></p>
<?php endif; ?>

<form id="postForm" action="admin.php" method="post" enctype="multipart/form-data">
    <input type="text" name="title" placeholder="Заголовок" required>
    <textarea name="content" placeholder="Текст поста"></textarea>

    <label>Обложка поста:</label>
    <input type="file" name="image" accept="image/*">

    <button type="submit" name="submit">Сохранить пост</button>
</form>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('postForm');
        const message = document.getElementById('successMessage');

        <?php if ($successMessage): ?>
        if (message) {
            message.style.display = 'block';
            setTimeout(() => {
                message.style.display = 'none';
            }, 3000);
        }

        if (form) form.reset();

        const editor = tinymce.get('content');
        if (editor) editor.setContent('');
        <?php endif; ?>
    });
</script>

</body>
</html>
