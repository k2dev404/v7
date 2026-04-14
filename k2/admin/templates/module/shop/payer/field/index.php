<?php
/**
 * @var $this Admin
 * @var $request Request
 * @var array $current
 * @var array $payer
 * @var $session Session
 */

use K2\Admin\Admin;
use K2\System\Request;
use K2\System\Session;

?>
<div class="table-top">
    <div class="table-top-right">
        <a href="add.php?id=<?= $this->data['payer']['id'] ?>" class="btn btn-add ajax-link">Добавить поле</a>
    </div>
</div>
<div class="table-scroll">
    <form method="post" id="form">
        <input type="hidden" name="session" value="<?= $session->getId() ?>">
        <input type="hidden" name="sort_table" value="k2_module_shop_payer<?= $this->data['payer']['id'] ?>">
        <input type="hidden" name="sort_action" value="/k2/admin/dev/field/sort.php">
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
                ?>
                <tr data-url="edit.php?id=<?= $item['id'] ?>">
                    <td class="table-td-move">
                        <input type="hidden" name="sort_field[<?= $item['id'] ?>]" value="1">
                        <div class="icon table-icon-move icon-arrows" title="Сортировка"></div>
                    </td>
                    <td><?= $item['id'] ?></td>
                    <td>
                        <a href="edit.php?id=<?= $item['id'] ?>"><?= html($item['name']) ?></a>
                    </td>
                    <td><?= $item['code'] ?></td>
                    <td><?= $item['type'] ?></td>
                    <td><?= ($item['required'] ? 'Да' : 'Нет') ?></td>
                    <td>
                        <div class="table-icon-wrap">
                            <?php
                            if ($item['system']) {
                                ?>
                                <span class="table-icon icon-empty"></span>
                                <?php
                            } else {
                                ?>
                                <a href="delete.php?id=<?= $item['id'] ?>&session=<?= $session->getId() ?>" class="table-icon table-icon-delete icon-trash-alt hover-red" title="Удалить" onclick="return k2.modal.prompt(this)"></a>
                                <?php
                            }
                            ?>
                            <a href="edit.php?id=<?= $item['id'] ?>" class="table-icon table-icon-edit icon-pencil hover-green ajax-link" title="Редактировать"></a>
                        </div>
                    </td>
                </tr>
                <?php
            }

            if (!$this->data['list']) {
                ?>
                <tr>
                    <td colspan="7" class="table-empty">Нет данных</td>
                </tr>
                <?php
            }
            ?>
            </tbody>
        </table>
    </form>
</div>