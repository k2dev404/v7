<?php
/**
 * @var $this Controller
 */

use K2\Email\Email;
use K2\Module\Shop\Cart;
use K2\System\Controller;
use K2\Component\Category;
use K2\Component\Element;
use K2\IO\Photo;
use K2\System\Cookie;
use K2\User\User;
use K2\System\Request;

$requestObj = new Request();
$elementObj = new Element();
$emailObj = new Email();
$userObj = new User();
$cartObj = new Cart();
$categoryObj = new Category();
$elementObj = new Element();
$photoObj = new Photo();
$cookieObj = new Cookie();

if(!$list = $cartObj->getCurrent()) {
    $this->template('empty');

    return;
}

foreach ($list as $i => $item) {
    $element = $elementObj->getById('catalog', $item['element']);
    if (!$element) {
        $cartObj->delete($item['id']);
    }

    $list[$i]['photo'] = $photoObj->preview($element['photo'], ['width' => 600, 'height' => 600])['path'];
    $list[$i]['url'] = $element['url'];
}

$result['list'] = $list;
$result['sum'] = $cartObj->getSum();

$this->template('', $result);