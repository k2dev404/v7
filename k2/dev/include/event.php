<?php

use K2\Component\Category;
use K2\Component\Element;
use K2\DB\DB;
use K2\Form\Form;
use K2\Search\Search;
use K2\System\Application;
use K2\System\Event;
use K2\System\Exceptions\SystemException;
use K2\System\Tools;
use K2\User\User;
use K2\System\Request;

Event::on(Event::AFTER_SHOW_PAGE, function (&$content) {
    $current = Application::getInstance()->getCurrent();
    $requestObj = new Request();


    if ($current['action'] == 'element' && $current['container']['component'] == 17) {
        $content = preg_replace("#<div class=\"h1-main\">.+?</div>#s", '', $content);
    }
});