<?php
/**
 * @var $this Controller
 */

use K2\System\Controller;

?>
<div class="breadcrumb">
    <?php
    foreach ($this->result as $item) {
        ?>
        <div class="breadcrumb__item">
            <?php
            if (!empty($item['current'])) {
                echo $item['name'];
            } else {
                ?>
                <a href="<?= $item['url'] ?>"><?= $item['name'] ?></a>
                <?php
            }
            ?>
        </div>
        <?php
    }
    ?>
</div>