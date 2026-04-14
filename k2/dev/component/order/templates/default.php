<?php
/**
 * @var $this Controller
 * @var $result array
 */

use K2\System\Controller;

?>
<form action="?action=order" method="post" class="order-form">
    <!-- order -->

    <div class="flex order">
        <div class="order__left">
            <div class="order__group">
                <div class="order__title">Способ доставки</div>
                <div class="order__group-box">
                    <?php
                    foreach ($result['deliveries'] as $delivery) {
                        ?>
                        <label class="order-option">
                            <input type="radio" name="delivery" value="<?= $delivery['id'] ?>" required=""<?= opt(isset($delivery['checked']), ' checked') ?>>
                            <span class="order-option__cation">
                                <span class="order-option__title"><?= $delivery['name'] ?></span>
                                <span class="order-option__price"><?= ($delivery['price'] > 0 ? priceFormat($delivery['price']) : 'бесплатно') ?></span>
                            </span>
                            <span class="order-option__text"><?= $delivery['text'] ?></span>
                        </label>
                        <?php
                    }
                    ?>
                </div>
            </div>
            <div class="order__group">
                <div class="order__title">Способ оплаты</div>
                <div class="order__group-box">
                    <?php
                    foreach ($result['payments'] as $payment) {
                        ?>
                        <label class="order-option">
                            <input type="radio" name="payment" value="<?= $payment['id'] ?>" required=""<?= opt(isset($payment['checked']), ' checked') ?>>
                            <span class="order-option__cation">
                                <span class="order-option__title"><?= $payment['name'] ?></span>
                            </span>
                            <span class="order-option__text"><?= $payment['text'] ?></span>
                        </label>
                        <?php
                    }
                    ?>
                </div>
            </div>
            <div class="order__group">
                <div class="order__title">Контактная информация</div>
                <div class="order__group-box">
                    <?php
                    foreach ($result['fields'] as $field) {
                        ?>
                        <label class="field">
                            <input type="<?= $field['type'] ?>" name="<?= $field['code'] ?>" value="<?= html($field['value']) ?>" placeholder="<?= $field['name'] ?> <?= opt($field['required'], '*') ?>"<?= opt($field['required'], 'required') ?>>
                        </label>
                        <?php
                    }
                    ?>
                    <label class="field">
                        <textarea name="comment" placeholder="Комментарий к заказу"><?= html($result['comment']) ?></textarea>
                    </label>
                </div>
            </div>
        </div>
        <div class="order__right">
            <div class="order-cart">
                <?php
                foreach ($result['cart'] as $item) {
                    ?>
                    <div class="flex order-cart__item">
                        <div class="order-cart__photo">
                            <img src="<?= $item['photo'] ?>" alt="">
                        </div>
                        <div class="order-cart__description">
                            <a href="<?= $item['url'] ?>" class="order-cart__title"><?= $item['name'] ?></a>
                            <div class="flex order-cart__price">
                                <div class="actual-price"><?= priceFormat($item['price']) ?></div>
                                <div class="order-cart__measure">x <?= $item['quantity'] ?> шт.</div>
                            </div>
                        </div>
                    </div>
                    <?php
                }
                ?>
            </div>
            <div class="order-total">
                <div class="order-total__box">
                    <?php
                    if (!empty($result['delivery_price'])) {
                        ?>
                        <div class="flex order-total__item">
                            <div class="order-total__title">Доставка</div>
                            <div class="order-total__value"><?= priceFormat($result['delivery_price']) ?></div>
                        </div>
                        <?php
                    }
                    ?>
                    <div class="flex order-total__item">
                        <div class="order-total__title">Итого</div>
                        <div class="order-total__value"><?= priceFormat($result['sum']) ?></div>
                    </div>
                </div>
                <div class="order-button">
                    <button class="btn btn-primary">Оформить заказ</button>
                </div>
                <label class="field field-agreement">
                    <input type="checkbox" name="agreement" value="" checked="" required="">
                    <span class="checkbox-helper"></span>
                    Нажав на “Оформить заказ” Вы соглашаетесь на <a href="/privacy/" class="under" target="_blank">обработку персональных данных</a> в соответствии с Федеральным законом от 27.07.2006 г. №153-ФЗ
                </label>
            </div>
        </div>
    </div>
    <!-- order -->
</form>
