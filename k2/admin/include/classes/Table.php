<?php

namespace K2\Admin;

use K2\Component\Component;
use K2\Component\Category;
use K2\Component\Element;
use K2\DB\Result;
use K2\Field\Field;
use K2\FileManager\File;
use K2\Module;
use K2\Section\Section;
use K2\Select\Option;
use K2\Site\Site;
use K2\System\Application;
use K2\System\Exceptions\SystemException;
use K2\System\Request;
use K2\System\Tools;
use K2\User\Group;
use K2\User\User;

class Table
{
    private static array $data = [];

    public static function head($fields, array $sort = []): void
    {
        $admin = Admin::getInstance();

        if (!$sort) {
            if (!empty($admin->data['table_sort'])) {
                $sort = $admin->data['table_sort'];
            } else {
                $sort = ['id' => 'asc'];
            }
        }

        $sortKey = key($sort);
        $sortMethod = strtolower($sort[$sortKey]);

        foreach ($fields as $item) {
            $class = ['table-th-name'];

            if (!empty($item['name']) && $item['name'] == 'Действие') {
                $class[] = 'table-th-action';
            }

            if (!empty($item['code']) && $item['code'] == 'id') {
                $class[] = 'table-th-id';
            }

            if (!empty($item['sortable'])) {
                $class[] = 'table-th-sort';

                if ($item['code'] == $sortKey) {
                    $class[] = 'table-th-sort-' . $sortMethod;
                }
            }

            if (!empty($item['html'])) {
                echo $item['html'];
                continue;
            }

            if (!empty($item['sortable'])) {
                $method = 'asc';
                if ($item['code'] == $sortKey) {
                    if ($sortMethod == 'asc') {
                        $method = 'desc';
                    }
                }

                $link = Tools::urlQuery([
                    'sort'   => $item['code'],
                    'method' => $method
                ], ['page', 'ajax']);
                ?>
                <th class="<?= implode(' ', $class) ?>">
                    <a href="<?= $link ?>">
                        <span><?= html($item['name']) ?></span>
                    </a>
                </th>
                <?
            } else {
                ?>
                <th class="<?= implode(' ', $class) ?>">
                    <span><?= $item['name'] ?></span>
                </th>
                <?
            }
        }
    }

