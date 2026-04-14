<?php
/**
 * @var $this Admin
 * @var $request Request
 * @var array $current
 * @var $session Session
 */

use K2\Admin\Admin;
use K2\System\Request;
use K2\System\Session;

$order = $this->data['order'];
?>
<div class="table-top">
    <div class="table-top-right">
        <a href="edit.php?id=<?= $order['id'] ?>" class="btn btn-white">Редактировать заказ</a>
        <a href="print.php?id=<?= $order['id'] ?>" class="btn btn-white" target="_blank">Печать заказа</a>
    </div>
</div>
<div class="field-group content-simple">
    <div class="field-group-title">Информация о заказе №<?= $order['id'] ?></div>
    <table class="shop-table-group">
        <tr>
            <td>Статус:</td>
            <td>
                <form action="" method="post" class="shop-form-status">
                    <div class="form shop-table-status">
                        <label>
                            <select name="status">
                                <?php
                                if ($order['list']['status']) {
                                    foreach ($order['list']['status'] as $item) {
                                        ?>
                                        <option value="<?= $item['id'] ?>"<?= opt($item['id'] == $order['status'], ' selected=""') ?>><?= $item['name'] ?></option>
                                        <?php
                                    }
                                }
                                ?>
                            </select>
                        </label>
                        <button type="submit" class="btn">Сохранить</button>
                    </div>
                </form>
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
            <td><?= (!empty($order['payment_array']['name']) ? html($order['payment_array']['name']) : '-') ?></td>
        </tr>
        <tr>
            <td>Способ доставки:</td>
            <td><?= (!empty($order['delivery_array']['name']) ? html($order['delivery_array']['name']) : '-') ?></td>
        </tr>
        <tr>
            <td>Плательщик:</td>
            <td><?= (!empty($order['payer_array']['name']) ? html($order['payer_array']['name']) : '-') ?></td>
        </tr>
    </table>
</div>

<div class="field-group content-simple">
    <div class="field-group-title">Информация о пользователе</div>
    <table class="shop-table-group">
        <?php
        foreach ($order['payer_element_array'] as $item) {
            ?>
            <tr>
                <td><?= $item['name'] ?>:</td>
                <td><?= $item['value_format'] ?></td>
            </tr>
            <?php
        }

        if (!empty($order['text'])) {
            ?>
            <tr>
                <td>Комментарий к заказу:</td>
                <td><?= html($order['text']) ?></td>
            </tr>
            <?php
        }
        ?>
    </table>
</div>
<?php
if (!empty($order['address_array'])) {
    ?>
    <div class="field-group content-simple">
        <div class="field-group-title">Информация о доставке</div>
        <table class="shop-table-group">
            <?php
            foreach ($order['address_array'] as $item) {
                ?>
                <tr>
                    <td><?= $item['name'] ?>:</td>
                    <td><?= $item['value_format'] ?></td>
                </tr>
                <?php
            }
            ?>
        </table>
    </div>
    <?php
}
?>

<div class="field-group content-simple">
    <div class="field-group-title">Состав заказа</div>
    <table class="table shop-table-cart">
        <thead>
        <tr>
            <th>Наименование</th>
            <th>Артикул</th>
            <th>Свойства</th>
            <th>Количество</th>
            <th>Цена</th>
            <th>Сумма</th>
        </tr>
        </thead>
        <tbody>
        <?php
        $total = 0;
        foreach ($order['cart_array'] as $item) {
            ?>
            <tr>
                <td>
                    <?php
                    if (!empty($item['url'])) {
                        ?>
                        <a href="<?= $item['url'] ?>" target="_blank"><?= $item['name'] ?></a>
                        <?php
                    } else {
                        echo $item['name'];
                    }
                    ?>
                </td>
                <td><?= html($item['article']) ?></td>
                <td>
                    <?php
                    if ($item['data']) {
                        foreach ($item['data'] as $name => $value) {
                            echo html($name) . ': ' . html($value) . '<br>';
                        }
                    }
                    ?>
                </td>
                <td><?= $item['quantity'] ?></td>
                <td nowrap=""><?= $item['price_format'] ?> ₽</td>
                <td nowrap=""><?= $item['total_format'] ?> ₽</td>
            </tr>
            <?php
        }
        ?>
        <tr>
            <td colspan="5" align="right">Стоимость товаров:</td>
            <td nowrap=""><?= $order['total_format'] ?> ₽</td>
        </tr>
        <tr>
            <td colspan="5" align="right">Стоимость доставки:</td>
            <td nowrap=""><?= $order['delivery_price_format'] ?> ₽</td>
        </tr>
        <?php
        if (!empty($order['discount'])) {
            ?>
            <tr>
                <td colspan="5" align="right">Скидка:</td>
                <td nowrap=""><?= $order['discount'] ?> ₽</td>
            </tr>
            <?php
        }

        if (!empty($order['markup'])) {
            ?>
            <tr>
                <td colspan="5" align="right">Наценка:</td>
                <td nowrap=""><?= $order['markup'] ?> ₽</td>
            </tr>
            <?php
        }
        ?>
        <tr>
            <td colspan="5" align="right"><b>Итого к оплате</b>:</td>
            <td nowrap=""><b><?= $order['price_format'] ?> ₽</b></td>
        </tr>
        </tbody>
    </table>
</div>
<script>
    $(function () {
        $(document).on('submit', '.shop-form-status', function () {
            $.post('change-status.php?id=<?=$order['id']?>', {'status': $('.shop-form-status select').val()}, function (data) {
                if (data === 'ok') {
                    $('.content').append('<div class="complete-fade">Данные сохранены</div>');
                } else {
                    alert(data);
                }
            });

            return false;
        });
    });
</script>