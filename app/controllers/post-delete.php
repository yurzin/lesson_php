<?php

/**
 * @var Db $db
 */

// Проверяем метод запроса
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Получаем ID из POST запроса
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

    if ($id > 0) {
        try {
            // Удаляем запись
            $db->query("DELETE FROM posts WHERE id = ?", [$id]);

            // Перенаправляем на главную страницу
            header('Location: ' . PATH);
            exit;
        } catch (Exception $e) {
            // Обработка ошибок
            error_log('Delete error: ' . $e->getMessage());
            die('Error deleting post');
        }
    } else {
        die('Invalid post ID');
    }
}