    private function td(string $key, array $par): void
    {
        $content = $par['content'];
        $field = $par['field'][$key];
        $preview = $par['preview'] ?? 0;
        $result = $content[$key . '.result'] ?? [];
        $format = $par['field'][$key]['format'] ?? '';

        if (empty($field['code'])) {
            $field['code'] = $key;
        }

        if ($format == 'checkbox') {
            echo $result[0] ? 'Да' : 'Нет';

            return;
        }

        if (empty($result[0])) {
            if (isset($result[0]) && is_string($result[0])) {
                if (in_array($format, [
                    'user',
                    'shop_payer',
                    'shop_status',
                    'shop_delivery',
                    'shop_payment',
                ])) {
                    echo '-';

                    return;
                }

                echo $result[0];
            }

            return;
        }

        if ($format == 'link_edit') {
            ?>
            <a href="edit.php?id=<?= $content['id'] ?>" class="ajax-link"><?= html($result[0]) ?></a>
            <?

            if (!empty($result[1])) {
                ?> ...<?
            }

            return;
        }

        if ($key == 'name') {
            if (!empty($content['.is_category'])) {
                ?>
                <a href="/k2/admin/section/content/?section=<?= $content['section'] ?>&container=<?= $content['container'] ?>&parent=<?= $content['id'] ?>" class="fm-table-icon ajax-link"><img src="/k2/admin/assets/images/icon/ext/folder.png" alt=""><?= html($result[0]) ?></a>
                <?

                return;
            }

            if (!empty($content['.is_element'])) {
                ?>
                <a href="/k2/admin/section/content/element/edit.php?section=<?= $content['section'] ?>&container=<?= $content['container'] ?>&category=<?= $content['category'] ?>&id=<?= $content['id'] ?>" class="ajax-link"><?= html($result[0]) ?></a>
                <?

                return;
            }

            echo html($result[0]);

            return;
        }

        if ($format == 'file') {
            if ($preview) {
                ?>
                <a href="<?= $result[0]['path'] ?>" class="table-td-photo" title="<?= html($result[0]['name']) ?>" target="_blank"><img src="<?= $result[0]['path'] ?>" class="preview" alt=""></a>
                <?
            } else {
                ?>
                <a href="<?= $result[0]['path'] ?>" target="_blank"><?= html($result[0]['name']) ?></a>
                <?
            }

            if (!empty($result[1])) {
                ?> ...<?
            }

            return;
        }

        if (in_array($format, [
            'user',
            'reference_user'
        ])) {
            if (is_array($result[0])) {
                ?>
                <a href="/k2/admin/user/edit.php?id=<?= $result[0]['id'] ?>" class="ajax-link"><?= html($result[0]['login']) ?></a>
                <?
            }

            if (!empty($result[1])) {
                ?> ...<?
            }

            return;
        }

        if (in_array($format, [
            'user_group',
            'reference_user_group'
        ])) {
            if (is_array($result[0])) {
                ?>
                <a href="/k2/admin/user/group/edit.php?id=<?= $result[0]['id'] ?>" class="ajax-link"><?= html($result[0]['name']) ?></a>
                <?
            }

            if (!empty($result[1])) {
                ?> ...<?
            }

            return;
        }

        if ($format == 'site') {
            if (is_array($result[0])) {
                ?>
                <a href="/k2/admin/setting/site/edit.php?id=<?= $result[0]['id'] ?>" class="ajax-link"><?= html($result[0]['name']) ?></a>
                <?
            }

            if (!empty($result[1])) {
                ?> ...<?
            }

            return;
        }

        if ($format == 'link') {
            ?>
            <a href="<?= $result[0] ?>"<?= opt($field['target'], ' target="' . $field['target'] . '"') ?>><?= html($result[0]) ?></a>
            <?

            if (!empty($result[1])) {
                ?> ...<?
            }

            return;
        }

        if ($format == 'component') {
            if (is_array($result[0])) {
                ?>
                <a href="/k2/admin/dev/component/edit.php?id=<?= $result[0]['id'] ?>" class="ajax-link"><?= html($result[0]['name']) ?></a>
                <?
            }

            if (!empty($result[1])) {
                ?> ...<?
            }

            return;
        }

        if ($format == 'select') {
            if (is_array($result[0])) {
                ?>
                <a href="/k2/admin/setting/select/option/?id=<?= $result[0]['select'] ?>" class="ajax-link"><?= html($result[0]['name']) ?></a>
                <?
            }

            if (!empty($result[1])) {
                ?> ...<?
            }

            return;
        }

        if ($format == 'reference_section') {
            if (is_array($result[0])) {
                ?>
                <a href="/k2/admin/section/?id=<?= $result[0]['id'] ?>" class="ajax-link"><?= html($result[0]['name']) ?></a>
                <?
            }

            if (!empty($result[1])) {
                ?> ...<?
            }

            return;
        }

        if ($format == 'reference_category') {
            if (is_array($result[0])) {
                ?>
                <a href="/k2/admin/section/content/?section=<?= $result[0]['section'] ?>&container=<?= $result[0]['container'] ?>&parent=<?= $result[0]['id'] ?>" class="ajax-link"><?= html($result[0]['name']) ?></a>
                <?
            }

            if (!empty($result[1])) {
                ?> ...<?
            }

            return;
        }

        if ($format == 'reference_element') {
            if (is_array($result[0])) {
                ?>
                <a href="/k2/admin/section/content/element/edit.php?section=<?= $result[0]['section'] ?>&container=<?= $result[0]['container'] ?>&category=<?= $result[0]['category'] ?>&id=<?= $result[0]['id'] ?>" class="ajax-link"><?= html($result[0]['name']) ?></a>
                <?
            }

            if (!empty($result[1])) {
                ?> ...<?
            }

            return;
        }

        if (in_array($format, [
            'shop_payer',
            'shop_status',
            'shop_delivery',
            'shop_payment'
        ])) {
            echo $result[0]['name'];

            return;
        }

        if ($format == 'price') {
            echo number_format($result[0], 2, '.', ' ');

            return;
        }

        if ($format == 'html') {
            echo $result[0];

            return;
        }

        $v = strip_tags($result[0]);

        if (mb_strlen($v) > 100) {
            $v = mb_substr($v, 0, 100) . ' ...';
        }

        echo $v;
    }

    private function body(array $par): void
    {
        foreach ($par['field'] as $key => $field) {
            if (!$field['active']) {
                continue;
            }

            if (!empty($field['format']) && $field['format'] == 'checkbox') {
                $field['align'] = 'center';
            }

            ?>
            <td<?
            if (!empty($field['align'])) {
                ?> align="center"<?
            }
            ?>>
                <? $this->td($key, $par); ?>
            </td>
            <?
        }
    }

