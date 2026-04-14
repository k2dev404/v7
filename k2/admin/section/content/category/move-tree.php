<?php
/**
 * @var $admin Admin
 * @var $request Request
 * @var array $current
 * @var array $session
 */

use K2\Admin\Admin;
use K2\Admin\Menu;
use K2\Component\Component;
use K2\Component\Category;
use K2\Component\Element;
use K2\Section\Container;
use K2\Section\Section;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('section_content');

$sectionObj = new Section();
$containerObj = new Container();
$componentObj = new Component();
$elementObj = new Element();
$categoryObj = new Category();
$menuObj = new Menu();

if (!$container = $containerObj->getById($request->get('container', $request::TYPE_ASBINT))) {
    Tools::redirect('/k2/admin/');
}

$section = $sectionObj->getById($container['section']);
$component = $componentObj->getById($container['component']);

if (!$category = $categoryObj->getById($component['code'], $request->get('move', $request::TYPE_ASBINT))) {
    Tools::redirect('/k2/admin/');
}

$tree = $menuObj->moveHtml($menuObj->moveArray([
    'section'   => $sectionObj->getList(
        [
            'filter'  => [
                'site' => $admin->data['site_active']
            ],
            'orderBy' => [
                'sort' => 'asc'
            ],
            'select'  => [
                'id',
                'parent',
                'name'
            ]
        ]),
    'container' => $containerObj->getList(
        [
            'filter'  => [
                'component' => $component['id']
            ],
            'orderBy' => [
                'sort' => 'asc'
            ]
        ]
    ),
    'category'  => $categoryObj->getList($component['code'], [
        'orderBy' => [
            'sort' => 'asc'
        ],
        'select'  => [
            'id',
            'parent',
            'name',
            'container'
        ]
    ]),
],
    [
        'section'   => $section,
        'container' => $container,
        'category'  => $category
    ])
);

$admin->runAjax([
    'section' => $section,
    'tree' => $tree
]);