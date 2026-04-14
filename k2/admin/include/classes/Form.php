<?php

namespace K2\Admin;

use K2\Field\Field;
use K2\Field\Html;
use K2\System\Cookie;
use K2\System\Exceptions\SystemException;
use K2\System\Exceptions\CookieException;
use K2\System\Request;

class Form
{
    private function fieldValueEach($arr, &$result, $parent = [])
    {
        foreach ($arr as $key => $value) {
            if (is_array($value)) {
                $this->fieldValueEach($value, $result, array_merge([$key], $parent));
            } else {
                $result[implode('|', array_reverse($parent)) . '|' . $key] = $value;
            }
        }
    }

    private function fieldValue($name)
    {
        if (preg_match("#(.+?)\[(.+?)\]?#", $name)) {
            parse_str($name, $parse);
            $this->fieldValueEach($_POST, $arr1);
            $this->fieldValueEach($parse, $arr2);

            return $arr1[key($arr2)] ?? '';
        }

        return $_POST[$name] ?? '';
    }

    private function element(array $item = []): void
    {
        $htmlObj = new Html();

        if (empty($item['element'])) {
            $item['element'] = 'input';
        }

        if (!empty($item['required'])) {
            $item['prop']['required'] = '';
        }

        if (isset($item['disabled'])) {
            if ($item['disabled']) {
                $item['prop']['disabled'] = '';
            }
        }

        $value = $this->fieldValue($item['prop']['name']);

        if ($item['element'] == 'input') {
            if ($item['prop']['type'] == 'checkbox') {

                if (!isset($item['prop']['value'])) {
                    $item['prop']['value'] = 1;
                }

                if ($value) {
                    $item['prop']['checked'] = '';
                }
            } else {
                $item['prop']['value'] = $value;
            }
        }

        if ($item['element'] == 'textarea') {
            $item['prop']['value'] = $value;
        }

        if ($item['element'] == 'select') {
            $option = [];
            if ($item['option']) {
                foreach ($item['option'] as $id => $name) {
                    if (is_array($name)) {
                        $item['prop']['optgroup'] = true;

                        foreach ($name as $ido => $nameo) {
                            $option[$id][$ido] = [
                                'value' => $ido,
                                'title' => $nameo,
                            ];

                            if (!empty($_POST[$item['prop']['name']])) {
                                if (is_array($_POST[$item['prop']['name']]) && in_array($ido, $_POST[$item['prop']['name']])) {
                                    $option[$id][$ido]['selected'] = '';
                                } else {
                                    if ($_POST[$item['prop']['name']] == $id) {
                                        $option[$id][$ido]['selected'] = '';
                                    }
                                }
                            }
                        }
                    } else {
                        $option[$id] = [
                            'value' => $id,
                            'title' => $name,
                        ];

                        if (!empty($_POST[$item['prop']['name']])) {
                            if (is_array($_POST[$item['prop']['name']]) && in_array($id, $_POST[$item['prop']['name']])) {
                                $option[$id]['selected'] = '';
                            } else {
                                if ($_POST[$item['prop']['name']] == $id) {
                                    $option[$id]['selected'] = '';
                                }
                            }
                        }
                    }
                }

                $item['prop']['option'] = $option;
            }
        }

        if ($item['element'] == 'input') {
            if ($item['prop']['type'] == 'hidden') {
                echo $htmlObj->generate($item['element'], $item['prop']);

                return;
            }

            if ($item['prop']['type'] == 'checkbox') {
                ?>
                <div class="form-item">
                    <label>
                        <?= $htmlObj->generate($item['element'], [
                            'type'  => 'hidden',
                            'name'  => $item['prop']['name'],
                            'value' => 0
                        ]) ?>
                        <?= $htmlObj->generate($item['element'], $item['prop']) ?>
                        <?= $item['title'] ?>
                    </label>
                </div>
                <?
                return;
            }
        }

        ?>
        <div class="form-item">
            <?= $item['after_name'] ?? '' ?>
            <div class="form-item-name">
                <?
                echo $item['title'];

                if (!empty($item['required'])) {
                    ?>
                    <span class="form-star">*</span>
                    <?
                }

                if (!empty($item['note'])) {
                    ?>
                    <div class="form-item-note"><?= $item['note'] ?></div>
                    <?
                }
                ?>
            </div>
            <div class="form-item-field">
                <?
                if (!empty($item['transcription'])) {
                    ?>
                    <label class="transcription-label">
                        <?= $htmlObj->generate($item['element'], $item['prop']) ?>
                        <span class="transcription-icon <?= opt($item['transcription']['lock'], 'icon-lock', 'icon-lock-open') ?>"
                              title="Автоматический перевод"></span>
                    </label>
                    <?
                } else {
                    ?>
                    <label>
                        <?= $htmlObj->generate($item['element'], $item['prop']) ?>
                    </label>
                    <?
                }
                ?>
            </div>
        </div>
        <?
    }

