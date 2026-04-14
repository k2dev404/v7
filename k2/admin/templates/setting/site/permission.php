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

$this->showMessage();

$id = $request->get('id', $request::TYPE_ASBINT);
$permission = $request->getPost('permission', $request::TYPE_STRING);
$permissionSite = $request->getPost('permission_site', $request::TYPE_ARRAY);
?>
<form action="?id=<?= $id ?>" method="post" id="form" class="form">
    <div class="table-scroll">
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
            <tr>
                <td>Значение по умолчанию</td>
                <td>
                    <label>
                        <select name="permission">
                            <?php
                            foreach ($this->data['permission_action'] as $key => $name) {
                                if ($key == 'default') {
                                    continue;
                                }

                                ?>
                                <option value="<?= $key ?>"<?= opt($permission == $key, 'selected=""') ?>><?= $name ?></option>
                                <?php
                            }
                            ?>
                        </select>
                    </label>
                </td>
            </tr>
            <?php
            foreach ($this->data['list'] as $i => $item) {
                if (!$i) {
                    continue;
                }

                ?>
                <tr>
                    <td>
                        <a href="/k2/admin/user/group/edit.php?id=<?= $item['id'] ?>"><?= html($item['name']) ?></a>
                    </td>
                    <td>
                        <label>
                            <select name="permission_site[<?= $item['id'] ?>]">
                                <?php
                                foreach ($this->data['permission_action'] as $key => $name) {
                                    ?>
                                    <option value="<?= $key ?>"<?= opt(!empty($permissionSite[$item['id']]) && $permissionSite[$item['id']] == $key, 'selected=""') ?>><?= $name ?></option>
                                    <?php
                                }
                                ?>
                            </select>
                        </label>
                    </td>
                </tr>
                <?php
            }

            if (!$this->data['list']) {
                ?>
                <tr>
                    <td colspan="2" class="table-empty">Нет данных</td>
                </tr>
                <?php
            }
            ?>
            </tbody>
        </table>
    </div>
    <div class="form-required-message">
        <span class="form-star">*</span> — поля, обязательные для заполнения
    </div>
    <div class="form-sub">
        <input type="submit" name="apply" value="Сохранить" class="btn form-sub-add">
    </div>
</form>