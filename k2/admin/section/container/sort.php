<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Section\Container;
use K2\System\Request;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('section_content');

$containerObj = new Container();

$sort = 0;
foreach ($_POST['sort_field'] as $key => $value) {
    $containerObj->update($key, [
        'sort' => $sort += 10
    ]);
}