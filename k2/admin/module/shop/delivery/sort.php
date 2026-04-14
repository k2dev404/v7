<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Module\Shop\Delivery;
use K2\System\Request;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('module', 'shop');

$deliveryObj = new Delivery();

$sort = 0;

$sortFields = $request->getPost('sort_field', $request::TYPE_ARRAY);

foreach ($sortFields as $key => $value) {
    $deliveryObj->update($key, ['sort' => $sort += 10]);
}