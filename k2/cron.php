<?php

use K2\Module\Cron\Cron;
use K2\System\Application;

$_SERVER['DOCUMENT_ROOT'] = dirname(__DIR__);

require_once $_SERVER['DOCUMENT_ROOT'] . '/k2/lib/index.php';

@set_time_limit(0);
@ignore_user_abort(true);

$app = Application::getInstance();
$root = Application::getDocumentRoot();

$cronObj = new Cron();
$cronObj->exec();