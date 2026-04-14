<?php
/**
 * @var $this Controller
 * @var $result array
 */

use K2\System\Controller;

foreach ($result['list'] as $category) {
    if (empty($category['products'])) {
        continue;
    }
    ?>
    <section class="section-catalog">
        <div class="box">
            <div class="title"><?= $category['name'] ?></div>
            <div class="grid catalog-list">
                <?php
                foreach ($category['products'] as $item)
                {
                    ?>
                    <div class="flex catalog-item">
                        <a href="<?= $item['url'] ?>" class="catalog-item__photo">
                            <img src="<?= $item['photo']['path'] ?>" alt="<?= $item['photo']['alt'] ?>">
                        </a>
                        <a href="<?= $item['url'] ?>" class="catalog-item__title"><?= $item['name'] ?></a>
                        <div class="flex catalog-item__prices">
                            <div class="actual-price"><?= priceFormat($item['price']) ?></div>
                            <?= ($item['old_price'] ? '<div class="old-price">' . priceFormat($item['old_price']) . '</div>' : '') ?>
                        </div>
                        <form action="" method="post" class="in-cart">
                            <input type="hidden" name="id" value="<?= $item['id'] ?>">
                            <button type="submit" class="btn btn-primary">В корзину</button>
                        </form>
                    </div>
                    <?php
                }
                ?>
            </div>
        </div>
    </section>
    <?php
}