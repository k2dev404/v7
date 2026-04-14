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
<!doctype html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Заказ №<?= $order['id'] ?> от <?= $order['date_created_format'] ?></title>
</head>
<body>
<style>
    body {
        background-color: #fff;
    }

    .main {
        margin: auto;
        max-width: 1000px;
        padding: 20px;
    }

    .field-group {
        border: 1px solid #000;
        margin-bottom: 10px;
        padding: 15px;
    }

    .field-group-title {
        font-size: 110%;
        font-weight: bold;
        padding-bottom: 10px;
    }

    .shop-table-group {
        border: 0;
    }

    .shop-table-group {
        border-collapse: collapse;
    }

    .shop-table-group td {
        padding: 5px;
    }

    .shop-table-group tr td:first-child {
        text-align: right;
    }

    .shop-table-cart {
        width: 100%;
        border-collapse: collapse;
    }

    .shop-table-cart th, .shop-table-cart td {
        padding: 5px;
        border: 1px solid #000;
    }
</style>
<div class="main">
    <div class="field-group">
        <div class="field-group-title">Информация о заказе №<?= $order['id'] ?>
            от <?= $order['date_created_format'] ?></div>
        <table class="shop-table-group">
            <tr>
                <td>Статус:</td>
                <td><?= (!empty($order['status_array']['name']) ? html($order['status_array']['name']) : '-') ?></td>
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
                        echo html($order['user_created_array']['login']);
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
                        <td><?= html($order['user_updated_array']['login']) ?></td>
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
    <div class="field-group">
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
        <div class="field-group">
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
    <div class="field-group">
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
                        <?= $item['name'] ?>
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
                        &nbsp;
                    </td>
                    <td align="center"><?= $item['quantity'] ?></td>
                    <td nowrap="" align="right"><?= $item['price_format'] ?> ₽</td>
                    <td nowrap="" align="right"><?= $item['total_format'] ?> ₽</td>
                </tr>
                <?php
            }
            ?>
            <tr>
                <td colspan="5" align="right">Стоимость товаров:</td>
                <td nowrap="" align="right"><?= $order['total_format'] ?> ₽</td>
            </tr>
            <tr>
                <td colspan="5" align="right">Стоимость доставки:</td>
                <td nowrap="" align="right"><?= $order['delivery_price_format'] ?> ₽</td>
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
                    <td nowrap="" align="right"><?= $order['markup'] ?> ₽</td>
                </tr>
                <?php
            }
            ?>
            <tr>
                <td colspan="5" align="right"><b>Итого к оплате</b>:</td>
                <td nowrap="" align="right"><b><?= $order['price_format'] ?> ₽</b></td>
            </tr>
            </tbody>
        </table>
    </div>
</div>
<script>
    window.print();
</script>
</body>
</html>