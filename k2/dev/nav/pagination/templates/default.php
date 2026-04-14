<?php
/**
 * @var $this Controller
 */

use K2\System\Controller;

?>
<nav>
    <?php
    foreach ($this->result['pages'] as $item) {
        if(isset($item['current'])) {
            ?>
            <b><?= $item['page'] ?></b>
            <?php
        } else {
            ?>
            <a href="<?= $item['url'] ?>"><?= $item['page'] ?></a>
            <?php
        }

    }
    ?>
</nav>