<?php

namespace K2\Admin;

use K2\DB\DB;
use K2\System\Application;
use K2\System\Common;
use K2\System\Exceptions\SystemException;
use K2\System\Request;
use K2\System\Tools;

class SettingView extends Common
{
    protected string $table = 'k2_user_setting_view';
    protected array $serialize = ['value'];
    private ?Application $app;

    public function __construct()
    {
        $this->db = DB::getInstance();
        $this->app = Application::getInstance();
    }

    protected function getFields(): array
    {
        return [
            'user',
            'code',
            'default',
            'preview',
            'value',
        ];
    }

    /**
     * @throws SystemException
     */
    public function getList(array $options = []): array
    {
        return $this->getEntityList($options);
    }

    /**
     * @throws SystemException
     */
    public function get(string $code): array
    {
        $current = Application::getInstance()->getCurrent();

        $list = $this->getList([
            'filter' => [
                'code' => $code,
                'user' => $current['user']['id']
            ]
        ]);

        if ($list) {
            return $list[0];
        }

        return [];
    }

    /**
     * @throws SystemException
     */
    public function save(string $code, array $fields)
    {
        $result = [];
        foreach ($fields['code'] as $key => $value) {
            $result[$key] = [
                'name'     => $fields['name'][$key] ?? '',
                'format'   => $fields['format'][$key] ?? '',
                'active'   => $fields['active'][$key] ?? 0,
                'sortable' => $fields['sortable'][$key] ?? '',
                'sort'     => $fields['sort'][$key] ?? '',
                'method'   => $fields['method'][$key] ?? '',
            ];
        }

        $this->reset($code);

        $this->db->insert('k2_user_setting_view', [
            'user'    => $this->app->getCurrent()['user']['id'],
            'code'    => $code,
            'default' => $fields['default'] ?? 0,
            'preview' => $fields['preview'] ?? 0,
            'value'   => serialize($result),
        ]);
    }

    /**
     * @throws SystemException
     */
    public function reset(string $code)
    {
        $this->db->delete('k2_user_setting_view', [
            'user' => $this->app->getCurrent()['user']['id'],
            'code' => $code
        ]);
    }

    /**
     * @throws SystemException
     */
    public function show(array $tables, array $fields, array $options = [])
    {
        $current = $this->app->getCurrent();
        $request = new Request();
        $tableObj = new Table();

        $params = [
            'hidden_preview' => $options['hidden_preview'] ?? false,
        ];

        foreach ($tables as $item) {
            $fields = $tableObj->field($item, $fields);
        }

        $code = $tables[0];

        if ($setting = $this->get($code)) {
            foreach ($fields as $code => $item) {
                if (!empty($setting['value'][$code])) {
                    $fields[$code]['name'] = $setting['value'][$code]['name'];
                    $fields[$code]['active'] = $setting['value'][$code]['active'];
                }
            }
        }

        foreach ($fields as $key => $item) {
            $fields[$key] = [
                'code'     => $item['code'] ?? '',
                'name'     => $item['name'] ?? '',
                'format'   => $item['format'] ?? '',
                'method'   => $item['method'] ?? '',
                'sort'     => $item['sort'] ?? 0,
                'active'   => $item['active'] ?? 0,
                'multiple' => $item['multiple'] ?? 0,
                'sortable' => $item['sortable'] ?? 0,
                'uf'       => $item['uf'] ?? 0,
            ];
        }

        $back = $request->getPost('back', Request::TYPE_STRING, $_SERVER['HTTP_REFERER']);

        ?>
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="back" value="<?= $back ?>">
        <div class="modal-body">
            <div class="modal-body-scroll">
                <table class="table">
                    <thead>
                    <tr>
                        <th width="1%">
                            <div class="icon table-icon-move icon-arrows" title="Сортировка"></div>
                        </th>
                        <th>
                            <label>
                                <input type="checkbox" title="Вкл/выкл показ полей" onclick="k2.table.checkAll(this)">
                            </label>
                        </th>
                        <th width="99%">Поле</th>
                    </tr>
                    </thead>
                    <tbody class="table-sort">
                    <?
                    foreach ($fields as $code => $item) {
                        ?>
                        <tr>
                            <td class="table-td-move">
                                <div class="icon table-icon-move icon-arrows" title="Сортировка"></div>
                            </td>
                            <td>
                                <label>
                                    <input type="checkbox" name="active[<?= $code ?>]" value="1"<?
                                    if ($item['active']) {
                                        ?> checked<?
                                    }
                                    ?>>
                                </label>
                            </td>
                            <td>
                                <input type="hidden" name="code[<?= $code ?>]" value="<?= $code ?>">
                                <input type="hidden" name="format[<?= $code ?>]" value="<?= $item['format'] ?>">
                                <input type="hidden" name="name[<?= $code ?>]" value="<?= html($item['name']) ?>">
                                <input type="hidden" name="sortable[<?= $code ?>]" value="<?= $item['sortable'] ?>">
                                <input type="hidden" name="sort[<?= $code ?>]" value="<?= $item['sort'] ?>">
                                <input type="hidden" name="method[<?= $code ?>]" value="<?= $item['method'] ?>">
                                <?= html($item['name']) ?>
                            </td>
                        </tr>
                        <?
                    }
                    ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="modal-footer">
            <div class="modal-footer-box">
                <div>
                    <?
                    if (!$params['hidden_preview']) {
                        ?>
                        <div class="modal-footer-setting-item">
                            <label>
                                <input type="checkbox" name="preview" value="1"<?
                                if ($setting['preview'] ?? '') {
                                    ?> checked="checked"<?
                                }
                                ?>>Показать картинки вместо названий
                            </label>
                        </div>
                        <?
                    }

                    if ($current['user']['group'] == 1) {
                        ?>
                        <div class="modal-footer-setting-item">
                            <label>
                                <input type="checkbox" name="default" value="1"<?
                                if ($setting['default'] ?? '') {
                                    ?> checked="checked"<?
                                }
                                ?>>По умолчанию для всех пользователей
                            </label>
                        </div>
                        <?
                    }

                    if ($setting) {
                        $link = Tools::urlQuery([
                            'action' => 'reset',
                            'back' => $back
                        ]);
                        ?>
                        <div class="modal-footer-setting-item">
                            <a href="<?= $link ?>">Сбросить настройки</a>
                        </div>
                        <?
                    }
                    ?>
                </div>
                <div class="modal-footer-btn">
                    <button type="submit" class="btn">Сохранить</button>
                </div>
            </div>
        </div>
        <?
    }
}