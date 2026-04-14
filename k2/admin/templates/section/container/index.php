<?php
/**
 * @var $this Admin
 * @var $request Request
 * @var array $current
 * @var $session Session
 */

use K2\Admin\Admin;
use K2\System\Request;
use K2\System\Session;

$section = $request->get('section', $request::TYPE_ASBINT);
?>
<div class="table-top">
    <div class="table-top-right">
        <a href="add.php?section=<?= $section ?>" class="btn btn-add ajax-link">Привязать компонент</a>
    </div>
</div>
<div class="table-scroll">
    <form method="post" id="form">
        <input type="hidden" name="session" value="<?= $session->getId() ?>">
        <input type="hidden" name="sort_table" value="k2_site">
        <input type="hidden" name="sort_action" value="/k2/admin/section/container/sort.php">
        <table class="table">
            <thead>
            <tr>
                <th width="1%">
                    <div class="icon table-icon-move icon-arrows" title="Сортировка"></div>
                </th>
                <?php
                K2\Admin\Table::head($this->data['table_head']);
                ?>
            </tr>
            </thead>
            <tbody class="table-sort">
            <?php
            foreach ($this->data['list'] as $item) {
                if ($item['component']) {
                    ?>
                    <tr data-url="component/edit.php?section=<?= $item['section'] ?>&id=<?= $item['id'] ?>">
                        <td class="table-td-move">
                            <input type="hidden" name="sort_field[<?= $item['id'] ?>]" value="1">
                            <div class="icon table-icon-move icon-arrows" title="Сортировка"></div>
                        </td>
                        <td align="center"><?= $item['id'] ?></td>
                        <td>
                            <a href="edit.php?section=<?= $item['section'] ?>&id=<?= $item['id'] ?>" class="ajax-link"><?= html($item['name']) ?></a>
                        </td>
                        <td>
                            <a href="/k2/admin/dev/component/edit.php?id=<?= $item['component'] ?>" class="ajax-link"><?= html($item['component_name']) ?></a>
                        </td>
                        <td>
                            <div class="table-icon-wrap">
                                <a href="delete.php?id=<?= $item['id'] ?>&session=<?= $session->getId() ?>" class="table-icon table-icon-delete icon-trash-alt hover-red" title="Удалить" onclick="return k2.modal.prompt(this)"></a>
                                <a href="edit.php?section=<?= $item['section'] ?>&id=<?= $item['id'] ?>" class="table-icon table-icon-edit icon-pencil hover-green ajax-link" title="Редактировать"></a>
                            </div>
                        </td>
                    </tr>
                    <?php
                }
            }

            if (!$this->data['list']) {
                ?>
                <tr>
                    <td colspan="<?= count($this->data['table_head']) + 1 ?>" class="table-empty">Нет данных</td>
                </tr>
                <?php
            }
            ?>
            </tbody>
        </table>
    </form>
</div>