    public function page(int $total, int $page = 1, int $size = 10): string
    {
        if (!$total) {
            $total = 1;
        }

        $total = ceil($total / $size);

        if ($page > $total) {
            $page = 1;
        }

        $start = 0;
        $weight = 5;

        $end = $weight;
        $nMean = floor($weight / 2);

        if ($page > $weight - $nMean) {
            $end = $page + $nMean;
            $start = $end - $weight;
        }

        if ($end + 1 > $total) {
            $end = $total;
            $start = $end - $weight;
        }

        if ($start < 0) {
            $start = 0;
        }

        if ($end < 2) {
            return '';
        }

        $clear = $url = Tools::urlQuery([], ['page', 'ajax']);
        $url .= str_ends_with($url, '/') ? '?' : '&';

        $result = '<div class="nav-page">';

        if ($page > 1) {
            $result .= '<a href="' . $clear . '" class="nav-page-prev icon-angle-double-left"></a>';
            $result .= '<a href="' . $url . 'page=' . ($page - 1) . '" class="nav-page-prev icon-angle-left"></a>';
        } else {
            $result .= '<span class="nav-page-first icon-angle-double-left"></span>';
            $result .= '<span class="nav-page-prev icon-angle-left"></span>';
        }

        /*
        if ($page - $weight + $nMean > 0) {
            $result .= ' <a href="' . $url . 'page=1">1</a> ... ';
        }
        */

        for ($i = $start; $i < $end; $i++) {
            $result .= '<a href="' . $url . 'page=' . ($i + 1) . '"';
            if ($page - 1 == $i) {
                $result .= ' class="nav-page-link-active"';
            }
            $result .= '>' . ($i + 1) . '</a>';
        }

        /*
        if ($total - $end > 0) {
            $result .= ' ... <a href="' . $url . 'page=' . $total . '">' . $total . '</a>';
        }
        */

        if ($page < $total) {
            $result .= '<a href="' . $url . 'page=' . ($page + 1) . '" class="nav-page-last icon-angle-right"></a>';
            $result .= '<a href="' . $url . 'page=' . $total . '" class="nav-page-next icon-angle-double-right"></a>';
        } else {
            $result .= '<span class="nav-page-last icon-angle-right"></span>';
            $result .= '<span class="nav-page-next icon-angle-double-right"></span>';
        }

        $result .= '</div>';

        return $result;
    }

    /**
     * @throws SystemException
     */
    public function field(string $table, array $field): array
    {
        $fieldObj = new Field();

        $list = $fieldObj->getList([
            'filter' => [
                'table' => $table
            ]
        ]);

        foreach ($list as $item) {
            $format = $item['type'];
            if (!empty($item['setting']['type'])) {
                $format .= '_' . $item['setting']['type'];
            }

            if (isset($field[$item['code']])) {
                if ($field[$item['code']]['format'] !== $format) {
                    $field[$item['code']]['format'] = 'simple_text';

                    continue;
                }
            }

            $active = (int)($item['code'] == 'name');

            $field[$item['code']] = [
                'code'     => $item['code'],
                'name'     => $item['name'],
                'format'   => $format,
                'active'   => $active,
                'multiple' => $item['multiple'],
                'sortable' => $item['sortable'] ?? 1,
                'uf'       => true,
            ];

            if (!empty($item['setting']['table'])) {
                $field[$item['code']]['table'] = $item['setting']['table'];
            }
        }

        return $field;
    }

