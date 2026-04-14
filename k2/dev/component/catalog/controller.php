<?php
/**
 * @var $this Controller
 */

use K2\Component\Category;
use K2\Component\Element;
use K2\Field\Field;
use K2\FileManager\File;
use K2\IO\Photo;
use K2\System\Controller;
use K2\System\Tools;

$categoryObj = new Category();
$elementObj = new Element();
$photoObj = new Photo();
$fileObj = new File();
$fieldObj = new Field();

$result = [];

if (isset($this->current['element'])) {
    $result = $this->current['element'];

    $photos[] = [
        'preview' => $photoObj->preview($result['photo'], ['width' => 500, 'height' => 600, 'fix' => 1]),
        'full' => $fileObj->getById($result['photo'])
    ];

    if (!empty($result['photos'])) {
        foreach (Tools::toArray($result['photos']) as $item) {
            $photos[] = [
                'preview' => $photoObj->preview($item, ['width' => 500, 'height' => 600, 'fix' => 1]),
                'full' => $fileObj->getById($item)
            ];
        }
    }

    $result['photos'] = $photos;

    $fields = $fieldObj->getList([
        'select' => ['code', 'name'],
        'filter' => [
            'table' => 'k2_component_' . $this->getTableCode(),
            'code $%' => '\_'
        ],
        'orderBy' => [
            'id' => 'asc'
        ],
    ]);

    $result['props'] = [];
    foreach ($fields as $item) {
        if(!empty($result[$item['code']])) {
            $result['props'][$item['name']] = $result[$item['code']];
        }
    }

    $this->template('full', $result);

    return;
}

if (isset($this->current['category'])) {
    $result['list'] = [];

    $list = $elementObj->getList($this->getTableCode(), [
        'filter' => [
            'active' => 1,
            'container' => $this->current['container']['id'],
            'category' => $this->current['category']['id'],
        ],
        'orderBy' => [
            'id' => 'asc'
        ],
    ]);
    foreach ($list as $item) {
        $item['photo'] = $photoObj->preview($item['photo'], ['width' => 250, 'height' => 300, 'fix' => 1]);
        $result['list'][] = $item;
    }

    $this->template('list', $result);

    return;
}

$result['list'] = [];

$list = $categoryObj->getList($this->getTableCode(), [
    'filter' => [
        'active' => 1,
        'container' => $this->current['container']['id']
    ],
    'orderBy' => [
        'id' => 'asc'
    ],
]);

foreach ($list as $item) {
    $item['photo'] = $photoObj->preview($item['photo'], ['width' => 250, 'height' => 300, 'fix' => 1]);
    $result['list'][] = $item;
}

$this->template('index', $result);