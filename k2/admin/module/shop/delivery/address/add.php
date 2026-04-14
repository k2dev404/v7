<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\DB\DB;
use K2\Field\Field;
use K2\Module\Shop\Address;
use K2\System\Event;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$fieldObj = new Field();
$eventObj = new Event();
$addressObj = new Address();

$admin->permission('module', 'shop');
$admin->setH1('Интернет-магазин');
$admin->addBreadcrumb('Модули', '/module/');
$admin->addBreadcrumb('Интернет-магазин', '/module/shop/');
$admin->addTabs([], '/k2/admin/module/shop/tab.php');
$admin->addSub([
        [
            'title' => 'Способы доставки',
            'url'   => '/module/shop/delivery/',
        ],
        [
            'title'  => 'Адрес доставки',
            'url'    => '/module/shop/delivery/address/',
            'active' => true
        ]
    ]
);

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

    $post['table'] = $addressObj->getTable();

    if ($id = $fieldObj->add($post)) {
        if ($request->has('apply')) {
            Tools::redirect('edit.php?id=' . $id . '&complete=1');
        }

        Tools::redirect('/k2/admin/module/shop/delivery/address/');
    } else {
        $admin->setError($fieldObj->getError());
    }
}

$admin->run();