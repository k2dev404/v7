<?php
/**
 * @var $this Controller
 */

use K2\Component\Category;
use K2\Component\Element;
use K2\IO\Photo;
use K2\System\Controller;
use K2\System\Tools;

$categoryObj = new Category();
$elementObj = new Element();
$photoObj = new Photo();

$result = [];

$result['list'] = Tools::arrayKey($categoryObj->getList('catalog', [
    'select' => ['id', 'name'],
    'filter' => [
        'active' => 1
    ],
    'orderBy' => [
        'id' => 'asc'
    ],
]));

$list = $elementObj->getList('catalog', [
    'filter' => [
        'active' => 1
    ],
    'orderBy' => [
        'id' => 'asc'
    ],
]);

foreach ($list as $item) {
    $item['photo'] = $photoObj->preview($item['photo'], ['width' => 250, 'height' => 300, 'fix' => 1]);
    $result['list'][$item['category']]['products'][] = $item;
}

$this->template('', $result);