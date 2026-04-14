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

$complete = $request->get('complete', Request::TYPE_ASBINT);
$type = $request->get('type', Request::TYPE_STRING);

if ($complete) {
    ?>
    <div class="complete-fade">Кеш удален</div>
    <?php
}
?>
<form action="" class="form" method="post" name="form">
    <input type="hidden" name="action" value="clear">
    <div class="form-item">
        <label>
            <input type="radio" name="type" value="old"<?= opt(!$type || $type == 'old', ' checked') ?>>
            Удалить устаревший кеш
        </label>
    </div>
    <div class="form-item">
        <label>
            <input type="radio" name="type" value="static"<?= opt($type == 'static', ' checked') ?>> Удалить только кеш css, js
        </label>
    </div>
    <div class="form-item">
        <label>
            <input type="radio" name="type" value="page"<?= opt($type == 'page', ' checked') ?>> Удалить только кеш страниц
        </label>
    </div>
    <div class="form-item">
        <label>
            <input type="radio" name="type" value="all"<?= opt($type == 'all', ' checked') ?>> Удалить весь кеш
        </label>
    </div>
    <div class="form-sub">
        <input type="submit" name="save" value="Запустить" class="btn form-sub-add">
    </div>
</form>