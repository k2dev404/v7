<?php
/**
 * @var $this Admin
 * @var $request Request
 * @var array $current
 * @var $session Session
 */

use K2\Admin\Admin;
use K2\Field\Html;
use K2\System\Request;
use K2\System\Session;
use K2\Field\Field;

$order = $this->data['order'];

$fieldObj = new Field();
$htmlObj = new Html();

$this->showMessage();
?>
<div class="table-top">
    <div class="table-top-right">
        <a href="view.php?id=<?= $order['id'] ?>" class="btn btn-white">Просмотреть заказ</a>
    </div>
</div>
<form action="?id=<?= $order['id'] ?>" method="post" enctype="multipart/form-data" class="form" name="form">
    <div class="field-group content-simple">
        <div class="field-group-title">Информация о заказе №<?= $order['id'] ?></div>
        <table class="shop-table-group">
            <tr>
                <td>Статус:</td>
                <td>
                    <div class="shop-table-status">
                        <label>
                            <select name="status">
                                <?php
                                if (!empty($order['list']['status'])) {
                                    $requestStatus = $request->getPost('status');

                                    foreach ($order['list']['status'] as $item) {
                                        ?>
                                        <option value="<?= $item['id'] ?>"<?= opt($item['id'] == $requestStatus, ' selected=""') ?>><?= $item['name'] ?></option>
                                        <?php
                                    }
                                }
                                ?>
                            </select>
                        </label>
                    </div>
                </td>
            </tr>
            <tr>
                <td>Дата создания:</td>
                <td><?= $order['date_created_format'] ?></td>
            </tr>
            <tr>
                <td>Кем создан:</td>
                <td>
                    <?php
                    if (!empty($order['user_created_array'])) {
                        ?>
                        <a href="/k2/admin/user/edit.php?id=<?= $order['user_created_array']['id'] ?>"><?= html($order['user_created_array']['login']) ?></a>
                        <?php
                    } else {
                        ?>
                        Незарегистрированный пользователь
                        <?php
                    }
                    ?>
                </td>
            </tr>
            <?php
            if (!empty($order['date_updated_format'])) {
                ?>
                <tr>
                    <td>Дата изменения:</td>
                    <td><?= $order['date_updated_format'] ?></td>
                </tr>
                <?php
                if (!empty($order['user_updated_array'])) {
                    ?>
                    <tr>
                        <td>Кем изменен:</td>
                        <td>
                            <a href="/k2/admin/user/edit.php?id=<?= $order['user_updated_array']['id'] ?>"><?= html($order['user_updated_array']['login']) ?></a>
                        </td>
                    </tr>
                    <?php
                }
            }
            ?>
            <tr>
                <td>Способ оплаты:</td>
                <td>
                    <label>
                        <select name="payment">
                            <?php
                            if (!empty($order['list']['payment'])) {
                                $requestPayment = $request->getPost('payer');

                                foreach ($order['list']['payment'] as $item) {
                                    ?>
                                    <option value="<?= $item['id'] ?>"<?= opt($item['id'] == $requestPayment, ' selected=""') ?>><?= $item['name'] ?></option>
                                    <?php
                                }
                            }
                            ?>
                        </select>
                    </label>
                </td>
            </tr>
            <tr>
                <td>Способ доставки:</td>
                <td>
                    <label>
                        <select name="delivery">
                            <?php
                            if (!empty($order['list']['delivery'])) {
                                $requestDelivery = $request->getPost('delivery');

                                foreach ($order['list']['delivery'] as $item) {
                                    ?>
                                    <option value="<?= $item['id'] ?>"<?= opt($item['id'] == $requestDelivery, ' selected=""') ?> data-address="<?= $item['address'] ?>"><?= $item['name'] ?></option>
                                    <?php
                                }
                            }
                            ?>
                        </select>
                    </label>
                </td>
            </tr>
            <tr>
                <td>Плательщик:</td>
                <td>
                    <label>
                        <select name="payer">
                            <?php
                            if (!empty($order['list']['payer'])) {
                                $requestPayer = $request->getPost('payer');

                                foreach ($order['list']['payer'] as $item) {
                                    ?>
                                    <option value="<?= $item['id'] ?>"<?= opt($item['id'] == $requestPayer, ' selected=""') ?>><?= $item['name'] ?></option>
                                    <?php
                                }
                            }
                            ?>
                        </select>
                    </label>
                </td>
            </tr>
        </table>
    </div>


    <div class="field-group content-simple">
        <div class="field-group-title">Информация о пользователе</div>
        <table class="shop-table-group" id="block-payer-element">
            <?php
            foreach ($order['payer_element_array'] as $item) {
                if (is_null($request->getPost($item['code']))) {
                    $request->setPost($item['code'], $item['value']);
                }

                echo $fieldObj->show($item, '<tr><td>%name%:</td><td><div class="form-item-field">%field%</div></td></tr>');
            }

            if ($order['text']) {
                ?>
                <tr>
                    <td>Комментарий к заказу:</td>
                    <td><?= $htmlObj->textarea(['value' => $order['text']]) ?></td>
                </tr>
                <?php
            }
            ?>
        </table>
    </div>
    <div class="field-group content-simple field-group-block-address" <?= opt(empty($order['address_array']), 'style="display: none"') ?>>
        <div class="field-group-title">Информация о доставке</div>
        <table class="shop-table-group" id="block-address">
            <?php
            if (!empty($order['address_array'])) {
                foreach ($order['address_array'] as $item) {
                    if (is_null($request->getPost($item['code'])) && isset($item['value'])) {
                        $request->setPost($item['code'], $item['value']);
                    }

                    echo $fieldObj->show($item, '<tr><td>%name%:</td><td><div class="form-item-field">%field%</div></td></tr>');
                }
            }
            ?>
        </table>
    </div>

    <template id="template-tr">
        <tr>
            <td>
                <div class="form-item-field">
                    <label><input type="text" name="cart[name][]" value=""></label>
                </div>
            </td>
            <td>
                <div class="form-item-field">
                    <label><input type="text" name="cart[article][]" value=""></label>
                </div>
            </td>
            <td>
                <div class="shop-form-product-prop">
                    <div class="form-item-field">
                        <label><input type="text" name="cart[new_data][key][]" value=""></label>
                    </div>
                    <div class="form-item-field">
                        <label><input type="text" name="cart[new_data][value][]" value=""></label>
                    </div>
                </div>
            </td>
            <td>
                <div class="form-item-field">
                    <label><input type="text" name="cart[quantity][]" value=""></label>
                </div>
            </td>
            <td>
                <div class="form-item-field">
                    <label><input type="text" name="cart[price][]" value=""></label>
                </div>
            </td>
            <td></td>
            <td>
                <div class="table-icon-wrap">
                    <a class="table-icon table-icon-delete icon-trash-alt table-icon-option-delete hover-red"
                       title="Удалить"></a>
                    <a class="table-icon table-icon-option-add icon-plus hover-green" title="Добавить"></a>
                </div>
            </td>
        </tr>
    </template>

    <div class="field-group content-simple">
        <div class="field-group-title">Состав заказа</div>
        <table class="table shop-table-cart">
            <thead>
            <tr>
                <th width="30%">Наименование</th>
                <th>Артикул</th>
                <th>Свойства</th>
                <th>Количество</th>
                <th>Цена</th>
                <th>Сумма</th>
                <th>Действие</th>
            </tr>
            </thead>
            <tbody>
            <?php
            $total = 0;
            foreach ($order['cart_array'] as $item) {
                ?>
                <tr data-has-id="true">
                    <td>
                        <input type="hidden" name="cart[delete][e<?= $item['id'] ?>]" class="option-input-delete" value="0">
                        <div class="form-item-field">
                            <label><input type="text" name="cart[name][e<?= $item['id'] ?>]" value="<?= html($item['name']) ?>"></label>
                        </div>
                    </td>
                    <td>
                        <div class="form-item-field">
                            <label><input type="text" name="cart[article][e<?= $item['id'] ?>]" value="<?= html($item['article']) ?>"></label>
                        </div>
                    </td>
                    <td>
                        <?php
                        if ($item['data']) {
                            foreach ($item['data'] as $name => $value) {
                                ?>
                                <div class="shop-form-product-prop">
                                    <div class="form-item-field">
                                        <label><input type="text" name="cart[data][e<?= $item['id'] ?>][key][]" value="<?= html($name) ?>"></label>
                                    </div>
                                    <div class="form-item-field">
                                        <label><input type="text" name="cart[data][e<?= $item['id'] ?>][value][]" value="<?= html($value) ?>"></label>
                                    </div>
                                </div>
                                <?php
                            }
                        }
                        ?>
                        <div class="shop-form-product-prop">
                            <div class="form-item-field">
                                <label><input type="text" name="cart[data][e<?= $item['id'] ?>][key][]" value=""></label>
                            </div>
                            <div class="form-item-field">
                                <label><input type="text" name="cart[data][e<?= $item['id'] ?>][value][]" value=""></label>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="form-item-field">
                            <label><input type="text" name="cart[quantity][e<?= $item['id'] ?>]"
                                          value="<?= $item['quantity'] ?>"></label>
                        </div>
                    </td>
                    <td>
                        <div class="form-item-field">
                            <label><input type="text" name="cart[price][e<?= $item['id'] ?>]"
                                          value="<?= $item['price'] ?>"></label>
                        </div>
                    </td>
                    <td nowrap=""><?= $item['total_format'] ?> ₽</td>
                    <td>
                        <div class="table-icon-wrap">
                            <a class="table-icon table-icon-delete icon-trash-alt table-icon-option-delete hover-red"
                               title="Удалить"></a>
                            <a class="table-icon table-icon-option-add icon-plus hover-green" title="Добавить"></a>
                        </div>
                    </td>
                </tr>
                <?php
            }
            ?>
            <tr>
                <td colspan="5" align="right">Стоимость товаров:</td>
                <td nowrap=""><?= $order['total_format'] ?> ₽</td>
                <td></td>
            </tr>
            <tr>
                <td colspan="5" align="right">Стоимость доставки:</td>
                <td nowrap=""><?= $order['delivery_price_format'] ?> ₽</td>
                <td></td>
            </tr>
            <?php
            if (!empty($order['discount'])) {
                ?>
                <tr>
                    <td colspan="5" align="right">Скидка:</td>
                    <td nowrap=""><?= $order['discount'] ?> ₽</td>
                    <td></td>
                </tr>
                <?php
            }

            if (!empty($order['markup'])) {
                ?>
                <tr>
                    <td colspan="5" align="right">Наценка:</td>
                    <td nowrap=""><?= $order['markup'] ?> ₽</td>
                    <td></td>
                </tr>
                <?php
            }
            ?>
            <tr>
                <td colspan="5" align="right"><b>Итого к оплате</b>:</td>
                <td nowrap=""><b><?= $order['price_format'] ?> ₽</b></td>
                <td></td>
            </tr>
            </tbody>
        </table>
        <div class="form-item">
            <label>
                <input type="hidden" name="active" value="0">
                <input type="checkbox" name="calc_order" value="1" <?= $htmlObj->isChecked($request->getPost('calc_order')) ?>>
                Пересчитать стоимость заказа
            </label>
        </div>
    </div>
    <div class="form-required-message">
        <span class="form-star">*</span> — поля, обязательные для заполнения<br>
    </div>
    <div class="form-sub">
        <input type="submit" name="save" value="Сохранить" class="btn form-sub-add">
        <input type="submit" name="apply" value="Применить" class="btn form-sub-apply">
        <a href="/k2/admin/module/shop/order/" class="btn btn-white form-sub-cancel ajax-link">Отменить</a>
    </div>
</form>
<script>
    k2.table.option();

    $(document).on('change', '.form select[name=delivery]', function () {
        let v = $('.form select[name=delivery]').val();

        $.post('edit-element.php?id=<?=$order['id']?>&delivery=' + v, {}, function (data) {
            let html = '';
            if (data.address.length) {
                html = data.address;
                $('.field-group-block-address').show();
            } else {
                $('.field-group-block-address').hide();
            }

            $('#block-address').html(html);
        });
    });

    $(document).on('change', '.form select[name=payer]', function () {
        let v = $('.form select[name=payer]').val();

        $.post('edit-element.php?id=<?=$order['id']?>&payer=' + v, {}, function (data) {
            let html = '';
            if (data.payer.length) {
                html = data.payer;
            }

            $('#block-payer-element').html(html);
        });
    });
</script>