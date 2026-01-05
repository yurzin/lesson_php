<?php
/**
 * @var Db $db
 */

if (isset(parse_url($_SERVER['REQUEST_URI'])['query'])) {
    if (!empty($_GET['id'])) {
        show((int)$_GET['id'], $db);
    } else {
        abort();
    }
} else {
    index($db);
}

function index($db): void
{
    $title = 'My Blog :: Home';
    $posts = $db->query("SELECT * FROM posts ORDER BY id DESC")->findAll();
    require_once VIEWS . '/posts.tpl.php';
}

function show($id, $db): void
{
    $post = $db->query("SELECT * FROM posts WHERE id = ? LIMIT 1", [$id])->findOrFail();
    $title = "My Blog :: {$post['title']}";
    require_once VIEWS . '/post.tpl.php';
}