    /**
     * @throws SystemException
     */
    public function format(array $object, array $field, string $sortField = 'id'): array
    {
        $sectionObj = new Section();
        $componentObj = new Component();
        $categoryObj = new Category();
        $elementObj = new Element();
        $fileManagerObj = new File();
        $selectOptionObj = new Option();
        $siteObj = new Site();
        $userObj = new User();
        $groupObj = new Group();

        $payerObj = new Module\Shop\Payer();
        $paymentObj = new Module\Shop\Payment();
        $statusObj = new Module\Shop\Status();
        $deliveryObj = new Module\Shop\Delivery();

        $resultList = [];

        foreach ($object as $item) {
            if ($item['list']) {
                foreach ($item['list'] as $list) {
                    foreach ($list as $key => $value) {
                        $cur = $field[$key] ?? [];
                        $sort = $value;
                        $result = [$value];
                        $values = [$value];
                        $format = $field[$key]['format'] ?? '';
                        $multiple = $cur['multiple'] ?? 0;

                        if ($multiple || !in_array($format, [
                                'input',
                                'textarea',
                                'date',
                                'date_time'
                            ])) {

                            if (is_array($value)) {
                                $values = $value;
                            } else {
                                $values = Tools::toArray($value);
                            }
                        }

                        foreach ($values as $i => $v) {
                            $obj = '';

                            if (!$value) {
                                continue;
                            }

                            if (in_array($format, [
                                'date',
                                'input_date'
                            ])) {
                                if ($v = Tools::dateFormat($v, 'd.m.y')) {
                                    $obj = $v;
                                } else {
                                    $obj = '-';
                                }
                            }

                            if (in_array($format, [
                                'date_time',
                                'input_date_time'
                            ])) {
                                if ($v = Tools::dateFormat($v)) {
                                    $obj = $v;
                                } else {
                                    $obj = '-';
                                }
                            }

                            if ($format == 'site') {
                                if (!isset(self::$data['site'])) {
                                    self::$data['site'] = Tools::arrayKey($siteObj->getList([
                                        'select' => [
                                            'id',
                                            'name'
                                        ]
                                    ]));
                                }

                                if (!empty(self::$data['site'][$v])) {
                                    $obj = self::$data['site'][$v];

                                    if (!$i) {
                                        $sort = $obj['name'];
                                    }
                                }
                            }

                            if (in_array($format, [
                                'user',
                                'reference_user'
                            ])) {
                                if (!isset(self::$data['user'])) {
                                    self::$data['user'] = Tools::arrayKey($userObj->getList([
                                        'select' => [
                                            'id',
                                            'login'
                                        ]
                                    ]));
                                }

                                if (!empty(self::$data['user'][$v])) {
                                    $obj = self::$data['user'][$v];

                                    if (!$i) {
                                        $sort = $obj['login'];
                                    }
                                }
                            }

                            if (in_array($format, [
                                'user_group',
                                'reference_user_group'
                            ])) {

                                if (!isset(self::$data['user_group'])) {
                                    self::$data['user_group'] = Tools::arrayKey($groupObj->getList([
                                        'select' => [
                                            'id',
                                            'name'
                                        ]
                                    ]));
                                }
                                if (!empty(self::$data['user_group'][$v])) {
                                    $obj = self::$data['user_group'][$v];

                                    if (!$i) {
                                        $sort = $obj['name'];
                                    }
                                }
                            }

                            if ($format == 'file') {
                                if (!isset(self::$data['file'])) {
                                    self::$data['file'] = Tools::arrayKey($fileManagerObj->getList([
                                        'select' => [
                                            'id',
                                            'name',
                                            'path',
                                            'width',
                                            'height'
                                        ]
                                    ]));
                                }

                                if (!empty(self::$data['file'][$v])) {
                                    $obj = self::$data['file'][$v];

                                    if (!$i) {
                                        $sort = $obj['name'];
                                    }
                                }
                            }

                            if ($format == 'component') {
                                if (!isset(self::$data['component'])) {
                                    self::$data['component'] = Tools::arrayKey($componentObj->getList([
                                        'select' => [
                                            'id',
                                            'name'
                                        ]
                                    ]));
                                }

                                if (!empty(self::$data['component'][$v])) {
                                    $obj = self::$data['component'][$v];

                                    if (!$i) {
                                        $sort = $obj['name'];
                                    }
                                }
                            }

                            if ($format == 'reference_section') {
                                if (!isset(self::$data['section'])) {
                                    self::$data['section'] = Tools::arrayKey($sectionObj->getList([
                                        'select' => [
                                            'id',
                                            'name'
                                        ]
                                    ]));
                                }

                                if (!empty(self::$data['section'][$v])) {
                                    $obj = self::$data['section'][$v];

                                    if (!$i) {
                                        $sort = $obj['name'];
                                    }
                                }
                            }

                            if ($format == 'reference_category') {
                                if (!isset(self::$data['category'][$cur['table']])) {
                                    self::$data['category'][$cur['table']] = Tools::arrayKey($categoryObj->getList($cur['table'], [
                                        'select' => [
                                            'id',
                                            'name',
                                            'section',
                                            'container'
                                        ]
                                    ]));
                                }

                                if (!empty(self::$data['category'][$cur['table']][$v])) {
                                    $obj = self::$data['category'][$cur['table']][$v];

                                    if (!$i) {
                                        $sort = $obj['name'];
                                    }
                                }
                            }

                            if ($format == 'reference_element') {
                                if (!isset(self::$data['element'][$cur['table']])) {
                                    self::$data['element'][$cur['table']] = Tools::arrayKey($elementObj->getList($cur['table'], [
                                        'select' => [
                                            'id',
                                            'name',
                                            'section',
                                            'container',
                                            'category'
                                        ]
                                    ]));
                                }

                                if (!empty(self::$data['element'][$cur['table']][$v])) {
                                    $obj = self::$data['element'][$cur['table']][$v];

                                    if (!$i) {
                                        $sort = $obj['name'];
                                    }
                                }
                            }

                            if ($format == 'select') {
                                if (!isset(self::$data['select'])) {
                                    self::$data['select'] = Tools::arrayKey($selectOptionObj->getList([
                                        'select' => [
                                            'id',
                                            'name',
                                            'select'
                                        ]
                                    ]));
                                }

                                if (!empty(self::$data['select'][$v])) {
                                    $obj = self::$data['select'][$v];

                                    if (!$i) {
                                        $sort = $obj['name'];
                                    }
                                }
                            }

                            if ($format == 'shop_payer') {
                                if (!isset(self::$data['shop_payer'])) {
                                    self::$data['shop_payer'] = Tools::arrayKey($payerObj->getList([
                                        'select' => [
                                            'id',
                                            'name'
                                        ]
                                    ]));
                                }

                                if (!empty(self::$data['shop_payer'][$v])) {
                                    $obj = self::$data['shop_payer'][$v];

                                    if (!$i) {
                                        $sort = $obj['name'];
                                    }
                                }
                            }

                            if ($format == 'shop_status') {
                                if (!isset(self::$data['shop_status'])) {
                                    self::$data['shop_status'] = Tools::arrayKey($statusObj->getList([
                                        'select' => [
                                            'id',
                                            'name'
                                        ]
                                    ]));
                                }

                                if (!empty(self::$data['shop_status'][$v])) {
                                    $obj = self::$data['shop_status'][$v];

                                    if (!$i) {
                                        $sort = $obj['name'];
                                    }
                                }
                            }

                            if ($format == 'shop_delivery') {
                                if (!isset(self::$data['shop_delivery'])) {
                                    self::$data['shop_delivery'] = Tools::arrayKey($deliveryObj->getList([
                                        'select' => [
                                            'id',
                                            'name'
                                        ]
                                    ]));
                                }

                                if (!empty(self::$data['shop_delivery'][$v])) {
                                    $obj = self::$data['shop_delivery'][$v];

                                    if (!$i) {
                                        $sort = $obj['name'];
                                    }
                                }
                            }

                            if ($format == 'shop_payment') {
                                if (!isset(self::$data['shop_payment'])) {
                                    self::$data['shop_payment'] = Tools::arrayKey($paymentObj->getList([
                                        'select' => [
                                            'id',
                                            'name'
                                        ]
                                    ]));
                                }

                                if (!empty(self::$data['shop_payment'][$v])) {
                                    $obj = self::$data['shop_payment'][$v];

                                    if (!$i) {
                                        $sort = $obj['name'];
                                    }
                                }
                            }

                            if ($obj) {
                                $result[$i] = $obj;
                            }
                        }

                        if (!in_array($key, [
                            '.is_category',
                            '.sort'
                        ])) {
                            $list[$key . '.result'] = $result;
                        }

                        if ($key == $sortField) {
                            $list['.sort'] = $sort;
                        }
                    }

                    if (!empty($item['type'])) {
                        if ($item['type'] == 'category') {
                            $list['.is_category'] = 1;
                            $list['.is_element'] = 0;
                        }

                        if ($item['type'] == 'element') {
                            $list['.is_category'] = 0;
                            $list['.is_element'] = 1;
                        }
                    }

                    $resultList[] = $list;
                }
            }
        }

        return [
            'list'  => $resultList,
            'field' => $field
        ];
    }

