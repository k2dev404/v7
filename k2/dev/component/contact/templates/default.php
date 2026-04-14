<?php
/**
 * @var $this Controller
 */

use K2\System\Controller;

?>
<div class="flex contact">
    <div class="contact__description">
        <div class="contact__title">
            Задавайте вопросы удобным вам способом
        </div>
        <div class="flex contact__method">
            <div class="item">
                <a href="tel:+79094146077"><img src="/assets/images/icon/phone.svg" alt="">+7 (000) 000-00-00</a>
            </div>
            <div class="item">
                <a href="https://wa.me/+70000000000"><img src="/assets/images/icon/whatsapp.svg" alt="">Whatsapp</a>
            </div>
            <div class="item">
                <a href="https://www.instagram.com/"><img src="/assets/images/icon/instagram.svg" alt="">instagram</a>
            </div>
            <div class="item">
                <a href="mailto:demo.k2cms"><img src="/assets/images/icon/email.svg" alt="">demo.k2cms</a>
            </div>
        </div>
    </div>
    <div class="contact__form">
        <div class="contact-form">
            <div class="message-done">Спасибо, сообщение отправлено</div>
            <form action="" method="post">
                <label class="field">
                    <input type="text" name="name" class="field__input" placeholder="Ваше имя">
                </label>
                <label class="field">
                    <input type="tel" name="phone" class="field__input" placeholder="Номер телефона *" required>
                </label>
                <label class="field">
                    <input type="email" name="email" class="field__input" placeholder="Эл. почта *" required>
                </label>
                <label class="field">
                    <textarea name="text" class="field__textarea" placeholder="Ваш вопрос *" required></textarea>
                </label>
                <button type="submit" class="btn btn-primary">Отправить</button>

                <div class="contact-note">Нажимая на кнопку, вы даете согласие на обработку персональных данных и соглашаетесь c <a href="/privacy/" target="_blank">политикой конфиденциальности</a>.</div>
            </form>
        </div>
    </div>
</div>
