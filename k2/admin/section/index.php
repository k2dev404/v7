<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Component\Component;
use K2\Section\Container;
use K2\Section\Section;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('section');

$sectionObj = new Section();
$containerObj = new Container();
$componentObj = new Component();

if (!$section = $sectionObj->getById($request->get('id', $request::TYPE_ASBINT))) {
    Tools::redirect('/k2/admin/');
}

$ajax = $request->get('ajax', Request::TYPE_STRING);

$ajaxQuery = $ajax ? '&ajax=y' : '';

$components = Tools::arrayKey($componentObj->getList());

if ($list = $containerObj->getList([
    'filter'  => [
        'section' => $section['id']
    ],
    'orderBy' => [
        'sort' => 'asc'
    ]
])) {
    $container = 0;
    foreach ($list as $item) {
        if ($item['component']) {
            if (!$components[$item['component']]['simple']) {
                $container = $item['id'];
            }
        }
    }

    Tools::redirect('content/?section=' . $section['id'] . '&container=' . ($container ?: $list[0]['id']) . $ajaxQuery);
}

Tools::redirect('content/?section=' . $section['id'] . $ajaxQuery);