    /**
     * @throws SystemException
     */
    public function show(array $object, array $fields, array $options = []): void
    {
        $current = Application::getInstance()->getCurrent();
        $settingViewObj = new SettingView();
        $resultObj = new Result();
        $requestObj = new Request();

        $params = [
            'show_table_setting'     => $options['show_table_setting'] ?? '',
            'show_operation'         => $options['show_operation'] ?? [],
            'sort'                   => $options['sort'] ?? '',
            'hide_action'            => $options['hide_action'] ?? '',
            'table_sort'             => $options['table_sort'] ?? '',
            'button'                 => $options['button'] ?? '',
            'hide_operation'         => $options['hide_operation'] ?? [],
            'hide_element_operation' => $options['hide_element_operation'] ?? [],
            'show_copy_element'      => $options['show_copy_element'] ?? false,
        ];

        foreach ($object as $item) {
            if ($item['table']) {
                $fields = $this->field($item['table'], $fields);
            }
        }

        $code = $object[0]['table'];

        if ($setting = $settingViewObj->get($code)) {
            $new = [];
            foreach ($setting['value'] as $key => $item) {
                if (!empty($fields[$key])) {
                    $new[$key] = $fields[$key];
                    $new[$key]['active'] = $item['active'];
                }
            }
            $fields = $new;
        }

        $sort = ['id' => 'asc'];

        if (!empty($params['sort'])) {
            $sort = $params['sort'];
        }

        foreach ($fields as $key => $item) {
            if (!empty($item['active']) && !empty($item['sort'])) {
                $method = 'asc';

                if (!empty($item['method']) && $item['method'] == 'desc') {
                    $method = 'desc';
                }

                $sort = [$key => $method];
            }
        }

        $limit = 20;

        $pageSize = $requestObj->get('page_size', Request::TYPE_ASBINT);
        $getSort = $requestObj->get('sort', Request::TYPE_STRING);
        $getMethod = $requestObj->get('method', Request::TYPE_STRING);

        if ($pageSize && $pageSize > 9 && $pageSize < 501) {
            $limit = $_SESSION['k2_table_size'][$_SERVER['PHP_SELF']] = $_GET['page_size'];
        } else if (!empty($_SESSION['k2_table_size'][$_SERVER['PHP_SELF']])) {
            $limit = $_SESSION['k2_table_size'][$_SERVER['PHP_SELF']];
        }

        if ($getSort && !empty($fields[$getSort]) && in_array($getMethod, [
                'asc',
                'desc'
            ])) {
            $sort = $_SESSION['k2_table_sort'][$_SERVER['PHP_SELF']] = [$getSort => $getMethod];
        } else if (!empty($_SESSION['k2_table_sort'][$_SERVER['PHP_SELF']])) {
            $sort = $_SESSION['k2_table_sort'][$_SERVER['PHP_SELF']];
        }

        $sortField = key($sort);
        $sortMethod = $sort[key($sort)];

        $result = $this->format($object, $fields, $sortField);

        $fields = $result['field'];

        $list = $result['list'];

        $resultObj->add($list);

        $list = $resultObj->get('.sort', $sortMethod, $limit);

        $nav = $this->page($resultObj->total, $resultObj->page, $limit);

        $get = $requestObj->getAll();

        unset($get['page_size']);
        unset($get['ajax']);

        if ($urlPar = http_build_query($get)) {
            $urlPar .= '&';
        }

        $head = [];

        if ($params['table_sort']) {
            $head[] = ['html' => '<th width="1%"><div class="icon table-icon-move icon-arrows" title="Сортировка"></div></th>'];
        }

        if ($params['show_operation']) {
            $head[] = ['html' => '<th width="1%"><label><input type="checkbox" title="Отметить поля" onclick="k2.table.checkAll(this)"></label></th>'];
        }

        foreach ($fields as $key => $item) {
            if (empty($item['active'])) {
                continue;
            }

            $head[] = [
                'code'     => $key,
                'name'     => $item['name'],
                'sortable' => $item['sortable'] ?? false,
                'sort'     => $item['sort'] ?? 0
            ];
        }

        $baseUrl = Application::getRequestBase();

        if ($params['show_table_setting']) {
            $settingTh = '<th class="table-th-action">
			<div class="table-th-setting">
				<span>Действие</span>
				<span class="icon-cog table-setting" title="Настройки таблицы" onclick="return k2.modal.window(\'' . $baseUrl . 'setting.php?' . $urlPar . '\', {\'type\': \'full\', \'title\': \'Настройки\', \'resize\': true, \'width\': 600, \'height\': 500}, function(){k2.setting.init()})"></span>
			</div>
			</th>';
        } else {
            $settingTh = '<th class="table-th-action">
			<div class="table-th-setting">
				<span>Действие</span>
			</div>
			</th>';
        }

        if (!$params['hide_action']) {
            $head[] = ['html' => $settingTh];
        }

        ?>
        <div class="table-top">
            <div class="table-top-right">
                <?= $params['button'] ?>
            </div>
        </div>
        <div class="table-scroll">
            <form method="post" id="form">
                <input type="hidden" name="session" value="<?= session_id() ?>">
                <?
                foreach ($_GET as $key => $value) {
                    if (in_array($key, [
                        'form',
                        'section',
                        'container',
                        'category'
                    ])) {
                        ?>
                        <input type="hidden" name="<?= $key ?>" value="<?= html($value) ?>">
                        <?
                    }
                }

                if (!empty($params['table_sort'])) {
                    ?>
                    <input type="hidden" name="sort_table" value="<?= $options['table_sort']['table'] ?? '' ?>">
                    <input type="hidden" name="sort_action" value="<?= $options['table_sort']['action'] ?? '' ?>">
                    <?
                }

                ?>
                <table class="table">
                    <thead>
                    <tr>
                        <? self::head($head, $sort) ?>
                    </tr>
                    </thead>
                    <tbody<?= opt($options['show_table_sort'] ?? '', ' class="table-sort"') ?>>
                    <?
                    foreach ($list as $item) {
                        $key = 'id';

                        $url = [
                            'default' => 'edit.php?' . $urlPar . 'id=' . $item['id'],
                            'edit'    => 'edit.php?' . $urlPar . 'id=' . $item['id'],
                            'delete'  => 'delete.php?' . $urlPar . 'id=' . $item['id'] . '&session=' . $current['user']['session'],
                            'view'    => ''
                        ];

                        if ($params['show_copy_element']) {
                            $url['copy'] = 'add.php?' . $urlPar . 'copy=' . $item['id'];
                        }

                        if (!empty($item['.is_category'])) {
                            $url['default'] = '/k2/admin/section/content/?section=' . $item['section'] . '&container=' . $item['container'] . '&parent=' . $item['id'];
                            $url['edit'] = '/k2/admin/section/content/category/edit.php?section=' . $item['section'] . '&container=' . $item['container'] . '&parent=' . $item['parent'] . '&id=' . $item['id'];
                            $url['delete'] = '/k2/admin/section/content/category/delete.php?section=' . $item['section'] . '&container=' . $item['container'] . '&parent=' . $item['parent'] . '&id=' . $item['id'] . '&session=' . $current['user']['session'];
                            $url['copy'] = '/k2/admin/section/content/category/add.php?section=' . $item['section'] . '&container=' . $item['container'] . '&category=' . $item['parent'] . '&copy=' . $item['id'];
                            $url['move'] = '/k2/admin/section/content/category/move.php?section=' . $item['section'] . '&container=' . $item['container'] . '&category=' . $item['parent'] . '&move=' . $item['id'];
                            $key = 'cat';
                        }

                        if (!empty($item['.is_element'])) {
                            $url['default'] = $url['edit'] = '/k2/admin/section/content/element/edit.php?section=' . $item['section'] . '&container=' . $item['container'] . '&category=' . $item['category'] . '&id=' . $item['id'];
                            $url['move'] = '/k2/admin/section/content/element/move.php?section=' . $item['section'] . '&container=' . $item['container'] . '&category=' . $item['category'] . '&move=' . $item['id'];
                            $url['copy'] = '/k2/admin/section/content/element/add.php?section=' . $item['section'] . '&container=' . $item['container'] . '&category=' . $item['category'] . '&copy=' . $item['id'];
                            $url['delete'] = '/k2/admin/section/content/element/delete.php?section=' . $item['section'] . '&container=' . $item['container'] . '&category=' . $item['category'] . '&id=' . $item['id'] . '&session=' . $current['user']['session'];
                            $key = 'elm';
                        }

                        if ($code == 'module_shop_order') {
                            $url['default'] = $url['view'] = 'view.php?' . $urlPar . 'id=' . $item['id'];
                        }

                        if ($params['hide_operation']) {
                            foreach ($params['hide_operation'] as $op) {
                                unset($url[$op]);
                            }
                        }

                        if (!empty($params['hide_element_operation'][$item['id']])) {
                            foreach ($params['hide_element_operation'][$item['id']] as $op) {
                                unset($url[$op]);
                            }
                        }

                        ?>
                        <tr data-url="<?= $url['default'] ?? '' ?>">
                            <?
                            if (!empty($options['table_sort'])) {
                                ?>
                                <td class="table-td-move">
                                    <input type="hidden" name="sort_field[<?= $item['id'] ?>]" value="1">
                                    <div class="icon table-icon-move icon-arrows" title="Сортировка"></div>
                                </td>
                                <?
                            }

                            if ($params['show_operation']) {
                                ?>
                                <td>
                                    <label>
                                        <input type="checkbox" name="<?= $key ?>[]" value="<?= $item['id'] ?>">
                                    </label>
                                </td>
                                <?
                            }

                            $this->body([
                                'content' => $item,
                                'field'   => $fields,
                                'preview' => $setting['preview'] ?? '',
                            ]);

                            if (!$params['hide_action']) {
                                ?>
                                <td>
                                    <div class="table-icon-wrap">
                                        <?
                                        if (!empty($url['move']) || !empty($url['copy'])) {
                                            ?>
                                            <div class="table-icon-more">
                                                <a title="Дополнительные действия"
                                                   class="table-icon table-icon-more-link icon-bars hover-blue"></a>
                                                <div class="table-icon-more-pop">
                                                    <?
                                                    if (!empty($url['copy'])) {
                                                        ?>
                                                        <a href="<?= $url['copy'] ?>">Скопировать</a>
                                                        <?
                                                    }

                                                    if (!empty($url['move'])) {
                                                        ?>
                                                        <a onclick="return k2.modal.window('<?= $url['move'] ?>', {'title': 'Перенести', 'type': 'full', 'width': '500', 'height': '60%', 'resize': true})">Перенести</a>
                                                        <?
                                                    }
                                                    ?>
                                                </div>
                                            </div>
                                            <?
                                        }
                                        if (!empty($url['delete'])) {
                                            ?>
                                            <a href="<?= $url['delete'] ?>" class="table-icon table-icon-delete icon-trash-alt hover-red" title="Удалить" onclick="return k2.modal.prompt(this)"></a>
                                            <?
                                        } else if ($params['hide_element_operation']) {
                                            ?>
                                            <span class="table-icon icon-empty"></span>
                                            <?
                                        }

                                        if (!empty($url['edit'])) {
                                            ?>
                                            <a href="<?= $url['edit'] ?>" class="table-icon table-icon-edit icon-pencil hover-green ajax-link" title="Редактировать"></a>
                                            <?
                                        } else if ($params['hide_element_operation']) {
                                            ?>
                                            <span class="table-icon icon-empty"></span>
                                            <?
                                        }

                                        if (!empty($url['view'])) {
                                            ?>
                                            <a href="<?= $url['view'] ?>" class="table-icon table-icon-edit icon-eye hover-blue" title="Просмотреть"></a>
                                            <?
                                        } else if (!empty($params['hide_element_operation'])) {
                                            ?>
                                            <span class="table-icon icon-empty"></span>
                                            <?
                                        }
                                        ?>
                                    </div>
                                </td>
                                <?
                            }
                            ?>
                        </tr>
                        <?
                    }

                    if (!$list) {
                        ?>
                        <tr>
                            <td colspan="<?= count($fields) + 2 ?>" class="table-empty">Нет данных</td>
                        </tr>
                        <?
                    }

                    ?>
                    </tbody>
                </table>
            </form>
        </div>
        <?
        if (!empty($options['show_action_panel'])) {
            ?>
            <div class="table-action-panel">
                <div class="col-left">
                    <?
                    if (!empty($options['show_operation'])) {
                        ?>
                        <label>
                            С отмеченными
                            <select id="table-action-panel-select" disabled>
                                <option value="">Выбрать действие</option>
                                <?
                                $action = [
                                    'deactive' => 'Деактивировать',
                                    'active'   => 'Активировать',
                                    'delete'   => 'Удалить'
                                ];

                                foreach ($action as $key => $name) {
                                    if ($options['show_operation'] && in_array($key, $options['show_operation'])) {
                                        ?>
                                        <option value="<?= $key ?>"><?= $name ?></option>
                                        <?
                                    }
                                }

                                ?>
                            </select>
                        </label>
                        <?
                    }
                    ?>
                </div>
                <div class="col-center">
                    <?= $nav ?>
                </div>
                <div class="col-right">
                    <label>
                        На странице
                        <select id="table-size-page" data-url="<?= $options['url'] ?>">
                            <?
                            foreach ([
                                         10,
                                         20,
                                         50,
                                         100,
                                         500
                                     ] as $item) {
                                ?>
                                <option<?
                                if ($limit == $item) {
                                    ?> selected<?
                                }
                                ?>><?= $item ?></option>
                                <?
                            }
                            ?>
                        </select>
                    </label>
                </div>
            </div>
            <?
        }
    }
}