<?php
/**
 * @var $this Controller
 * @var $result array
 */

use K2\System\Controller;

?>
<div class="cart">
    <form action="" method="post">
        <?php
        foreach ($result['list'] as $item) {
            ?>
            <div class="flex cart__item">
                <div class="col col__photo">
                    <a href="<?= $item['url'] ?>"><img src="<?= $item['photo'] ?>" alt=""></a>
                </div>
                <div class="col col__title">
                    <a href="<?= $item['url'] ?>"><?= $item['name'] ?></a>
                </div>
                <div class="col col__counter">
                    <div class="flex counter" data-type="cart">
                        <button type="button" class="counter__action" data-operation="minus"></button>
                        <input type="text" name="quantity[<?= $item['id'] ?>]" value="<?= $item['quantity'] ?>" readonly="">
                        <button type="button" class="counter__action" data-operation="plus"></button>
                    </div>
                </div>
                <div class="col col__price">
                    <div class="actual-price"><?= priceFormat($item['price']) ?></div>
                </div>
                <div class="col col__delete">
                    <div class="close cart__delete" data-id="<?= $item['id'] ?>"></div>
                </div>
            </div>
            <?php
        }
        ?>
    </form>
    <div class="flex cart-action">
        <div class="cart-action__left">
            <a href="/order/" class="btn btn-primary">Оформить заказ</a>
        </div>
        <div class="cart-action__right">
            <div class="flex cart-total">
                <div class="cart-total__title">Итого</div>
                <div class="cart-total__value"><?= priceFormat($result['sum']) ?></div>
            </div>
        </div>
    </div>
</div>