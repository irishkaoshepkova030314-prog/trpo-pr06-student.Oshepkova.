<?php
// templates/list.php
/** @var array $notes */
/** @var ?string $error */
/** @var string $displayName */
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Заметки</title>
    <style>
        body { font-family: system-ui, sans-serif; margin: 2rem; background: #f8f9fa; }
        .header { display: flex; justify-content: space-between; align-items: center; background: #fff; padding: 1rem; border-radius: 8px; border: 1px solid #ddd; margin-bottom: 1rem; }
        .note { background: #fff; padding: 1rem; border-radius: 8px; border: 1px solid #ddd; margin-bottom: 1rem; }
        .error { color: red; background: #fee; padding: 0.5rem; border-radius: 4px; margin-bottom: 1rem; }
        form { background: #fff; padding: 1rem; border-radius: 8px; border: 1px solid #ddd; }
        input, textarea { width: 100%; padding: 0.5rem; margin-bottom: 0.5rem; border: 1px solid #ccc; border-radius: 4px; }
        button { padding: 0.5rem 1rem; background: #2a5bd7; color: white; border: none; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Заметки</h1>
        <div>
            Привет, <strong><?= e($displayName) ?></strong>! 
            <a href="?action=logout">Сменить пользователя</a>
        </div>
    </div>

    <?php if ($error): ?>
        <div class="error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="index.php">
        <h2>Добавить заметку</h2>
        <input type="text" name="title" placeholder="Заголовок" maxlength="100" required>
        <textarea name="body" placeholder="Текст заметки" rows="3"></textarea>
        <button type="submit">Сохранить</button>
    </form>

    <h2 style="margin-top: 2rem;">Список заметок</h2>
    <?php if (empty($notes)): ?>
        <p>Пока нет заметок. Добавьте первую!</p>
    <?php else: ?>
        <?php foreach ($notes as $note): ?>
            <div class="note">
                <h3><?= e($note['title']) ?></h3>
                <p><?= e($note['body'] ?? '') ?></p>
                <small>ID: <?= (int)$note['id'] ?> | <?= e($note['created_at'] ?? '') ?></small>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>