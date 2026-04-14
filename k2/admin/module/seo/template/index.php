<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Module\Seo\Template;
use K2\System\Request;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$templateObj = new Template();

$admin->permission('module', 'seo');
$admin->setH1('Seo-инструменты');
$admin->addBreadcrumb('Модули', '/module/');
$admin->addBreadcrumb('Seo-инструменты', '/module/seo/page/');

$admin->addTabs([
        [
            'title' => 'Редактор meta-тегов',
            'url'   => '/module/seo/page/',
        ],
        [
            'title'  => 'Шаблоны meta-тегов',
            'url'    => '/module/seo/template/',
            'active' => true
        ],
        [
            'title' => 'Перенаправление',
            'url'   => '/module/seo/redirect/',
        ],
        [
            'title' => 'Генератор sitemap.xml',
            'url'   => '/module/seo/sitemap/',
        ],
        [
            'title' => 'Настройки robot.txt',
            'url'   => '/module/seo/robot/',
        ]
    ]
);

$admin->showTable([
    [
        'table' => 'k2_module_seo_template',
        'list'  => $templateObj->getList(),
        'type'  => 'module_seo_template',
    ]
], $templateObj->getSettingFields(), [
    'show_table_setting' => true,
    'show_action_panel'  => true,
    'show_operation'     => [
        'delete',
        'active',
        'deactive'
    ],
    'url'                => '/k2/admin/module/seo/template/',
    'button'             => '<a href="add.php" class="btn btn-add ajax-link">Добавить</a>'
]);

$admin->run();