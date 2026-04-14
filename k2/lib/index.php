<?php

use K2\Cache\Page;
use K2\System\Application;
use K2\System\Config;
use K2\System\ErrorHandler;
use K2\System\Event;

const CODE_INCLUDE = true;

require_once dirname(__DIR__, 1) . '/vendor/autoload.php';
require_once __DIR__ . '/function.php';

spl_autoload_register(function ($class) {
    $class = str_replace([
        'K2\\',
        '\\'
    ], [
        '',
        '/'
    ], $class);

    $path = dirname(__FILE__) . DIRECTORY_SEPARATOR . $class . '.php';

    if (file_exists($path)) {
        require_once $path;
    }
});

$app = Application::getInstance();
$error = new ErrorHandler();
$root = Application::getDocumentRoot();

try {
    $dev = $root . '/k2/dev/include/index.php';

    ob_start();

    $cachePage = new Page();
    if ($cachePage->show()) {
        require_once $root . '/k2/event.php';

        if (file_exists($dev)) {
            include_once $dev;
        }

        $content = Application::cleanBuffer();

        Event::trigger(Event::AFTER_SHOW_CACHE_PAGE, $content);

        echo $content;

        exit;
    }

    Config::load($root . '/k2/config.php');

    $error->init();
    $app->init();

    require_once $root . '/k2/event.php';

    if (file_exists($dev)) {
        include_once $dev;
    }

    Event::trigger(Event::AFTER_INIT_LIB);

} catch (Exception $e) {
    $error->handleException($e);
}