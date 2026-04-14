<?php

use JetBrains\PhpStorm\NoReturn;
use K2\System\Controller;
use K2\Select\Select;
use K2\System\Exceptions\SystemException;
use K2\System\Request;
use K2\System\Tools;
use K2\User\User;
use K2\Component\Category;
use K2\Section\Section;
use K2\IO\Photo;


/**
 * @throws SystemException
 */
function getCatalog(bool $users = false): array
{
    $sectionObj = new Section();
    $categoryObj = new Category();

    $result = [];

    if ($users) {
        $result[121] = $sectionObj->getById(121);

        $list = $categoryObj->getList('workers', [
            'filter' => [
                'section' => 121,
                'active'  => 1
            ],
            'select' => [
                'id',
                'section',
                'name',
                'container',
                'sort'
            ],
            'orderBy' => [
                'sort' => 'asc'
            ]
        ]);

        foreach ($list as $item) {
            if (!empty($result[$item['section']])) {
                $result[$item['section']]['child'][] = $item;
            }
        }
    }

    $sectionIds = [];
    $list = $sectionObj->getChild(109, ['active' => 1]);
    foreach ($list as $item) {
        $sectionIds[] = $item['id'];

        $result[$item['id']] = [
            'id'   => $item['id'],
            'name' => $item['name'],
            'url'  => $item['url'],
        ];
    }

    $list = $categoryObj->getList('catalog', [
        'filter' => [
            'section' => $sectionIds,
            'active'  => 1
        ],
        'select' => [
            'id',
            'section',
            'name',
            'container'
        ]
    ]);

    foreach ($list as $item) {
        if (!empty($result[$item['section']])) {
            $result[$item['section']]['child'][] = $item;
        }
    }

    return $result;
}

function getCatalogNavBack(array $element): array
{
    $sectionObj = new Section();
    $categoryObj = new Category();

    $result = [];

    if ($category = $categoryObj->getById('catalog', $element['category'])) {
        $result[] = [
            'url'  => $category['url'],
            'name' => $category['name'],
        ];

        if ($section = $sectionObj->getById($category['section'])) {
            $result[] = [
                'url'  => $section['url'],
                'name' => $section['name'],
            ];
        }
    }

    return array_reverse($result);
}

function getUsers(): array
{
    $userObj = new User();
    $photoObj = new Photo();
    $selectObj = new Select();

    $cities = Tools::arrayKey($selectObj->getByCode('city', true)['option']);

    $users = Tools::arrayKey($userObj->getList([
        'select' => [
            'id',
            'active',
            'email',
            'name',
            'photo',
            'city'
        ]
    ]));

    foreach ($users as $key => $item) {
        $users[$key]['_photo'] = '/assets/images/user60x60.png';

        if (!empty($item['photo'])) {
            if ($photo = $photoObj->preview($item['photo'], [
                'width'  => 60,
                'height' => 60,
                'fix'    => 1
            ])) {
                $users[$key]['_photo'] = $photo['path'];
            }
        }

        if (!empty($item['city']) && !empty($cities[$item['city']])) {
            $users[$key]['_city'] = $cities[$item['city']]['name'];
        }
    }

    return $users;
}

function priceFormat($price): string
{
    if ($price < 1) {
        return '';
    }

    return number_format($price, 0, '', ' ').' ₽';
}

#[NoReturn] function jsonOut($result): void
{
    header('Content-type:application/json');

    echo json_encode($result);

    exit;
}