<?php
/**
 * @var $this Controller
 */

use K2\Field\Field;
use K2\Module\Shop\Cart;
use K2\Module\Shop\Delivery;
use K2\Module\Shop\Order;
use K2\Module\Shop\Payment;
use K2\System\Controller;
use K2\Component\Category;
use K2\Component\Element;
use K2\IO\Photo;
use K2\System\Cookie;
use K2\System\Tools;
use K2\User\User;
use K2\System\Request;

include __DIR__ . '/function.php';

$requestObj = new Request();
$elementObj = new Element();
$userObj = new User();
$cartObj = new Cart();
$categoryObj = new Category();
$elementObj = new Element();
$photoObj = new Photo();
$cookieObj = new Cookie();
$orderObj = new Order();
$paymentObj = new Payment();
$deliveryObj = new Delivery();
$fieldObj = new Field();

$ajax = $requestObj->get('ajax');
$action = $requestObj->get('action', Request::TYPE_STRING);

if ($action == 'done') {
    $this->setH1('');
    $this->template('done');

    return;
}

if (!$list = $cartObj->getCurrent()) {
    $this->template('empty');

    return;
}

$result = [];

$result['deliveries'] = Tools::arrayKey($deliveryObj->getList([
    'filter' => [
        'active' => 1
    ],
    'orderBy' => [
        'sort' => 'asc'
    ]
]));

$result['payments'] = Tools::arrayKey($paymentObj->getList([
    'filter' => [
        'active' => 1
    ],
    'orderBy' => [
        'sort' => 'asc'
    ]
]));

$delivery = getCurrent($result['deliveries'], 'delivery');

if ($delivery['address']) {
    unset($result['payments'][1]);
}

$payment = getCurrent($result['payments'], 'payment');

$result['deliveries'][$delivery['id']]['checked'] = true;
$result['payments'][$payment['id']]['checked'] = true;

$filter = [
    'table' => 'k2_module_shop_payer_element'
];

if (!empty($delivery['address'])) {
    $filter = [
        'table' => ['k2_module_shop_payer_element', 'k2_module_shop_address']
    ];

    $result['delivery_price'] = (int)$delivery['price'];
}

$result['fields'] = Tools::arrayKey($fieldObj->getList([
    'filter' => $filter,
    'orderBy' => [
        'sort' => 'asc'
    ]
]));

foreach ($result['fields'] as $i => $field) {
    $value = $requestObj->getPost($field['code']);

    $result['fields'][$i]['value'] = $value ?? '';

    $type = 'text';

    if ($field['code'] == 'email') {
        $type = 'email';
    }

    if ($field['code'] == 'phone') {
        $type = 'tel';
    }

    $result['fields'][$i]['type'] = $type;
}

foreach ($list as $i => $item) {
    $element = $elementObj->getById('catalog', $item['element']);
    if (!$element) {
        $cartObj->delete($item['id']);
    }

    $list[$i]['photo'] = $photoObj->preview($element['photo'], ['width' => 600, 'height' => 600])['path'];
    $list[$i]['url'] = $element['url'];
}

$result['cart'] = $list;
$result['sum'] = $cartObj->getSum();

$value = $requestObj->getPost('comment');
$result['comment'] = $value ?: '';

if ($action == 'order') {
    $params = [
        'payer' => 4,
        'status' => 1,
        'payment' => $payment['id'],
        'delivery' => $delivery['id'],
		'text' => $result['comment'],
    ];

    foreach ($result['fields'] as $field) {
        $params[$field['code']] = $field['value'];
    }

    if ($id = $orderObj->add($params)) {
        $cookieObj->setValidation(false);
        $cookieObj->set('quantity', '');

        sendOrder($id);

        Tools::redirect('?action=done&id=' . $id);
    }
}

$this->template('', $result);

if ($ajax && $action == 'reload') {
    $content = ob_get_contents();
    ob_clean();

    jsonOut([
        'html' => explode('<!-- order -->', $content)[1]
    ]);
}