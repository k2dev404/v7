<?php
/**
 * @var $this Controller
 */

use K2\System\Controller;

?>
<footer>
    <div class="box flex footer__box">
        <div class="flex footer__main">
            <div>
                <div class="footer__logo"></div>
                <div class="footer__slogan">Интернет-магазин вязаных изделий</div>
            </div>
            <div>
                <ul class="flex footer__menu">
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
        <div class="flex footer__bottom">
            <div class="footer__copy">&copy; <?= date('Y') ?> demo.k2cms</div>
            <div class="flex footer__docs">
                <a href="/privacy/">Политика конфиденциальности и оферта</a>
            </div>
        </div>
    </div>
</footer>