<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\System\Application;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('dev');

if ($request->getPostAll()) {
    $name = $request->getPost('name', $request::TYPE_STRING);

    if (strlen($name)) {

        if (!Tools::checkSymbolCode($name)) {
            $admin->setSessionError('В названии допускаются латинские буквы в нижнем регистре, цифры, тире и подчеркивание');

            Tools::redirect('/k2/admin/dev/design/layout/?error=1');
        }

        $root = Application::getDocumentRoot();

        $file = $root . '/k2/dev/design-layout/' . $name . '.php';

        if (file_exists($file)) {
            $admin->setSessionError('Шаблон с таким название уже существует');

            Tools::redirect('/k2/admin/dev/design/layout/?error=1');
        }

        file_put_contents($file, $admin->getControllerTemplate());

        Tools::redirect('/k2/admin/dev/design/layout/');
    }
}

$admin->runAjax();