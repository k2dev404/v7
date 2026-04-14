<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Email\Email;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('dev');
$admin->setH1('Добавление');
$admin->addBreadcrumb('Разработка', '/dev/');
$admin->addBreadcrumb('Шаблоны писем', '/dev/email/');

$emailObj = new Email();

if ($request->getPostAll()) {
    if ($id = $emailObj->add($request->getPostAll())) {
        if ($request->has('apply')) {
            Tools::redirect('edit.php?id=' . $id . '&complete=1');
        }

        Tools::redirect('/k2/admin/dev/email/');
    }
} else {
    if ($requestCopy = $request->get('copy', $request::TYPE_ASBINT)) {
        if ($copy = $emailObj->getById($requestCopy)) {
            $request->setPostAll($copy);
        }
    }
}

$admin->showFrom(
    [
        'action'  => 'add.php',
        'cancel'  => '/k2/admin/dev/email/',
        'message' => $emailObj->getError()
    ],
    [
        [
            'title'    => 'Название',
            'required' => true,
            'prop'     => [
                'type' => 'text',
                'name' => 'name'
            ]
        ],
        [
            'title'    => 'Символический код',
            'required' => true,
            'prop'     => [
                'type' => 'text',
                'name' => 'code'
            ]
        ],
        [
            'title'    => 'Тема письма',
            'required' => true,
            'prop'     => [
                'type' => 'text',
                'name' => 'subject'
            ]
        ],
        [
            'title'    => 'Эл. почта отправителя',
            'required' => true,
            'prop'     => [
                'type' => 'text',
                'name' => 'from'
            ]
        ],
        [
            'title'    => 'Эл. почта получателя',
            'required' => true,
            'prop'     => [
                'type' => 'text',
                'name' => 'to'
            ]
        ],
        [
            'title' => 'Обратный адрес',
            'prop'  => [
                'type' => 'text',
                'name' => 'reply'
            ]
        ],
        [
            'element' => 'textarea',
            'title'   => 'Шаблон',
            'prop'    => [
                'type'  => 'text',
                'name'  => 'template',
                'rows'  => 10,
                'style' => 'height: auto'
            ]
        ]
    ]
);

$admin->setAfterContent('
<div class="message-down-info"><b>Предопределенные мета-теги:</b><br>
			%site_domain% - Текущий домен<br>
			%site_name% - Название сайта<br>
			%email_from% - E-mail отправителя (из <a href="/k2/admin/setting/system/email/">системных настроек</a>)<br>
			%email_to% - E-mail получателя (из <a href="/k2/admin/setting/system/email/">системных настроек</a>)<br>
</div>
');

$admin->run();