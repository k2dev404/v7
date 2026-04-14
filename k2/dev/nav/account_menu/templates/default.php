<?php
/**
 * @var $this Controller
 */

use K2\System\Controller;

?>
<div class="account-menu">
    <?php
    foreach ($this->result as $item) {
        ?>
        <a href="<?= $item['url'] ?>" <?= opt(!empty($item['current']), ' class="account-menu__active"') ?>><?= $item['name'] ?></a>
        <?php
    }
    ?>
</div>