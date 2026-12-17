<?php
// public/index.php

session_start();

require_once __DIR__ . '/../src/Storage.php';
require_once __DIR__ . '/../src/helpers.php';

// Инициализация имени пользователя в сессии (ТЗ пункт 7)
if (!isset($_SESSION['display_name'])) {
    // Пробуем взять первого пользователя из users.json для примера
    $usersStorage = new Storage(__DIR__ . '/../dataset/users.json');
    try {
        $users = $usersStorage->load();
        $_SESSION['display_name'] = $users[0]['name'] ?? 'Гость';
    } catch (Throwable $e) {
        $_SESSION['display_name'] = 'Гость';
    }
}

// Обработка запросов
$error = null;
$notesStorage = new Storage(__DIR__ . '/../dataset/notes.json');

// Очистка сессии (ТЗ пункт 8)
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    unset($_SESSION['display_name']);
    header('Location: index.php');
    exit;
}

// Добавление новой заметки (ТЗ пункты 5, 6)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $body = trim($_POST['body'] ?? '');

    if ($title === '') {
        $error = "Заголовок не может быть пустым.";
    } elseif (mb_strlen($title) > 100) {
        $error = "Заголовок слишком длинный (макс. 100 символов).";
    } else {
        try {
            $notes = $notesStorage->load();
            // Уникальный ID (ТЗ пункт 5)
            $maxId = 0;
            foreach ($notes as $note) {
                if ((int)$note['id'] > $maxId) {
                    $maxId = (int)$note['id'];
                }
            }
            $notes[] = [
                'id' => $maxId + 1,
                'title' => $title,
                'body' => $body,
                'created_at' => date('Y-m-d H:i:s'),
            ];
            $notesStorage->save($notes);
            // Redirect (ТЗ пункт 6)
            header('Location: index.php');
            exit;
        } catch (Throwable $e) {
            $error = "Ошибка сохранения: " . $e->getMessage();
        }
    }
}

// Загрузка данных для шаблона
$notes = [];
try {
    $notes = $notesStorage->load();
} catch (Throwable $e) {
    $error = "Не удалось загрузить заметки: " . $e->getMessage();
}

// Проверка на 404 (ТЗ пункт 13) — простая демонстрация
$page = $_GET['page'] ?? 'list';
if ($page !== 'list' && $page !== 'add') {
    http_response_code(404);
    require __DIR__ . '/../templates/404.php';
    exit;
}

// Рендер шаблона (ТЗ пункт 9)
render(__DIR__ . '/../templates/list.php', [
    'notes' => $notes,
    'error' => $error,
    'displayName' => $_SESSION['display_name'] ?? 'Гость',
]);