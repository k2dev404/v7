<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Field\Field;
use K2\System\Request;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('dev');

$fieldObj = new Field();

$sort = 0;
foreach ($_POST['sort_field'] as $key => $value) {
    $fieldObj->update($key, [
        'sort' => $sort += 10
    ]);
}