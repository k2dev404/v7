<template class="seo-tag-template-section">
    <div class="seo-tag-button">
        <div class="seo-tag-icon icon-bars"></div>
        <div class="seo-tag-menu">
            <div class="seo-tag-menu-body">
                <span class="seo-tag-menu-section">Поля раздела</span>
                <?php
                foreach ($this->data['field']['section'] as $item) {
                    ?>
                    <a data-code="<?= $item['code'] ?>"><?= $item['name'] ?></a>
                    <?php
                }
                ?>
            </div>
            <div class="seo-tag-menu-bottom">
                <label>
                    <input type="checkbox" name="lower"> В нижнем регистре
                </label>
            </div>
        </div>
    </div>
</template>
<?php

if ($this->data['component']['category']) {
    ?>
    <template class="seo-tag-template-category">
        <div class="seo-tag-button">
            <div class="seo-tag-icon icon-bars"></div>
            <div class="seo-tag-menu">
                <div class="seo-tag-menu-body">
                    <span class="seo-tag-menu-section">Поля раздела</span>
                    <?php
                    foreach ($this->data['field']['section'] as $item) {
                        ?>
                        <a data-code="<?= $item['code'] ?>"><?= $item['name'] ?></a>
                        <?php
                    }
                    ?>
                    <span class="seo-tag-menu-section">Поля категорий</span>
                    <?php
                    foreach ($this->data['field']['category'] as $item) {
                        ?>
                        <a data-code="<?= $item['code'] ?>"><?= $item['name'] ?></a>
                        <?php
                    }
                    ?>
                </div>
                <div class="seo-tag-menu-bottom">
                    <label>
                        <input type="checkbox" name="lower"> В нижнем регистре
                    </label>
                </div>
            </div>
        </div>
    </template>
    <?php
}
?>

<template class="seo-tag-template-element">
    <div class="seo-tag-button">
        <div class="seo-tag-icon icon-bars"></div>
        <div class="seo-tag-menu">
            <div class="seo-tag-menu-body">
                <span class="seo-tag-menu-section">Поля раздела</span>
                <?php
                foreach ($this->data['field']['section'] as $item) {
                    ?>
                    <a data-code="<?= $item['code'] ?>"><?= $item['name'] ?></a>
                    <?php
                }
                if ($this->data['component']['category']) {
                    ?>
                    <span class="seo-tag-menu-section">Поля категорий</span>
                    <?php
                    foreach ($this->data['field']['category'] as $item) {
                        ?>
                        <a data-code="<?= $item['code'] ?>"><?= $item['name'] ?></a>
                        <?php
                    }
                }
                ?>
                <span class="seo-tag-menu-section">Поля элементов</span>
                <?php
                foreach ($this->data['field']['element'] as $item) {
                    ?>
                    <a data-code="<?= $item['code'] ?>"><?= $item['name'] ?></a>
                    <?php
                }
                ?>
            </div>
            <div class="seo-tag-menu-bottom">
                <label>
                    <input type="checkbox" name="lower"> В нижнем регистре
                </label>
            </div>
        </div>
    </div>
</template>
<script>
    $(function () {
        let hex = '|' + Math.random() + '|';

        $('.seo-tag-textarea').each(function () {
            let p = $(this).parent();

            p.addClass('seo-tag-label');
            p.append($('.seo-tag-template-' + $('textarea', p).attr('data-type')).html());
        });


        $(document).on('click', '.seo-tag-icon', function () {
            let p = $(this).parent();
            let t = $('textarea', $(this).closest('label'));

            if (p.hasClass('seo-tag-button-show')) {
                p.removeClass('seo-tag-button-show');
            } else {
                $('.seo-tag-button').removeClass('seo-tag-button-show');
                p.addClass('seo-tag-button-show');
            }

            let v = '';

            t = t[0];

            if (document.selection) {
                t.focus();
                let sel = document.selection.createRange();
                v = sel.text;
            } else if (t.selectionStart || t.selectionStart == '0') {
                let startPos = t.selectionStart;
                let endPos = t.selectionEnd;
                let scrollTop = t.scrollTop;
                v = t.value.substring(0, startPos) + hex + t.value.substring(endPos, t.value.length);
            } else {
                v = hex;
            }

            window.v = v;

            return false;
        });

        $(document).mouseup(function (e) {
            let d = $('.seo-tag-button');
            if (!d.is(e.target) && d.has(e.target).length === 0) {
                d.removeClass('seo-tag-button-show');
            }
        });

        $(document).on('click', '.seo-tag-menu a', function () {
            let p = $(this).closest('label');
            let code = $(this).attr('data-code');

            if ($('input[name=lower]', p).is(':checked')) {
                code += '.lower';
            }

            $('textarea', p).val((window.v).replace(hex, '{' + code + '}'));

            $('.seo-tag-button-show').removeClass('seo-tag-button-show');

            return false;
        });
    });
</script>