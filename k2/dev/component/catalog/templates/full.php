<?php
/**
 * @var $this Controller
 * @var $result array
 */

use K2\System\Controller;

?>
<div class="flex product">
    <div class="product__gallery">
        <div class="product__photo gallery">
            <div class="swiper">
                <div class="swiper-wrapper">
                    <?php
                    foreach ($result['photos'] as $item) {
                        ?>
                        <div class="swiper-slide">
                            <a href="<?= $item['full']['path'] ?>" data-fancybox="gallery">
                                <img src="<?= $item['preview']['path'] ?>" alt="<?= $item['preview']['alt'] ?>">
                            </a>
                        </div>
                        <?php
                    }
                    ?>
                </div>
            </div>
            <div class="gallery__nav">
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>

            <div class="gallery__pagination swiper-pagination"></div>
        </div>
        <div class="product__preview">
            <div thumbsSlider="" class="swiper">
                <div class="swiper-wrapper">
                    <?php
                    foreach ($result['photos'] as $item) {
                        ?>
                        <div class="swiper-slide">
                            <img src="<?= $item['preview']['path'] ?>" alt="<?= $item['preview']['alt'] ?>">
                        </div>
                        <?php
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
    <div class="product__description">
        <h1><?php $this->showH1(); ?></h1>
        <div class="flex product__prices">
            <div class="actual-price"><?= priceFormat($result['price']) ?></div>
            <?= ($result['old_price'] ? '<div class="old-price">' . priceFormat($result['old_price']) . '</div>' : '') ?>
        </div>
        <form action="" method="post" class="in-cart">
            <input type="hidden" name="id" value="<?= $result['id'] ?>">
            <div class="flex product__basket">
                <div class="flex counter">
                    <button type="button" class="counter__action" data-operation="minus"></button>
                    <input type="text" name="quantity" value="1" readonly="">
                    <button type="button" class="counter__action" data-operation="plus"></button>
                </div>
                <button type="submit" class="btn btn-primary">Добавить в корзину</button>
            </div>
        </form>
        <div class="props">
            <?php
            foreach ($result['props'] as $key => $value) {
                ?>
                <div class="prop">
                    <span class="prop__title"><?= $key ?></span>
                    <span class="prop__value"><?= $value ?></span>
                </div>
                <?php
            }
            ?>
        </div>
    </div>
</div>
