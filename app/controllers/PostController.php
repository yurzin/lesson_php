<?php

namespace app\controllers;

class PostController
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function index()
    {
        $title = 'My Blog :: Posts';
        $posts = $this->db->query("SELECT * FROM posts ORDER BY id DESC")->findAll();
        require_once VIEWS . '/posts.tpl.php';
    }

    public function show($id)
    {
        $post = $this->db->query("SELECT * FROM posts WHERE id = ? LIMIT 1", [$id])->findOrFail();
        $title = "My Blog :: {$post['title']}";
        require_once VIEWS . '/post.tpl.php';
    }
}