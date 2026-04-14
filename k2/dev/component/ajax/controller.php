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
use K2\System\Tools;
use K2\User\User;
use K2\System\Request;
use K2\Form\Message;

$requestObj = new Request();
$elementObj = new Element();
$emailObj = new Email();
$userObj = new User();
$cartObj = new Cart();
$categoryObj = new Category();
$elementObj = new Element();
$photoObj = new Photo();
$cookieObj = new Cookie();
$messageObj = new Message();

$action = $requestObj->get('action', Request::TYPE_STRING);

if ($action == 'buy') {
    $id = $requestObj->getPost('id', Request::TYPE_ASBINT);
    $quantity = $requestObj->getPost('quantity', Request::TYPE_ASBINT);

    $element = $elementObj->getById('catalog', $id);

    $result = [];
    if (!$element || !$element['active']) {
        $result['error'] = 'Товар не доступен для покупки';

        goto result;
    }

    $id = $cartObj->add([
        'name' => $element['name'],
        'quantity' => $quantity > 0 ? $quantity : 1,
        'code' => $element['id'],
        'component' => 17,
        'element' => $element['id'],
        'price' => $element['price'],
    ]);

    if ($id) {
        $result['success'] = 1;
        $result['name'] = $element['name'];
        $result['photo'] = $photoObj->preview($element['photo'], ['width' => 600, 'height' => 600])['path'];
        $cookieObj->setValidation(false);
        $cookieObj->set('quantity', $cartObj->getQuantity());
    } else {
        $result['error'] = $cartObj->getError();
    }

    result:

    jsonOut($result);
}

if ($action == 'total') {
    $result['success'] = 1;
    $result['value'] = $cartObj->getQuantity();

    jsonOut($result);
}

if ($action == 'update') {
    $cart = Tools::arrayKey($cartObj->getList([], true));

    $quantity = $requestObj->getPost('quantity', Request::TYPE_ARRAY);
    foreach ($quantity as $key => $value) {
        if (empty($cart[$key])) {
            continue;
        }

        $cartObj->update($key, [
            'quantity' => $value
        ]);
    }

    $result['success'] = 1;
    $result['sum'] = priceFormat($cartObj->getSum());

    jsonOut($result);
}

if ($action == 'delete') {
    $cart = Tools::arrayKey($cartObj->getList([], true));

    $id = $requestObj->getPost('id', Request::TYPE_ASBINT);
    if (!empty($cart[$id])) {
        $cartObj->delete($id);
    }

    $cookieObj->setValidation(false);
    $cookieObj->set('quantity', $cartObj->getQuantity());

    $result['success'] = 1;

    jsonOut($result);
}

if ($action == 'feedback') {
    $post = $requestObj->getPostAll();

    $name = $post['name'] ?? '';
    $phone = $post['phone'] ?? '';
    $email = $post['email'] ?? '';
    $text = $post['text'] ?? '';

    if ($id = $messageObj->add('feedback', [
        'active' => 1,
        'name' => $name,
        'phone' => $phone,
        'email' => $email,
        'text' => $text,
    ])) {
        $emailObj->send('feedback', [
            'text' => implode('<br>', [
                'Имя и фамилия: ' . $name,
                'Номер телефона: ' . $phone,
                'Эл. почта: ' . $email,
                'Сообщение: ' . $text,
            ]),
        ], true);

        $result['success'] = 1;
    } else {
        $result['error'] = $messageObj->getError();
    }

    jsonOut($result);
}