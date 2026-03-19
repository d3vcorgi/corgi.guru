<?php

use Core\Bootstrap;
use Core\Session;

require_once '../engine/config/config.php';
require_once '../engine/config/database.php';

spl_autoload_register(function ($class) {
    require_once '../engine/' . $class . '.php';
});

Session::init();
$bootstrap = new Bootstrap();
