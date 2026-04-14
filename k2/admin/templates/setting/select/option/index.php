<?php
/**
 * @var $admin Admin
 * @var $request Request
 */

use K2\Admin\Admin;
use K2\System\Request;

if ($request->has('complete')) {
    ?>
    <div class="complete-fade">Данные сохранены</div>
    <?php
}
?>
<form method="post" id="form" class="form">
    <template id="template-tr">
        <tr>
            <td class="table-td-move">
                <div class="icon table-icon-move icon-arrows" title="Сортировка"></div>
            </td>
            <td>

            </td>
            <td>
                <label>
                    <input type="text" name="option[name][]" value="">
                </label>
            </td>
            <td>
                <label>
                    <input type="text" name="option[code][]" value="">
                </label>
            </td>
            <td align="center">
                <div class="table-icon-wrap">
                    <a class="table-icon table-icon-delete table-icon-option-delete icon-trash-alt hover-red"
                       title="Удалить"></a>
                    <a class="table-icon table-icon-option-add icon-plus hover-green" title="Добавить"></a>
                </div>
            </td>
        </tr>
    </template>
    <table class="table table-disable-checked table-select">
        <thead>
        <tr>
            <th width="1%">
                <div class="icon table-icon-move icon-arrows" title="Сортировка"></div>
            </th>
            <th width="1%">id</th>
            <th width="40%">Название</th>
            <th>Символический код</th>
            <th>Действие</th>
        </tr>
        </thead>
        <tbody class="table-sort">
        <?php
        foreach ($this->data['list'] as $item) {
            ?>
            <tr data-has-id="true">
                <td class="table-td-move">
                    <div class="icon table-icon-move icon-arrows" title="Сортировка"></div>
                </td>
                <td><?= $item['id'] ?></td>
                <td>
                    <input type="hidden" name="option[delete][e<?= $item['id'] ?>]" class="option-input-delete"
                           value="0">
                    <label>
                        <input type="text" name="option[name][e<?= $item['id'] ?>]" value="<?= html($item['name']) ?>">
                    </label>
                </td>
                <td>
                    <label>
                        <input type="text" name="option[code][e<?= $item['id'] ?>]" value="<?= html($item['code']) ?>">
                    </label>
                </td>
                <td align="center">
                    <div class="table-icon-wrap">
                        <a class="table-icon table-icon-delete table-icon-option-delete icon-trash-alt hover-red" title="Удалить"></a>
                        <a class="table-icon table-icon-option-add icon-plus hover-green" title="Добавить"></a>
                    </div>
                </td>
            </tr>
            <?php
        }

        foreach (range(0, 4) as $i) {
            ?>
            <tr>
                <td class="table-td-move">
                    <div class="icon table-icon-move icon-arrows" title="Сортировка"></div>
                </td>
                <td></td>
                <td>
                    <label>
                        <input type="text" name="option[name][]" value="">
                    </label>
                </td>
                <td>
                    <label>
                        <input type="text" name="option[code][]" value="">
                    </label>
                </td>
                <td align="center">
                    <div class="table-icon-wrap">
                        <a class="table-icon table-icon-delete table-icon-option-delete icon-trash-alt hover-red" title="Удалить"></a>
                        <a class="table-icon table-icon-option-add icon-plus hover-green" title="Добавить" data-many="true"></a>
                    </div>
                </td>
            </tr>
            <?php
        }
        ?>
        </tbody>
    </table>
    <div class="form-required-message">
        <span class="form-star">*</span> — поля, обязательные для заполнения
    </div>
    <div class="form-sub">
        <input type="submit" name="save" value="Сохранить" class="btn form-sub-add">
    </div>
</form>