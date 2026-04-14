<?php
/**
 * @var $admin Admin
 * @var $request Request
 * @var $session Session
 */

use K2\Admin\Admin;
use K2\IO\Dir;
use K2\System\Application;
use K2\System\Request;
use K2\System\Session;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('dev');
$admin->setH1('Список слоев дизайна');
$admin->addBreadcrumb('Разработка', '/dev/');
$admin->addBreadcrumb('Шаблоны дизайна', '/dev/design/');
$admin->addTabs(
    [
        [
            'title' => 'Шаблоны',
            'url'   => '/dev/design/'
        ],
        [
            'title'  => 'Слои',
            'url'    => '/dev/design/layout/',
            'active' => true
        ]
    ]
);

$list = Dir::getList(Application::getDocumentRoot() . '/k2/dev/design-layout');

if ($post = $request->getPostAll()) {
    $root = Application::getDocumentRoot();

    if ($post['templates']) {
        foreach ($post['templates'] as $key => $value) {
            $file = $root . '/k2/dev/design-layout/' . $key . '.php';

            file_put_contents($file, $value);
        }

        Tools::redirect('/k2/admin/dev/design/layout/?complete=1');
    }
} else {
    $templates = [];
    if ($list) {
        foreach ($list as $item) {
            $filename = pathinfo($item, PATHINFO_FILENAME);

            $templates[$filename] = file_get_contents($item);
        }
    }

    $request->setPostAll([
        'templates' => $templates
    ]);
}

$fields = [];

foreach ($list as $item) {
    $filename = pathinfo($item, PATHINFO_FILENAME);

    $fields[] = [
        'title'      => ucfirst($filename),
        'note'       => 'Файл ' . $item,
        'after_name' => '<div class="form-item-right"><a href="/k2/admin/dev/design/layout/delete.php?code=' . $filename . '&session=' . $session->getId() . '" onclick="return k2.modal.prompt(this)" class="icon-remove-mini icon-close" title="Удалить шаблон"></a><div class="clear"></div></div>',
        'element'    => 'textarea',
        'prop'       => [
            'name'      => 'templates[' . $filename . ']',
            'data-code' => 'true',
        ]
    ];
}

$admin->setContent('
<div class="table-top">
            <div class="table-top-right">
                <a href="" class="btn btn-add" onclick="return k2.modal.window(\'add.php\', {\'title\':\'Создать шаблон\', \'width\' : 400, \'type\': \'full\'})">Добавить шаблон</a>
                </div>
        </div>
');

if ($fields) {
    $admin->showFrom(
        [
            'action' => '/k2/admin/dev/design/layout/',
            'button' => '<input type="submit" name="save" value="Сохранить" class="btn form-sub-add">'
        ],
        $fields
    );
} else {
    $admin->setContent('
    <div class="section-content-empty content-simple">
        Шаблоны отсутствуют
    </div>');
}

$admin->run();