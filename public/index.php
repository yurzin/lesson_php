<?php

use app\controllers\PostController;

require dirname(__DIR__) . '/config/config.php';

require CORE . '/funcs.php';

require CORE . '/classes/Db.php';

$db_config = require CONFIG . '/db.php';

require CONTROLLERS . '/PostController.php';

$db = (Db::getInstance())->getConnection($db_config);

$controller = new PostController($db);

$controller->index();

require CORE . '/route.php';