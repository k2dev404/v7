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

?>
<div class="table-top">
    <div class="table-top-right">
        <a href="import.php" class="btn btn-white ajax-link">Импортировать</a>
        <a href="" class="btn btn-white" onclick="return k2.modal.window('/k2/admin/dev/group/add.php', {'title': 'Добавить группу', 'type': 'ajax'})">Добавить группу</a>
        <a href="add-simple.php" class="btn btn-add ajax-link">Добавить простой компонент</a>
        <a href="add.php" class="btn btn-add ajax-link">Добавить информационный компонент</a>
    </div>
</div>
<div class="table-scroll">
    <form method="post" id="form">
        <input type="hidden" name="session" value="<?= $session->getId() ?>">
        <table class="table">
            <thead>
            <tr>
                <?php
                K2\Admin\Table::head($this->data['table_head']);
                ?>
            </tr>
            </thead>
            <tbody>
            <?php
            foreach ($this->data['group'] as $group) {
                ?>
                <tr class="table-group table-disable-hover">
                    <td></td>
                    <td colspan="2"><?= $group['name'] ?></td>
                    <td>
                        <div class="table-icon-wrap">
                            <?php
                            if (!empty($group['component'])) {
                                ?>
                                <span class="table-icon icon-empty"></span>
                                <?php
                            } else {
                                ?>
                                <a href="/k2/admin/dev/group/delete.php?id=<?= $group['id'] ?>&session=<?= $session->getId() ?>" class="table-icon table-icon-delete icon-trash-alt hover-red" title="Удалить" onclick="return k2.modal.prompt(this)"></a>
                                <?php
                            }
                            ?>
                            <a href="#" class="table-icon table-icon-edit icon-pencil hover-green" title="Редактировать" onclick="return k2.modal.window('/k2/admin/dev/group/edit.php?id=<?= $group['id'] ?>', {'title': 'Редактировать группу', 'type': 'ajax'}, function(){})"></a>
                        </div>
                        <?php
                        if (!empty($group['component'])) {
                            ?>
                            <div class="icon empty"></div>
                            <?php
                        } else {
                            ?>
                            <a href="/k2/admin/dev/group/delete.php?id=<?= $group['id'] ?>&session=<?= $session->getId() ?>" onclick="return $.prompt(this)" class="icon deleteWhite" title="Удалить группу"></a>
                            <?php
                        }
                        ?>
                    </td>
                </tr>
                <?php
                if (!empty($group['component'])) {
                    foreach ($group['component'] as $item) {
                        ?>
                        <tr data-url="edit.php?id=<?= $item['id'] ?>">
                            <td align="center"><?= $item['id'] ?></td>
                            <td align="left">
                                <a href="edit.php?id=<?= $item['id'] ?>" class="ajax-link"><?= html($item['name']) ?></a>
                            </td>
                            <td><?= $item['code'] ?></td>
                            <td>
                                <div class="table-icon-wrap">
                                    <a href="delete.php?id=<?= $item['id'] ?>&session=<?= $session->getId() ?>" class="table-icon table-icon-delete icon-trash-alt hover-red" title="Удалить" onclick="return k2.modal.prompt(this)"></a>
                                    <a href="edit.php?id=<?= $item['id'] ?>" class="table-icon table-icon-edit icon-pencil hover-green ajax-link" title="Редактировать"></a>
                                </div>
                            </td>
                        </tr>
                        <?php
                    }
                }
            }

            if (!$this->data['group']) {
                ?>
                <tr>
                    <td colspan="<?= count($this->data['table_head']) + 2 ?>" class="table-empty">Нет данных</td>
                </tr>
                <?php
            }
            ?>
            </tbody>
        </table>
    </form>
</div>