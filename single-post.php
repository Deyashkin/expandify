<?php
include 'includes/db.php';

// Получаем ID из URL
$postId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Проверка ID
if ($postId <= 0) {
    die("Неверный ID поста.");
}

// Загружаем пост из базы
try {
    $stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
    $stmt->execute([$postId]);
    $post = $stmt->fetch();

    if (!$post) {
        die("Пост не найден.");
    }
} catch (PDOException $e) {
    die("Ошибка при загрузке поста: " . $e->getMessage());
}
?>

<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($post['title']) ?> - Expandify</title>
    <link rel="stylesheet" href="./assets/styles/main.css">
</head>
<body>

<?php include 'includes/header.php'; ?>

<main class="single-post" style="padding: 40px 20px; max-width: 800px; margin: auto;">

    <a href="blog.php" style="
    display: inline-block;
    margin: 20px auto 0;
    padding: 8px 16px;
    background-color: #f0f0f0;
    border-radius: 6px;
    text-decoration: none;
    color: #333;
    font-size: 14px;
    border: 1px solid #ccc;
    transition: background-color 0.2s ease;
">
        ← Назад в блог
    </a>


    <h1><?= htmlspecialchars($post['title']) ?></h1>

    <small style="color: #777;">Опубликовано: <?= $post['created_at'] ?></small><br><br>

    <?php if (!empty($post['image'])): ?>
        <img src="/assets/images/posts/<?= $post['id'] ?>/<?= htmlspecialchars($post['image']) ?>"
             alt="<?= htmlspecialchars($post['title']) ?>"
             style="max-width: 100%; height: auto; margin-bottom: 20px;">
    <?php endif; ?>

    <div class="post-content">
        <?= $post['content'] ?> <!-- не экранируем, так как HTML из TinyMCE -->
    </div>

</main>
<div class="modal-offer">
    <div class="modal-offer__form cta__form">
        <header class="cta__body">
            <h2 class="modal-zoom__title">Get Your Quote</h2>
            <div class="modal-zoom__subtitle">Enough about us,
                we want to hear your story
            </div>
        </header>
        <form class="cta-form"
              action=""
              method="post">
            <div class="cta-form__body">
                <input
                  class="field__input"
                  id="offer-form-name"
                  name="name"
                  type="text"
                  placeholder="Name"
                  required
                />
                <input class="field__input"
                       id="offer-form-phone"
                       name="phone"
                       type="text"
                       placeholder="Phone">
                <input class="field__input"
                       id="offer-form-email"
                       name="email"
                       type="text"
                       placeholder="Email">
                <textarea class="field__textarea" placeholder="Your message"></textarea>
            </div>
            <button
              class="button button-accent form-button"
              type="submit"
            >
                get a consultation
            </button>
            <input type="checkbox" name="add-to-order[]" value="mag-safe" checked/>
            I accept the terms of the privacy policy and agree to the processing of data
            </label>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>
