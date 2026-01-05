<?php

/**
 * @var Db $db
 */

// Всегда лучше явно проверять наличие необходимых файлов и переменных
if (!isset($db)) {
    die('Database connection not established');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fillable = ['title', 'content', 'excerpt'];
    $data = load($fillable);

    // Валидация
    $errors = [];

    if (empty($data['title'])) {
        $errors['title'] = 'Title is required';
    } elseif (strlen($data['title']) > 255) {
        $errors['title'] = 'Title is too long (max 255 characters)';
    }

    if (empty($data['content'])) {
        $errors['content'] = 'Content is required';
    }

    if (empty($data['excerpt'])) {
        $errors['excerpt'] = 'Excerpt is required';
    } elseif (strlen($data['excerpt']) > 500) {
        $errors['excerpt'] = 'Excerpt is too long (max 500 characters)';
    }

    if (empty($errors)) {
        try {
            // Используем очищенные данные из $data, а не напрямую из $_POST
            // Предполагаем, что $db имеет метод query с подготовленными выражениями
            $db->query("INSERT INTO posts (`title`, `content`, `excerpt`) VALUES (:title, :content, :excerpt)", $data);

            redirect('/posts');

        } catch (Exception $e) {
            // Логируем ошибку, но не показываем пользователю детали
            error_log('Database error: ' . $e->getMessage());
            $errors[] = 'An error occurred while saving the post';
        }
    }
}

$title = "My Blog :: New post";
// Проверяем существование файла перед подключением
$viewFile = VIEWS . '/post-create.tpl.php';
if (file_exists($viewFile)) {
    require_once $viewFile;
} else {
    die('View file not found');
}