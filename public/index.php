<?php
require_once __DIR__.'/../config/config.php';

require_once BASE_PATH.'/app/controllers/HomeControllers.php';

$controller = new HomeComtrollers();
$controller->index();



