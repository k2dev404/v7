<?php
/**
 * @var $this Controller
 * @var $result array
 */

use K2\System\Controller;

?>
<div class="grid categories">
    <?php
    foreach ($result['list'] as $item) {
        ?>
        <a href="<?= $item['url'] ?>" class="category">
            <span class="category__photo">
                <img src="<?= $item['photo']['path'] ?>" alt="<?= $item['photo']['alt'] ?>">
            </span>
            <span class="category__title"><?= $item['name'] ?></span>
        </a>
        <?php
    }
    ?>
</div>