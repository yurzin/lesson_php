<?php

/**
 * @var Db $db
 */

$title = 'My Blog :: Home';

$posts = $db->query("SELECT * FROM posts ORDER BY id DESC")->findAll();

require_once VIEWS . '/posts.tpl.php';