<?php
include 'includes/db.php';

try {
    $stmt = $pdo->query("SELECT id, title, content, image, created_at FROM posts ORDER BY created_at DESC");
    $posts = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Ошибка запроса: " . $e->getMessage());
}
?>

<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Блог - Expandify</title>
    <link rel="stylesheet" href="./assets/styles/main.css">
    <script src="assets/scripts/main.js" type="module" defer></script>
</head>
<body>

<?php include 'includes/header.php'; ?>

<main>
    <section class="blog">
        <div class="container">
            <div class="blog-container">
                <h1>Блог</h1>

                <?php foreach ($posts as $post): ?>
                    <div class="post-preview" style="margin-bottom: 40px;">
                        <h2>
                            <a href="single-post.php?id=<?= $post['id'] ?>">
                                <?= htmlspecialchars($post['title']) ?>
                            </a>
                        </h2>

                        <?php if (!empty($post['image'])): ?>
                            <img src="/assets/images/posts/<?= $post['id'] ?>/<?= htmlspecialchars($post['image']) ?>"
                                 alt="<?= htmlspecialchars($post['title']) ?>"
                                 style="max-width: 100%; height: auto; margin-bottom: 10px;">
                        <?php endif; ?>

                        <?php
                        // Создаём excerpt
                        $cleanText = strip_tags($post['content']);
                        $excerpt = mb_substr($cleanText, 0, 200);
                        ?>

                        <p><?= $excerpt ?>...</p>
                        <a href="single-post.php?id=<?= $post['id'] ?>" class="button" style="color: #007BFF; text-decoration: underline;">
                            Читать полностью
                        </a>

                        <div style="margin-top: 10px;">
                            <small>Опубликовано: <?= $post['created_at'] ?></small>
                        </div>
                    </div>
                    <hr>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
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
