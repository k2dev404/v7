<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\DB\DB;
use K2\Field\Field;
use K2\System\Event;
use K2\Module\Shop\Payer;
use K2\Module\Shop\PayerElement;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('module', 'shop');

$payerObj = new Payer();
$payerElementObj = new PayerElement();
$fieldObj = new Field();
$eventObj = new Event();

$admin->permission('module', 'shop');
$admin->setH1('Интернет-магазин');
$admin->addBreadcrumb('Модули', '/module/');
$admin->addBreadcrumb('Интернет-магазин', '/module/shop/');

if (!$payer = $payerObj->getById($request->get('id', $request::TYPE_ASBINT))) {
    Tools::redirect('/k2/admin/module/shop/payer/');
}
$admin->addTabs([], '/k2/admin/module/shop/tab.php');
$admin->addSub([
        [
            'title' => 'Настройки',
            'url'   => '/module/shop/payer/edit.php?id=' . $payer['id'],
        ],
        [
            'title'  => 'Поля',
            'url'    => '/module/shop/payer/field/?id=' . $payer['id'],
            'active' => true
        ]
    ]
);
$admin->addBreadcrumb($payer['name'], '/k2/admin/module/shop/payer/edit.php?id=' . $payer['id']);

if ($post = $request->getPostAll()) {
    $eventObj->on($eventObj::BEFORE_ADD_FIELD, function (&$fields) {
        $db = DB::getInstance();

        $list = array_merge(
            $db->getQueryResult('SHOW COLUMNS FROM `k2_module_shop_order`'),
            $db->getQueryResult('SHOW COLUMNS FROM `k2_module_shop_payer_element`'),
            $db->getQueryResult('SHOW COLUMNS FROM `k2_module_shop_address`')
        );

        $all = [];
        foreach ($list as $item) {
            $all[$item['Field']] = true;
        }

        if (!empty($all[$fields['code']])) {
            return 'Введите другой символический код';
        }
    });

    $post['table'] = $payerElementObj->getTable();
    $post['object'] = $payer['id'];

    if ($id = $fieldObj->add($post)) {
        if ($request->has('apply')) {
            Tools::redirect('edit.php?payer=' . $payer['id'] . '&id=' . $id . '&complete=1');
        }

        Tools::redirect('/k2/admin/module/shop/payer/field/?id=' . $payer['id']);
    } else {
        $admin->setError($fieldObj->getError());
    }
}

$admin->data['payer'] = $payer;

$admin->run();