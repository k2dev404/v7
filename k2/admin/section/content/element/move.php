<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\Component\Component;
use K2\Component\Category;
use K2\Component\Element;
use K2\Section\Container;
use K2\Section\Section;
use K2\System\Request;
use K2\System\Tools;

include_once($_SERVER['DOCUMENT_ROOT'] . '/k2/admin/include/index.php');

$admin->permission('section_content');

$sectionObj = new Section();
$containerObj = new Container();
$componentObj = new Component();
$elementObj = new Element();
$categoryObj = new Category();

if (!$container = $containerObj->getById($request->get('container', $request::TYPE_ASBINT))) {
    Tools::redirect('/k2/admin/');
}

$section = $sectionObj->getById($container['section']);
$component = $componentObj->getById($container['component']);

if (!$element = $elementObj->getById($component['code'], $request->get('move', $request::TYPE_ASBINT))) {
    Tools::redirect('/k2/admin/');
}

$action = $request->getPost('action', $request::TYPE_STRING);
$type = $request->getPost('type', $request::TYPE_STRING);

if ($action == 'move') {
    if ($type == 'category') {
        if (!$category = $categoryObj->getById($component['code'], $request->getPost('id', $request::TYPE_ASBINT))) {
            Tools::redirect('/k2/admin/');
        }

        $elementObj->update($component['code'], $element['id'], [
            'section'   => $category['section'],
            'container' => $category['container'],
            'category'  => $category['id']
        ]);

        $id = $request->getPost('id', $request::TYPE_ASBINT);

        Tools::redirect('/k2/admin/section/content/?section=' . $section['id'] . '&container=' . $container['id'] . '&parent=' . $id);
    }

    if ($type == 'container') {
        $id = $request->getPost('id', $request::TYPE_ASBINT);

        if (!$containerMove = $containerObj->getById($id)) {
            Tools::redirect('/k2/admin/');
        }

        $elementObj->update($component['code'], $element['id'], [
            'section'   => $containerMove['section'],
            'container' => $containerMove['id'],
            'category'  => 0
        ]);

        Tools::redirect('/k2/admin/section/content/?section=' . $containerMove['section'] . '&container=' . $containerMove['id']);
    }

    Tools::redirect('/k2/admin/');
} else {
    $request->setPostAll($element);
}
?>
<input type="hidden" name="action" value="move">
<input type="hidden" name="type" id="moveInputType" value="">
<input type="hidden" name="id" id="moveInputId" value="">
<div class="modal-body">
    <iframe src="/k2/admin/section/content/element/move-tree.php?section=<?= $section['id'] ?>&container=<?= $container['id'] ?>&move=<?= $element['id'] ?>"
            width="100%" height="100%" frameborder="0"></iframe>
</div>
<div class="modal-footer">
    <div class="modal-footer-box">
        <div>

        </div>
        <div class="modal-footer-btn">
            <button type="submit" class="btn" id="btn-move" disabled>Перенести</button>
        </div>
    </div>
</div>