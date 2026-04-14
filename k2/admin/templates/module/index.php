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
            foreach ($this->data['list'] as $item) {
                ?>
                <tr data-url="<?= $item['code'] ?>/">
                    <td><a href="<?= $item['code'] ?>/"><?= html($item['name']) ?></a></td>
                    <td><?= html($item['text']) ?></td>
                    <td><?= html($item['version']) ?></td>
                    <td>
                        <div class="table-icon-wrap">
                            <?php
                            if (!$item['system']) {
                                if ($item['active']) {
                                    ?>
                                    <a href="deactive.php?module=<?= $item['code'] ?>&session=<?= $session->getId() ?>"
                                       class="table-icon icon-check-square" title="Деактивировать"
                                       onclick="return k2.modal.prompt(this, 'Деактивировать модуль?')"></a>
                                    <?php
                                } else {
                                    ?>
                                    <a href="active.php?module=<?= $item['code'] ?>&session=<?= $session->getId() ?>"
                                       class="table-icon icon-square" title="Активировать"></a>
                                    <?php
                                }
                            } else {
                                ?>
                                <a class="table-icon icon-empty"></a>
                                <?php
                            }
                            ?>
                            <a href="<?= $item['code'] ?>/" class="table-icon table-icon-edit icon-pencil hover-green"
                               title="Редактировать"></a>
                        </div>
                    </td>
                </tr>
                <?php
            }

            if (!$this->data['list']) {
                ?>
                <tr>
                    <td colspan="4" class="table-empty">Нет данных</td>
                </tr>
                <?php
            }
            ?>
            </tbody>
        </table>
    </form>
</div>