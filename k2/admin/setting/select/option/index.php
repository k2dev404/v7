<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$selectObj = new K2\Select\Select();
$optionsObj = new K2\Select\Option();

$getId = $request->get('id', $request::TYPE_ASBINT, 0);

$admin->permission('select');
$admin->setH1('Редактирование');
$admin->addBreadcrumb('Настройки', '/setting/');
$admin->addBreadcrumb('Списки', '/setting/select/');

if (!$select = $selectObj->getById($getId, true)) {
    Tools::redirect('/k2/admin/setting/select/');
}

$admin->addBreadcrumb($select['name'], '/setting/select/edit.php?id=' . $select['id']);
$admin->addTabs(
    [
        [
            'title' => 'Настройки',
            'url'   => '/setting/select/edit.php?id=' . $select['id']
        ],
        [
            'title'  => 'Элементы',
            'url'    => '/setting/select/option/?id=' . $select['id'],
            'active' => true
        ]
    ]
);

if ($post = $request->getPostAll()) {
    if (!empty($post['option']['name'])) {
        $sort = 0;
        foreach ($post['option']['name'] as $key => $name) {
            if (!trim($name)) {
                continue;
            }

            $id = 0;

            if (str_starts_with($key, 'e')) {
                $id = substr($key, 1);
            }

            $option = [
                'id'     => $id,
                'name'   => $name,
                'code'   => $post['option']['code'][$key] ?? '',
                'sort'   => $sort,
                'delete' => $post['option']['delete'][$key] ?? 0
            ];

            $sort += 1;

            if ($option['id']) {
                if ($option['delete']) {
                    $optionsObj->delete($option['id']);
                } else {
                    $optionsObj->update($option['id'], $option);
                }
            } else {
                $optionsObj->add($select['id'], $option);
            }
        }
    }

    Tools::redirect('?id=' . $select['id'] . '&complete=1');

} else {
    $_POST = $select;
}

$admin->data['list'] = $optionsObj->getList([
    'filter'  => [
        'select' => $select['id'],
    ],
    'orderBy' => [
        'sort' => 'asc',
        'id'   => 'asc'
    ]
]);

$admin->data['default'] = true;

$admin->run();

