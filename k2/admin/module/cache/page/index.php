<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Cache\Cache;
use K2\System\Application;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$cacheObj = new Cache();

$admin->permission('module', 'cache');
$admin->setH1('Кеширование');
$admin->addBreadcrumb('Список модулей', '/module/');
$admin->addBreadcrumb('Кеширование', '/module/cache/');
$admin->addTabs([
        [
            'title' => 'Очистка кеша',
            'url'   => '/module/cache/'
        ],
        [
            'title'  => 'Кеширование страниц',
            'url'    => '/module/cache/page/',
            'active' => true
        ],
    ]
);

$enable = Application::getDocumentRoot() . '/k2/cache-page/enable.php';
$config = Application::getDocumentRoot() . '/k2/cache-page/config.php';

if ($post = $request->getPostAll()) {
    if (!empty($post['active'])) {
        file_put_contents($enable, date('Y-m-d H:i:s'));

        $params = [
            'enable'  => Tools::arrayClear(explode("\n", $post['enable'])),
            'disable' => Tools::arrayClear(explode("\n", $post['disable']))
        ];

        file_put_contents($config, '<?php return ' . var_export($params, true) . ';');
    } else {
        if (file_exists($enable)) {
            unlink($enable);
        }
    }

    Tools::redirect('?complete=1');
} else {
    if (file_exists($config)) {
        if (file_exists($enable)) {
            $request->setPost('active', 1);
        }

        $config = include $config;

        if (!empty($config['enable'])) {
            $request->setPost('enable', implode("\n", $config['enable']));
        }

        if (!empty($config['disable'])) {
            $request->setPost('disable', implode("\n", $config['disable']));
        }
    } else {
        $request->setPost('active', 1);
        $request->setPost('enable', '/*');
    }
}

$admin->showFrom(
    [
        'action'  => '/k2/admin/module/cache/page/',
        'cancel'  => '/k2/admin/module/cache/',
        'message' => ''
    ],
    [
        [
            'title' => 'Активность',
            'prop'  => [
                'type'  => 'checkbox',
                'name'  => 'active',
                'value' => 1,
            ]
        ],
        [
            'title'   => 'Применить страницы',
            'element' => 'textarea',
            'prop'    => [
                'type' => 'text',
                'name' => 'enable'
            ]
        ],
        [
            'title'   => 'Исключить страницы',
            'element' => 'textarea',
            'prop'    => [
                'type' => 'text',
                'name' => 'disable'
            ]
        ]
    ]
);

$admin->run();