    public function show(array $options = [], array $fields = [], array $fields2 = []): void
    {
        $admin = Admin::getInstance();
        $admin->showMessage($options['message'] ?? '');

        $fieldObj = new Field();
        ?>
        <form action="<?= $options['action'] ?>" method="post" enctype="multipart/form-data" class="form" name="form">
            <?
            foreach ($fields as $item) {
                if (!empty($item['group_list'])) {
                    ?>
                    <div class="field-group">
                        <div class="field-group-title"><?= $item['title'] ?></div>
                        <?
                        foreach ($item['group_list'] as $elm) {
                            ?>
                            <div class="field-item<?= (!empty($elm['field-class']) ? ' ' . $elm['field-class'] : '') ?>">
                                <?
                                $this->element($elm); ?>
                            </div>
                            <?
                        }
                        ?>
                    </div>
                    <?

                    continue;
                }

                $this->element($item);
            }

            foreach ($fields2 as $item) {
                echo $fieldObj->show($item, '<div class="form-item"><div class="form-item-name">%name%</div><div class="form-item-field">%field%</div></div>');
            }
            ?>
            <div class="form-required-message">
                <span class="form-star">*</span> — поля, обязательные для заполнения
            </div>
            <div class="form-sub">
                <?
                if (!empty($options['button'])) {
                    echo $options['button'];
                } else {
                    ?>
                    <input type="submit" name="save" value="Сохранить" class="btn form-sub-add">
                    <input type="submit" name="apply" value="Применить" class="btn form-sub-apply">
                    <a href="<?= $options['cancel'] ?>" class="btn btn-white form-sub-cancel ajax-link">Отменить</a>
                    <?
                }
                ?>

            </div>
        </form>
        <?
    }

    /**
     * @throws SystemException|CookieException
     */
    public function showTabs(array $options = [], array $fields = [], array $fields2 = []): void
    {
        $admin = Admin::getInstance();
        $request = new Request();
        $cookie = new Cookie();

        $admin->showMessage($options['message'] ?? '');

        $fieldsObj = new Field();

        $requestTab = $request->getRequest('tab', Request::TYPE_ASBINT);
        $requestBack = $request->getRequest('tab', Request::TYPE_STRING, '', true);
        ?>
        <form action="<?= $options['action'] ?>" method="post" enctype="multipart/form-data" class="form" name="form">
            <input type="hidden" name="tab" id="active-tab-number" value="<?= $requestTab ?>">
            <input type="hidden" name="back" value="<?= $requestBack ?>">
            <div class="form-tab">
                <div class="form-tab-link">
                    <?
                    foreach ($fields as $i => $tab) {
                        ?>
                        <a<?
                        if (!empty($tab['href'])) {
                            ?> href="<?= $tab['href'] ?>"<?
                        }
                        ?><?= opt(($requestTab == $i) || (!$i && !$requestTab), ' class="form-tab-link-active"') ?>><?= $tab['title'] ?></a>
                        <?
                    }
                    ?>
                </div>
                <div class="form-tab-content">
                    <?
                    foreach ($fields as $i => $tab) {
                        ?>
                        <div class="form-tab-item<?= opt(($requestTab == $i) || (!$requestTab && !$i), ' form-tab-item-active') ?>">
                            <?
                            if (!empty($tab['info'])) {
                                ?>
                                <div class="form-info <?= opt(!$cookie->get('k2_form_info'), ' form-info-show') ?>">
                                    <div class="form-info-icon">
                                        <span class="icon-angle-up"></span>
                                    </div>
                                    <div class="form-info-title">Информация об объекте</div>
                                    <div class="form-info-box">
                                        <?= $tab['info'] ?>
                                    </div>
                                </div>
                                <?
                            }

                            if (!empty($tab['fields'])) {
                                foreach ($tab['fields'] as $item) {
                                    if (!empty($item['html'])) {
                                        echo $item['html'];

                                        continue;
                                    }

                                    if (!empty($item['group_list'])) {
                                        ?>
                                        <div class="field-group">
                                            <div class="field-group-title"><?= $item['title'] ?></div>
                                            <?
                                            foreach ($item['group_list'] as $elm) {
                                                ?>
                                                <div class="field-item">
                                                    <?
                                                    $this->element($elm); ?>
                                                </div>
                                                <?
                                            }
                                            ?>
                                        </div>
                                        <?

                                        continue;
                                    }

                                    $this->element($item);
                                }
                            }

                            if (!$i) {
                                foreach ($fields2 as $item) {
                                    echo $fieldsObj->show($item, '<div class="form-item"><div class="form-item-name">%name%</div><div class="form-item-field">%field%</div></div>');
                                }
                            }
                            ?>
                        </div>
                        <?
                    }
                    ?>
                </div>
            </div>

            <div class="form-required-message">
                <span class="form-star">*</span> — поля, обязательные для заполнения
            </div>
            <div class="form-sub">
                <?
                if (!empty($options['button'])) {
                    echo $options['button'];
                } else {
                    ?>
                    <div class="form-sub--flyy">
                        <input type="submit" name="save" value="Сохранить" class="btn form-sub-add">
                        <input type="submit" name="apply" value="Применить" class="btn form-sub-apply">
                        <?
                        if (!empty($options['cancel'])) {
                            ?>
                            <a href="<?= $options['cancel'] ?>" class="btn btn-white form-sub-cancel ajax-link">Отменить</a>
                            <?
                        }
                        ?>
                    </div>
                    <?
                }
                ?>
            </div>
        </form>
        <?
    }
}