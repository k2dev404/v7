<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Form\Form;
use K2\DB\DB;
use K2\System\Request;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('message');
$admin->setH1('Список форм');
$admin->addBreadcrumb('Сообщения', '/message/');

$admin->setTableHead([
    'id'      => [
        'code' => 'id',
        'name' => 'id',
        'sort' => true
    ],
    'name'    => [
        'code' => 'name',
        'name' => 'Название',
        'sort' => true
    ],
    'message' => [
        'code' => 'code',
        'name' => 'Сообщений',
        'sort' => true
    ],
    [
        'code' => 'action',
        'name' => 'Действие'
    ]
]);

$formObj = new Form();

$admin->data['list'] = $formObj->getList([
    'orderBy' => $admin->data['table_sort']
]);

$db = DB::getInstance();

foreach ($admin->data['list'] as $i => $item) {
    $row = $db->getQueryResult("SELECT COUNT(*) AS `total` FROM `k2_form_" . $item['code'] . "`")[0];
    $admin->data['list'][$i]['count'] = $row['total'];
}

$admin->run();