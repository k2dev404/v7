<?php
/**
 * @var $this Admin
 * @var $request Request
 * @var $session Session
 * @var $request Request
 * @var array $current
 */

use K2\Admin\Admin;
use K2\System\Request;
use K2\System\Session;

?>
<div class="main-table">
    <?php
    foreach ($this->data['top_menu'] as $item) {
        ?>
        <div class="main-table-item">
            <div class="main-table-item-title"><?= $item['title'] ?></div>
            <div class="main-table-item-child">
                <?php
                if ($item['child']) {
                    foreach ($item['child'] as $child) {
                        ?>
                        <a href="<?= $child['url'] ?>" class="ajax-link"><?= $child['title'] ?></a>
                        <?php
                    }
                }
                ?>
            </div>
        </div>
        <?php
    }
    ?>
</div>