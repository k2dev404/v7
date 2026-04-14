<?php

use K2\Component\Category;
use K2\Component\Component;
use K2\Component\Element;
use K2\Section\Container;
use K2\Design\Design;
use K2\Section\Section;
use K2\Site\Site;
use K2\System\Application;
use K2\System\Request;
use K2\System\Tools;
use K2\System\Event;
use K2\Url\Url;

require_once $_SERVER['DOCUMENT_ROOT'] . '/k2/lib/index.php';

$app = Application::getInstance();
$root = Application::getDocumentRoot();

$current = $app->getCurrent();

$app->magnetCurrent($current);

$current['status'] = 404;
$current['action'] = 'section';

$path = Application::getRequestBase();

$siteObj = new Site();
$urlObj = new Url();
$componentObj = new Component();
$designObj = new Design();
$sectionObj = new Section();
$containerObj = new Container();
$categoryObj = new Category();
$elementObj = new Element();
$requestObj = new Request();

$urlAll = Tools::arrayKey($urlObj->getAll(), 'url');

if (preg_match("#(.*?)([^/]+)\.html$#", $path, $match)) {
    if (!empty($urlAll[$match[1]])) {
        $obj = $urlAll[$match[1]];

        $container = [];

        if ($obj['component']) {
            $container = $containerObj->getList([
                'filter' => [
                    'section' => $obj['section'],
                    'id'      => $obj['container']
                ]
            ])[0];
        } else if ($obj['section']) {
            if ($list = $containerObj->getList([
                'filter' => [
                    'section'           => $obj['section'],
                    'element_template >' => 0
                ]
            ])) {
                $container = $list[0];
            }
        }

        if (!empty($container['element_template'])) {
            $component = $componentObj->getById($container['component']);

            $filter = [];

            $element = [];

            if ($container['element_template'] == 1) {
                $element = $elementObj->getById($component['code'], $match[2]);
            }

            if ($container['element_template'] == 2) {
                $element = $elementObj->getByCode($component['code'], $match[2]);
            }

            if ($element) {
                $current['status'] = 200;
                $current['action'] = 'element';

                $current['section'] = $sectionObj->getById($obj['section']);

                $current['container'] = $container;
                $current['component']['id'] = $container['component'];

                if ($element['category']) {
                    $current['category'] = $categoryObj->getById($component['code'], $element['category']);
                }

                $current['element'] = $element;
            }
        }
    }

} else if (!empty($urlAll[$path])) {
    $obj = $urlAll[$path];

    $current['status'] = 200;
    $current['section'] = $sectionObj->getById($obj['section']);

    if ($obj['category']) {
        $current['action'] = 'category';
        $current['container'] = $containerObj->getById($obj['container']);
        $current['component'] = $componentObj->getById($obj['component']);
        $current['category'] = $categoryObj->getById($current['component']['code'], $obj['category']);
    }
}

$components = Tools::arrayKey($componentObj->getList());

if ($current['status'] == 200) {
    header($_SERVER['SERVER_PROTOCOL'] . ' 200 OK');
} else {
    header($_SERVER['SERVER_PROTOCOL'] . ' 404 Not Found');

    if ($section = $sectionObj->getById($current['site']['section_not_found'])) {
        $current['section'] = $section;
    }
}

$current['design'] = $designObj->getById($current['section']['design_show']);

if (!empty($current['design']['code'])) {
    $app->setDesign($current['design']['code']);
}

if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest') {
    Event::trigger(Event::AJAX_REQUEST, $current);
}

$userGroup = $current['user']['group'] ?? 0;

if (!$current['site']['active'] && $userGroup != 1) {
    include_once($root . '/k2/dev/include/site-off.php');
    exit;
}

Event::trigger(Event::BEFORE_GENERATE_CONTENT, $current);

if ($current['action'] == 'section') {
    $list = $containerObj->getList([
        'filter'  => [
            'section' => $current['section']['id'],
            'active'  => 1
        ],
        'orderBy' => ['sort' => 'asc']
    ]);

    foreach ($list as $item) {
        $current['container'] = $item;

        if ($item['component']) {
            $current['component'] = $components[$item['component']];
            $app->content .= $app->controller('component/' . $current['component']['code'], [], true);
        }
    }
} else {
    if ($current['component']['id']) {
        $current['component'] = $components[$current['component']['id']];

        $app->content .= $app->controller('component/' . $current['component']['code'], [], true);
    }
}

Event::trigger(Event::AFTER_GENERATE_CONTENT, $current);

$app->run();

$content = Application::cleanBuffer();

Event::trigger(Event::AFTER_SHOW_PAGE, $content);

echo $content;