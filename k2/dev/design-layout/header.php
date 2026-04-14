<?php
/**
 * @var $this Controller
 */

use K2\System\Controller;

?>
<header>
    <div class="box">
        <div class="flex header">
            <a href="/" class="header__logo">
                <img src="/assets/images/logo.png" alt="">
            </a>
            <div class="flex header__right">
                <ul class="flex header__menu">
                    <li>
                        <a href="/catalog/toys/">Вязаные игрушки</a>
                    </li>
                    <li>
                        <a href="/catalog/blankets/">Пледы</a>
                    </li>
                    <li>
                        <a href="/about/">О нас</a>
                    </li>
                    <li>
                        <a href="/delivery/">Доставка и оплата</a>
                    </li>
                    <li>
                        <a href="/contact/">Контакты</a>
                    </li>
                </ul>
                <a href="/cart/" rel="nofollow" class="header-cart active">
                    <span>0</span>
                </a>
            </div>
        </div>
        <div class="mobile-header">
            <div class="flex mobile-header__box">
                <div class="flex mobile-header__menu">
                    <div></div>
                </div>
                <a href="/" class="mobile-header__logo">
                    <img src="/assets/images/mobile/logo.png" alt="">
                </a>
                <a href="/cart/" class="header-cart active" rel="nofollow">
                    <span>0</span>
                </a>
            </div>
        </div>
        <div class="mobile-menu">
            <div class="mobile-menu__box">
                <div class="close mobile-menu__close"></div>
                <ul class="flex mobile-menu__items">
                    <li>
                        <a href="/catalog/toys/">Вязаные игрушки</a>
                    </li>
                    <li>
                        <a href="/catalog/blankets/">Пледы</a>
                    </li>
                    <li>
                        <a href="/about/">О нас</a>
                    </li>
                    <li>
                        <a href="/delivery/">Доставка и оплата</a>
                    </li>
                    <li>
                        <a href="/contact/">Контакты</a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="layer-wrapper">
            <div class="layer-added hide">
                <div class="flex layer-added__box">
                    <div class="layer-added__photo"></div>
                    <div class="layer-added__description">
                        <div class="layer-added__title">Товар добавлен в корзину!</div>
                        <div class="flex layer-added__order">
                            <a href="/order/" class="btn btn-blue">Оформить заказ</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
<script>
    <?=file_get_contents($_SERVER['DOCUMENT_ROOT'] . '/assets/js/fast.js')?>
</script>