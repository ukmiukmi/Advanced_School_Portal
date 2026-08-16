<?php
require __DIR__ . '/app/Helpers/functions.php';
require __DIR__ . '/app/Core/Autoloader.php';
App\Core\Autoloader::register();
date_default_timezone_set(config('app.timezone', 'UTC'));
App\Core\Session::start();
