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
                <tr data-url="form/?form=<?= $item['id'] ?>">
                    <td align="center"><?= $item['id'] ?></td>
                    <td align="left">
                        <a href="form/?form=<?= $item['id'] ?>"><?= html($item['name']) ?></a>
                    </td>
                    <td><?= $item['count'] ?></td>
                    <td>
                        <div class="table-icon-wrap">
                            <a href="form/?form=<?= $item['id'] ?>"
                               class="table-icon table-icon-edit icon-pencil hover-green" title="Редактировать"></a>
                        </div>
                    </td>
                </tr>
                <?php
            }

            if (empty($this->data['list'])) {
                ?>
                <tr>
                    <td colspan="<?= count($this->data['list']) ?>" class="table-empty">Нет данных</td>
                </tr>
                <?php
            }
            ?>
            </tbody>
        </table>
    </form>
</div>