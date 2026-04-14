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
        <a href="add.php" class="btn btn-add ajax-link">Добавить сайт</a>
    </div>
</div>
<div class="table-scroll">
    <form method="post" id="form">
        <input type="hidden" name="session" value="<?= $current['user']['session'] ?>">
        <table class="table">
            <thead>
            <tr>
                <?php
                K2\Admin\Table::head($this->data['table_head'], $this->data['table_sort']);
                ?>
            </tr>
            </thead>
            <tbody>
            <?php
            foreach ($this->data['list'] as $item) {
                ?>
                <tr data-url="edit.php?id=<?= $item['id'] ?>">
                    <td align="center"><?= $item['id'] ?></td>
                    <td align="left">
                        <a href="edit.php?id=<?= $item['id'] ?>" class="ajax-link"><?= html($item['name']) ?></a>
                    </td>
                    <td>
                        <div class="table-icon-wrap">
                            <?php
                            if (empty($this->data['site_section'][$item['id']])) {
                                ?>
                                <a href="delete.php?id=<?= $item['id'] ?>&session=<?= $session->getId() ?>"
                                   class="table-icon table-icon-delete icon-trash-alt hover-red" title="Удалить"
                                   onclick="return k2.modal.prompt(this)"></a>
                                <?php
                            } else {
                                ?>
                                <a class="table-icon table-icon-empty icon-empty"></a>
                                <?php
                            }

                            if ($item['domain']) {
                                ?>
                                <a href="http://<?= $item['domain'] ?>" class="table-icon table-icon-home icon-home hover-blue" title="Перейти на сайт" target="_blank"></a>
                                <?php
                            } else {
                                ?>
                                <a href="/" class="table-icon table-icon-home icon-home hover-blue" title="Перейти на сайт" target="_blank"></a>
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
                    <td colspan="<?= count($this->data['table_head']) ?>" class="table-empty">Нет данных</td>
                </tr>
                <?php
            }
            ?>
            </tbody>
        </table>
    </form>
</div>