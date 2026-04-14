<?php

namespace K2\Field;

use K2\Component\Category;
use K2\Component\Element;
use K2\DB\DB;
use K2\FileManager\File;
use K2\Section\Section;
use K2\Select\Option;
use K2\Select\Select;
use K2\System\Application;
use K2\System\Common;
use K2\System\Event;
use K2\System\Exceptions\SystemException;
use K2\System\Registry;
use K2\System\Request;
use K2\System\Tools;
use K2\User\Group;
use K2\User\User;

class Field extends Common
{
    protected string $table = 'k2_field';
    protected array $serialize = ['setting'];

    protected function getFields(): array
    {
        return [
            'table',
            'object',
            'name',
            'code',
            'sort',
            'type',
            'required',
            'multiple',
            'setting',
            'system',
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
    public function getById(int $id)
    {
        $result = Registry::get('field-' . $id);

        if (!$result) {
            $result = $this->db->getOne($this->getTable(), [
                'filter' => [
                    'id' => $id,
                ],
                'unserialize' => [
                    'setting'
                ]
            ]);

            if (!$result) {
                $this->setError('Поле не найдено');

                return false;
            }

            Registry::set('field-' . $id, $result);
        }

        return $result;
    }

    /**
     * @throws SystemException
     */
    public function check(array &$fields): bool
    {
        $this->trim($fields);

        if (empty($fields['table'])) {
            $this->setError('Неверно указана таблица');

            return false;
        }

        if (!$this->checkFields($fields, [
            'name' => 'Название',
            'code' => 'Символический код',
            'type' => 'Тип поля'
        ])) {
            return false;
        }

        if (!Tools::checkSymbolCode($fields['code'])) {
            $this->setError('В символическом коде допускаются латинские буквы в нижнем регистре, цифры, тире и подчеркивание');

            return false;
        }

        if (!isset($fields['sort'])) {
            $sort = 10;
            $list = $this->getList([
                'filter' => [
                    'table' => $fields['table'],
                ],
                'sort' => ['desc'],
                'limit' => 1
            ]);

            if ($list) {
                $sort += $list[0]['sort'];
            }

            $fields['sort'] = $sort;
        }

        $types = $this->getTypes();

        if (!isset($types[$fields['type']])) {
            $this->setError('Неверно указан тип поля');

            return false;
        }

        $format = 'VARCHAR(255)';

        $type = $fields['type'] ?? '';
        $settingType = $fields['setting']['type'] ?? '';

        if (!empty($types[$type]['format'])) {
            $format = $types[$type]['format'];
        }

        if (!empty($settingType) && !empty($types[$type]['setting']['type'][$settingType]['format'])) {
            $format = $types[$type]['setting']['type'][$settingType]['format'];
        }

        $fields['format'] = $format;

        return true;
    }

    /**
     * @throws SystemException
     */
    public function add(array $fields): bool|int
    {
        if (!$this->check($fields)) {
            return false;
        }

        if ($this->getList([
            'filter' => [
                'table' => $fields['table'],
                'code' => $fields['code'],
            ],
            'sort' => ['desc'],
            'limit' => 1
        ])) {
            $this->setError('Поле с таким символьным кодом уже существует');

            return false;
        }

        if ($error = Event::trigger(Event::BEFORE_ADD_FIELD, $fields)) {
            $this->setError($error);

            return false;
        }

        $this->db->getQueryResult("ALTER TABLE `" . DB::escape($fields['table']) . "` ADD `" . DB::escape($fields['code']) . "` " . $fields['format'] . " NOT NULL");

        $params = $this->preparationFields($fields);

        $id = $this->db->insert($this->getTable(), $params);
        if (!$id) {
            $this->setError('Не удается создать запись поля');

            return false;
        }

        $fields['id'] = $id;

        Event::trigger(Event::AFTER_ADD_FIELD, $fields);

        return $id;
    }

    /**
     * @throws SystemException
     */
    public function update(int $id, array $fields): bool
    {
        if (!$entity = $this->getById($id)) {
            return false;
        }

        if ($error = Event::trigger(Event::BEFORE_UPDATE_FIELD, $fields)) {
            $this->setError($error);

            return false;
        }

        if (isset($fields['code'])) {
            unset($fields['code']);
        }

        if ($params = $this->preparationFields($fields, $entity)) {
            if (!$this->db->update($this->getTable(), $params, ['id' => $id])) {
                $this->setError('Не удалось обновить запись поля');

                return false;
            }
        }

        Event::trigger(Event::AFTER_UPDATE_FIELD, $fields);

        return true;
    }

    /**
     * @throws SystemException
     */
    public function delete(int $id): bool
    {
        if (!$entity = $this->getById($id)) {
            return false;
        }

        if ($error = Event::trigger(Event::BEFORE_DELETE_FIELD, $entity)) {
            $this->setError($error);

            return false;
        }

        $this->deleteRelativeFiles([
            'table' => $entity['table'],
            'code' => $entity['code']
        ]);

        $this->db->getQueryResult("ALTER TABLE `" . $entity['table'] . "` DROP `" . $entity['code'] . "`");

        $this->db->delete($this->getTable(), ['id' => $id]);

        Event::trigger(Event::AFTER_DELETE_FIELD, $entity);

        return true;
    }

    /**
     * @throws SystemException
     */
    public function deleteRelativeFiles(array $fields): bool
    {
        $filter = [];
        $codes = [];

        if (empty($fields['table'])) {
            $this->setError('Не задана таблица');

            return false;
        }

        $filterFields = [
            'table' => $fields['table'],
            'type' => 'file'
        ];

        if (!empty($fields['object'])) {
            $filterFields['object'] = $fields['object'];
        }

        $list = $this->getList([
            'filter' => $filterFields,
            'select' => ['code']
        ]);

        foreach ($list as $item) {
            if (!empty($fields['code'])) {
                if ($item['code'] === $fields['code']) {
                    $codes[] = $fields['code'];
                }
            } else {
                $codes[] = $item['code'];
            }
        }

        if (!$codes) {
            return false;
        }

        if (!empty($fields['element'])) {
            $filter['id'] = $fields['element'];
        }

        $list = $this->db->getList($fields['table'], [
            'filter' => $filter,
            'select' => $codes
        ]);

        $fileManager = new File();

        foreach ($list as $item) {
            foreach ($item as $value) {
                foreach (Tools::toArray($value) as $f) {
                    $fileManager->delete($f);
                }
            }
        }

        return true;
    }

    /**
     * @throws SystemException
     */
    public function checkExtraFields(array $filter, array $fields, array $old = []): bool
    {
        foreach ($this->getList(['filter' => $filter]) as $item) {
            if (!$this->checkExtraFieldOne($item, $fields, $old)) {
                return false;
            }
        }

        return true;
    }

    private function getFilesArray($code): array
    {
        $result = [];

        $keys = [
            'name',
            'type',
            'tmp_name',
            'error',
            'size',
        ];

        if (empty($_FILES[$code])) {
            return [];
        }

        $file = $_FILES[$code];

        if (is_array($file['tmp_name'])) {
            foreach ($file['tmp_name'] as $i => $value) {
                $current = [];
                foreach ($keys as $key) {
                    if (!isset($file[$key][$i])) {
                        return [];
                    }

                    $current[$key] = $file[$key][$i];
                }

                if (strlen($current['tmp_name'])) {
                    $result[] = $current;
                }
            }
        } else {
            $current = [];
            foreach ($keys as $key) {
                if (!isset($file[$key])) {
                    return [];
                }

                $current[$key] = $file[$key];
            }

            if (strlen($current['tmp_name'])) {
                $result[] = $current;
            }
        }

        return $result;
    }

    private function checkRequiredFiles($entity, $fields, $old, $files): bool
    {
        if (!$entity['required'] || $files) {
            return true;
        }

        if (!empty($old[$entity['code']])) {
            foreach (Tools::toArray($old[$entity['code']]) as $item) {
                if ($entity['multiple']) {
                    if (empty($fields[$entity['code'] . '_delete'][$item])) {
                        return true;
                    }
                } else {
                    if (empty($fields[$entity['code'] . '_delete'])) {
                        return true;
                    }
                }
            }
        }

        return false;
    }

    private function checkExtraFieldOne(array $entity, array $fields, array $old = []): bool|string
    {
        $value = [];

        if (!isset($fields[$entity['code']]) && isset($old[$entity['code']])) {
            $fields[$entity['code']] = $old[$entity['code']];
        }

        if (isset($fields[$entity['code']])) {
            if (is_array($fields[$entity['code']])) {
                $value = $fields[$entity['code']];
            } else {
                $value[0] = $fields[$entity['code']];
            }
        }

        $value = array_map('trim', $value);

        if ($entity['type'] == 'file') {
            $files = $this->getFilesArray($entity['code']);

            if (!$this->checkRequiredFiles($entity, $fields, $old, $files)) {
                $this->setError('Загрузите файл в поле "' . $entity['name'] . '"');

                return false;
            }

            foreach ($files as $file) {
                if (!empty($entity['setting']['size']) && $entity['setting']['size'] > 0 && $entity['setting']['size'] < $file['size']) {
                    $size = $entity['setting']['size'];

                    $byte = [
                        'b',
                        'Kb',
                        'Mb',
                        'Gb',
                        'Tb'
                    ];

                    for ($i = 0; $size >= 1024 && $i < 4; $i++) {
                        $size /= 1024;
                    }

                    $this->setError('Размер файла "' . $entity['name'] . '" не должен превышать ' . round($size) . ' ' . $byte[$i]);

                    return false;
                }

                if (!empty($entity['setting']['ext'])) {
                    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

                    if (!in_array($ext, Tools::toArray($entity['setting']['ext']))) {
                        $this->setError('В поле "' . $entity['name'] . '" загружен неверный тип файла');

                        return false;
                    }
                }

                if (!empty($entity['setting']['min']['width']) || !empty($entity['setting']['min']['height'])) {
                    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

                    $root = Application::getDocumentRoot();

                    $tmp = $root . '/k2/tmp/photo_test_' . md5(microtime()) . '.' . $ext;
                    if (is_uploaded_file($file['tmp_name']) && @copy($file['tmp_name'], $tmp)) {
                        $size = @getimagesize($tmp);
                        unlink($tmp);

                        if (!empty($entity['setting']['min']['width']) && $entity['setting']['min']['width'] > $size[0]) {
                            $this->setError('Размер файла в поле "' . $entity['name'] . '" по ширине должны быть не менее ' . $entity['setting']['min']['width'] . 'px');

                            return false;
                        }

                        if (!empty($entity['setting']['min']['height']) && $entity['setting']['min']['height'] > $size[1]) {
                            $this->setError('Размер файла в поле "' . $entity['name'] . '" по высоте должны быть не менее ' . $entity['setting']['min']['height'] . 'px');

                            return false;
                        }
                    }
                }
            }

            return true;
        }

        if ($entity['required']) {
            if (!strlen($value[0] ?? '')) {
                $this->setError('Заполните поле "' . $entity['name'] . '"');

                return false;
            }
        }

        foreach ($value as $v) {
            if (!strlen($v)) {
                continue;
            }

            if ($entity['type'] == 'input') {
                if (!empty($entity['setting']['type'])) {
                    if ($entity['setting']['type'] == 'int') {
                        if (!preg_match("#^-?[0-9]+$#", $v)) {
                            $this->setError('В поле "' . $entity['name'] . '" введите число');

                            return false;
                        }
                    }

                    if ($entity['setting']['type'] == 'float') {
                        if (!preg_match("#^[0-9]+(.[0-9]+)?$#", $v)) {
                            $this->setError('В поле "' . $entity['name'] . '" введите число');

                            return false;
                        }
                    }

                    if ($entity['setting']['type'] == 'email') {
                        if (!filter_var($v, FILTER_VALIDATE_EMAIL)) {
                            $this->setError('В поле "' . $entity['name'] . '" введите корректный адрес эл. почты');

                            return false;
                        }
                    }

                    if ($entity['setting']['type'] == 'phone') {
                        if (!preg_match("#^\+\d \(\d{3}\) \d{3}-\d{2}-\d{2}$#", $v)) {
                            $this->setError('Введите номер телефона в формате +X (XXX) XXX-XX-XX');

                            return false;
                        }
                    }

                    if ($entity['setting']['type'] == 'date') {
                        if ($v == '0000-00-00') {
                            $v = '';
                        }

                        if ($v) {
                            if ($date = Tools::dateFormat($v, 'd.m.Y')) {
                                $v = $date;
                            }

                            if (!preg_match("#^\d{2}\.\d{2}\.\d{4}$#i", $v)) {
                                $this->setError('Неправильная дата в поле "' . $entity['name'] . '"');

                                return false;
                            }
                        }
                    }

                    if ($entity['setting']['type'] == 'date_time') {
                        if ($v == '0000-00-00 00:00:00') {
                            $v = '';
                        }

                        if ($v) {
                            if ($date = Tools::dateFormat($v)) {
                                $v = $date;
                            }

                            if (!preg_match("#^\d{2}\.\d{2}\.\d{4} \d{2}:\d{2}$#i", $v)) {
                                $this->setError('Неправильная дата в поле "' . $entity['name'] . '"');

                                return false;
                            }
                        }
                    }
                }
            }
        }

        return true;
    }

    /**
     * @throws SystemException
     */
    public function preparationExtraFields(array $filter, array $fields, array $old = []): array
    {
        $result = [];

        $original = $this->getList(['filter' => $filter]);

        foreach ($original as $item) {
            $value = $this->preparationAndUploadExtraFields($item, $fields, $old);

            if (!is_null($value)) {
                if (!$old || (isset($old[$item['code']]) && $old[$item['code']] !== $value)) {
                    $result[$item['code']] = $value;
                }
            }
        }

        return $result;
    }

    /**
     * @throws SystemException
     */
    public function preparationAndUploadExtraFields(array $entity, array $fields, array $old = [])
    {
        $out = $fields[$entity['code']] ?? null;
        if ($entity['multiple'] && is_array($out)) {
            $out = implode(',', $out);
            if ($out) {
                $out = ',' . $out . ',';
            }
        }

        if ($entity['type'] == 'input') {
            if ($entity['setting']['type'] == 'float') {
                $out = str_replace(',', '.', $out);
            }

            if ($entity['setting']['type'] == 'date') {
                $out = Tools::dateFormat($out, 'Y-m-d');
            }

            if ($entity['setting']['type'] == 'date_time') {
                $out = Tools::dateFormat($out, 'Y-m-d H:i:s');
            }
        }

        if ($entity['type'] == 'file') {
            $files = [];

            $upload = $this->getFilesArray($entity['code']);

            $oldFiles = [];

            if (!empty($old[$entity['code']])) {
                $oldFiles = Tools::toArray($old[$entity['code']]);

                foreach ($oldFiles as $key) {
                    $files[$key] = [
                        'id' => $key,
                        'delete' => $upload && !$entity['multiple']
                    ];
                }
            }

            if ($upload) {
                foreach ($upload as $key => $item) {
                    $files[$key] = $item;
                }
            }

            $keys = [
                'alt',
                'sort',
                'delete'
            ];

            foreach ($keys as $operation) {
                if (!isset($fields[$entity['code'] . '_' . $operation])) {
                    continue;
                }

                if (is_array($fields[$entity['code'] . '_' . $operation])) {
                    foreach ($fields[$entity['code'] . '_' . $operation] as $key => $value) {
                        if (in_array($key, $oldFiles)) {
                            $files[$key][$operation] = $value;
                        }
                    }
                } else {
                    $files[Tools::lastKey($files)][$operation] = $fields[$entity['code'] . '_' . $operation];
                }
            }

            $sort = 0;

            $fileManager = new File();

            foreach ($files as $key => $item) {
                if (!empty($item['delete'])) {
                    $fileManager->delete($key);
                    unset($files[$key]);

                    continue;
                }

                if (!empty($item['id']) && (isset($item['alt']) || isset($item['sort']))) {
                    $params = [];
                    if (isset($item['alt'])) {
                        $params['alt'] = $item['alt'];
                    }

                    if (isset($item['sort'])) {
                        $params['sort'] = $item['sort'];
                    }

                    $fileManager->update($item['id'], $params);

                    if (isset($params['sort']) && $item['sort'] > $sort) {
                        $sort = $item['sort'];
                    }
                }

                if (!empty($item['tmp_name'])) {
                    $setting = $entity['setting'];
                    $sort += 10;

                    unset($files[$key]);

                    if ($id = $fileManager->add($item, $setting)) {
                        $files[$id] = [
                            'id' => $id,
                            'sort' => $sort
                        ];
                    }
                }
            }

            uasort($files, function ($a, $b) {
                if (!empty($a['sort']) && !empty($b['sort'])) {
                    return ($a['sort'] - $b['sort']);
                } else {
                    return 0;
                }
            });

            $out = '';
            if ($files) {
                $complete = [];
                foreach ($files as $item) {
                    $complete[] = $item['id'];
                }

                $out = implode(',', $complete);
                if ($out && $entity['multiple']) {
                    $out = ',' . $out . ',';
                }
            }
        }

        return $out;
    }

    /**
     * @throws SystemException
     */
    public function show(array $fields, string $template = '%field%'): array|string
    {
        $current = Application::getInstance()->getCurrent();

        $sectionObj = new Section();
        $optionObj = new Option();
        $categoryObj = new Category();
        $elementObj = new Element();
        $userGroupObj = new Group();
        $userObj = new User();
        $fileManagerObj = new File();
        $htmlObj = new Html();
        $requestObj = new Request();

        $postValue = $requestObj->getPost($fields['code']);

        $valueRaw = $fields['value'] ?? '';
        $valueTrim = '';
        $valueArray = [];

        if (!is_null($postValue)) {
            $valueRaw = $postValue;
        }

        if ($fields['multiple']) {
            if (is_array($valueRaw)) {
                $valueArray = $valueRaw;
            } else {
                $valueArray = Tools::arrayClear(explode(',', $valueRaw));
            }
        } else {
            $valueTrim = trim((string)$valueRaw);
        }

        $result = '';

        $props = [
            'name' => $fields['code']
        ];

        if ($fields['required']) {
            $props['required'] = '';
        }

        if ($fields['type'] == 'input') {
            $props['type'] = 'text';

            if ($fields['setting']['type'] == 'int') {
                if ($valueTrim == '0') {
                    $valueTrim = '';
                }
            }

            if ($fields['setting']['type'] == 'float') {
                if ($valueTrim == '0.00') {
                    $valueTrim = '';
                }
            }

            if ($fields['setting']['type'] == 'date') {
                if (!empty($fields['setting']['default_date'])) {
                    if (!isset($_POST[$fields['code']])) {
                        $valueTrim = date('d.m.Y');
                    } else {
                        $valueTrim = Tools::dateFormat($valueTrim, 'd.m.Y');
                    }
                } else {
                    $valueTrim = Tools::dateFormat($valueTrim, 'd.m.Y');
                }

                $props['data-type'] = 'date';
            }

            if ($fields['setting']['type'] == 'date_time') {
                if (!empty($fields['setting']['default_date'])) {
                    if (!isset($_POST[$fields['code']])) {
                        $valueTrim = date('d.m.Y h:i');
                    } else {
                        $valueTrim = Tools::dateFormat($valueTrim, 'd.m.Y h:i');
                    }
                } else {
                    $valueTrim = Tools::dateFormat($valueTrim, 'd.m.Y h:i');
                }

                $props['data-type'] = 'date_time';
            }

            $props['value'] = $valueTrim;

            if (!empty($fields['props'])) {
                $props = Tools::arrayMerge($props, $fields['props']);
            }

            $result = $htmlObj->generate('input', $props, '<label>%field%</label>');
        }

        if ($fields['type'] == 'checkbox') {
            $props['type'] = 'checkbox';

            $no = $yes = 0;

            if ($fields['setting']['view']) {
                $no = 1;
            }

            if ($valueTrim) {
                $no = 0;
                $yes = 1;
            } else {
                if ($fields['setting']['default']) {
                    if (!is_null($postValue)) {
                        if ($postValue) {
                            $no = 0;
                            $yes = 1;
                        } else {
                            $no = 1;
                        }
                    } else {
                        $no = 0;
                        $yes = 1;
                    }
                }
            }

            if (!empty($fields['prop'])) {
                $props = Tools::arrayMerge($props, $fields['prop']);
            }

            if ($fields['setting']['view']) {
                $props['type'] = 'radio';
                $props['value'] = 1;

                if ($yes) {
                    $props['checked'] = '';
                }

                $result .= $htmlObj->generate('input', $props, '<label class="form-item-field-labels">%field% Да</label>');

                unset($props['checked']);

                if ($no) {
                    $props['checked'] = '';
                }

                $props['value'] = 0;
                $result .= $htmlObj->generate('input', $props, '<label class="form-item-field-labels">%field% Нет</label>');
            } else {
                $props['value'] = $valueTrim ?? 1;

                if ($yes) {
                    $props['checked'] = '';
                }

                $result .= $htmlObj->generate('input', [
                    'type' => 'hidden',
                    'name' => $fields['code'],
                    'value' => 0
                ]);

                $result .= $htmlObj->generate('input', $props, '<label>%field%' . html($fields['name']) . '</label>');

                $fields['name'] = '';
            }
        }

        if ($fields['type'] == 'textarea') {
            $props['type'] = 'textarea';
            $props['value'] = $valueTrim;

            if (!empty($fields['setting']['wysiwyg'])) {
                $props['class'] = 'tinymce';
                unset($props['required']);
            }

            $result .= $htmlObj->generate('textarea', $props);
        }

        if ($fields['type'] == 'select') {
            $props['type'] = 'select';

            $list = $optionObj->getList([
                'filter' => [
                    'select' => $fields['setting']['select'],
                ],
                'orderBy' => [
                    'sort' => 'asc'
                ]
            ]);

            if ($fields['multiple']) {
                $props['multiple'] = '';
                $size = count($list);
                $props['value'] = $valueArray;

                if ($size > 8) {
                    $size = 8;
                }

                $props['size'] = $size;
            } else {
                $props['option'][] = [
                    'title' => 'Выбрать',
                    'value' => 0
                ];
                $props['value'] = $valueTrim;
            }

            foreach ($list as $item) {
                $props['option'][] = [
                    'title' => $item['name'] . ' [' . $item['id'] . ']',
                    'value' => $item['id']
                ];
            }

            $result .= $htmlObj->generate('input', [
                'type' => 'hidden',
                'name' => $props['name']
            ]);
            $result .= $htmlObj->generate('select', $props);
        }

        if ($fields['type'] == 'file') {
            $props['type'] = 'file';

            unset($props['required']);

            if ($fields['multiple']) {
                $props['multiple'] = '';
                $props['name'] .= '[]';

                $result .= '<input type="file" name="' . html($fields['code']) . '[]" multiple>';

                $value = $valueArray;

                if ($value) {
                    $result .= '<div class="file-control file-control-multiple">';

                    $i = 0;
                    foreach ($value as $n) {
                        if (!$file = $fileManagerObj->getById($n)) {
                            continue;
                        }

                        $size = \K2\IO\File::getSize('', $file['size']);

                        if ($file['width']) {
                            $size .= ', ' . $file['width'] . 'x' . $file['height'];
                        }

                        if (!empty($current['admin_mode'])) {
                            $photo = $file['path'];
                            if (!$file['width'] && !$file['height']) {
                                $photo = '/k2/admin/assets/images/icon/ext/empty.png';
                            }

                            $result .= '
							<div class="file-control-item">
								<input type="hidden" name="' . $fields['code'] . '_old[' . $fields['id'] . '][' . $i . ']" value="' . $file['id'] . '">
								<input type="hidden" name="' . $fields['code'] . '_sort[' . $file['id'] . ']" value="' . $file['sort'] . '" class="sortInputHidden">
								<input type="hidden" name="' . $fields['code'] . '_delete[' . $file['id'] . ']" value="" class="deleteInputHidden">
								<div class="file-control-item-box">
									<div class="file-control-col file-control-col-photo">
										<a href="' . $file['path'] . '" target="_blank"><img src="' . $photo . '" alt=""></a>
									</div>
									<div class="file-control-col file-control-col-data">
										<a href="' . $file['path'] . '" target="_blank" class="file-control-col-data-name" title="' . html($file['name']) . '">' . html($file['name']) . '</a>
										<div class="file-control-col-data-size">' . $size . '</div>
										<div class="file-control-col-data-alt"><input type="text" name="' . $fields['code'] . '_alt[' . $file['id'] . ']" class="file-control-col-data-alt-input" placeholder="Описание" value="' . html($file['alt']) . '"></div>
									</div>
									<div class="file-control-col file-control-col-control">
										<a class="file-control-col-control-edit icon-pencil" title="Редактировать описание"></a>
										<a class="file-control-col-control-delete icon-trash-alt" title="Удалить изображение"></a>
									</div>
								</div>
							</div>
							';

                        } else {
                            $result .= '
							<div class="file-control-item">
								<label>
									<input type="checkbox" name="' . $fields['code'] . '_delete[' . $file['id'] . ']" value="1" title="Удалить">
								</label>
								<a href="' . $file['path'] . '" target="_blank" title="' . html($file['name']) . '">' . html($file['name']) . '</a> (' . $size . ')
							</div>
							';
                        }

                        $i++;
                    }

                    $result .= '</div>';
                }
            } else {
                $result = $htmlObj->generate('input', $props, '<label>%field%</label>');

                if ($valueTrim) {
                    if ($file = $fileManagerObj->getById($valueTrim)) {
                        $result .= '<div class="file-control">';

                        $size = \K2\IO\File::getSize('', $file['size']);

                        if ($file['width']) {
                            $size .= ', ' . $file['width'] . 'x' . $file['height'];
                        }

                        if (!empty($current['admin_mode'])) {
                            $photo = $file['path'];
                            if (!$file['width'] && !$file['height']) {
                                $photo = '/k2/admin/assets/images/icon/ext/empty.png';
                            }

                            $result .= '
							<div class="file-control-item">
								<input type="hidden" name="' . $fields['code'] . '_old[' . $fields['id'] . ']" value="' . $file['id'] . '">
								<input class="deleteInputHidden" type="hidden" name="' . $fields['code'] . '_delete" value="">
								<div class="file-control-item-box">
									<div class="file-control-col file-control-col-photo">
										<a href="' . $file['path'] . '" target="_blank"><img src="' . $photo . '" alt=""></a>
									</div>
									<div class="file-control-col file-control-col-data">
										<a href="' . $file['path'] . '" target="_blank" class="file-control-col-data-name" title="' . html($file['name']) . '">' . html($file['name']) . '</a>
										<div class="file-control-col-data-size">' . $size . '</div>
										<div class="file-control-col-data-alt"><input type="text" name="' . $fields['code'] . '_alt" class="file-control-col-data-alt-input" placeholder="Описание" value="' . html($file['alt']) . '"></div>
									</div>
									<div class="file-control-col file-control-col-control">
										<a href="#" class="file-control-col-control-edit icon-pencil" title="Редактировать описание"></a>
										<a href="#" class="file-control-col-control-delete icon-trash-alt" title="Удалить изображение"></a>
									</div>
								</div>
							</div>
							';

                        } else {
                            $result .= '
							<div class="file-control-item">
								<label class="file-control-user-item-delete">
									<input type="checkbox" name="' . $fields['code'] . '_delete" value="1" title="Удалить">
								</label>
								<a href="' . $file['path'] . '" target="_blank" title="' . html($file['name']) . '">' . html($file['name']) . '</a> (' . $size . ')
							</div>
							';
                        }

                        $result .= '</div>';
                    }
                }
            }
        }

        if ($fields['type'] == 'reference') {
            $props['type'] = 'select';

            $list = $sectionObj->getList([
                'orderBy' => [
                    'left' => 'asc'
                ]
            ]);

            if ($fields['setting']['type'] == 'category') {
                $list = $categoryObj->getList($fields['setting']['table'], [
                    'orderBy' => [
                        'left' => 'asc'
                    ]
                ]);
            }

            if ($fields['setting']['type'] == 'element') {
                $list = $elementObj->getList($fields['setting']['table'], [
                    'orderBy' => [
                        $fields['setting']['code'][0] => 'asc'
                    ],
                    'select' => array_merge([
                        'id',
                        'container',
                        'section'
                    ], $fields['setting']['code'])
                ]);
            }

            if ($fields['setting']['type'] == 'user_group') {
                $list = $userGroupObj->getList([
                    'orderBy' => [
                        'name' => 'asc'
                    ],
                    'select' => [
                        'id',
                        'name'
                    ],
                ]);
            }

            if ($fields['setting']['type'] == 'user') {
                $list = $userObj->getList([
                    'orderBy' => [
                        'login' => 'asc'
                    ],
                    'select' => [
                        'id',
                        'login',
                        'email'
                    ],
                ]);
            }

            if ($fields['multiple']) {
                $props['multiple'] = '';
                $size = count($list);

                $requestObj->setPost($props['name'], $valueArray);

                if ($size > 8) {
                    $size = 8;
                }

                $props['size'] = $size;
            } else {
                $props['option'][] = [
                    'title' => 'Выбрать',
                    'value' => ''
                ];
            }

            foreach ($list as $item) {
                if ($fields['setting']['type'] == 'user') {
                    $name = $item['login'];
                } else {
                    $name = $item['name'];
                }

                if (in_array($fields['setting']['type'], [
                        'category',
                        'element'
                    ]) && $fields['setting']['code']) {
                    $name = '';
                    foreach ($fields['setting']['code'] as $i => $code) {
                        if ($i) {
                            $name .= ', ';
                        }
                        $name .= $item[$code];
                    }
                } else {
                    if (!empty($item['level'])) {
                        $name = str_repeat('--', $item['level']) . ' ' . $item['name'];
                    }
                }

                $option = [
                    'title' => $name . ' [' . $item['id'] . ']',
                    'value' => $item['id']
                ];

                $props['option'][] = $option;
            }

            $result .= $htmlObj->generate('input', [
                'type' => 'hidden',
                'name' => $props['name']
            ]);

            $result .= $htmlObj->generate('select', $props);
        }

        if ($fields['type'] == 'hidden') {
            $props['type'] = 'hidden';
            $props['value'] = $valueTrim;

            $result .= $htmlObj->generate('input', $props);
        }

        if ($fields['type'] != 'hidden') {
            $name = html($fields['name']);
            if ($fields['required']) {
                $name .= ' <span class="form-star">*</span>';
            }
            $result = str_replace("%field%", $result, str_replace("%name%", $name, $template));
        }

        return $result;
    }

    public function getTypes(): array
    {
        return [
            'input' => [
                'name' => 'Строка',
                'setting' => [
                    'type' => [
                        'text' => [
                            'name' => 'Текст'
                        ],
                        'int' => [
                            'name' => 'Целое число',
                            'format' => 'INT'
                        ],
                        'float' => [
                            'name' => 'Дробное число',
                            'format' => 'DECIMAL(11, 2)'
                        ],
                        'email' => [
                            'name' => 'E-mail'
                        ],
                        'phone' => [
                            'name' => 'Телефон'
                        ],
                        'date' => [
                            'name' => 'Дата',
                            'format' => 'DATE'
                        ],
                        'date_time' => [
                            'name' => 'Дата и время',
                            'format' => 'DATETIME'
                        ]
                    ]
                ]
            ],
            'textarea' => [
                'name' => 'Текстовая область',
                'format' => 'MEDIUMTEXT'
            ],
            'checkbox' => [
                'name' => 'Истина или ложь',
                'format' => 'TINYINT(1)'
            ],
            'select' => [
                'name' => 'Список'
            ],
            'file' => [
                'name' => 'Файл',
                'format' => 'TEXT'
            ],
            'reference' => [
                'name' => 'Связь',
                'setting' => [
                    'type' => [
                        'section' => [
                            'name' => 'Раздел'
                        ],
                        'category' => [
                            'name' => 'Категория'
                        ],
                        'element' => [
                            'name' => 'Элемент'
                        ],
                        'user_group' => [
                            'name' => 'Группа пользователей'
                        ],
                        'user' => [
                            'name' => 'Пользователь'
                        ]
                    ]
                ]
            ],
            'hidden' => [
                'name' => 'Скрытое',
                'format' => 'TEXT'
            ]
        ];
    }

    /**
     * @throws SystemException
     */
    public function getContent(array $filter, array $content): array
    {
        $fileManagerObj = new File();
        $selectObj = new Select();
        $selectOptionObj = new Option();
        $categoryObj = new Category();
        $elementObj = new Element();
        $userObj = new User();
        $userGroupObj = new Group();

        $current = Application::getInstance()->getCurrent();

        $domain = 'http' . opt($current['site']['https'], 's') . '://' . ($current['site']['domain'] ?: $_SERVER['HTTP_HOST']);

        $result = [];

        $fields = $this->getList(
            [
                'filter' => $filter,
                'orderBy' => [
                    'sort' => 'asc'
                ]
            ]
        );

        foreach ($fields as $item) {
            $v = $content[$item['code']];

            $item['value'] = $v;

            $object = [];

            if ($v) {
                if ($item['type'] == 'checkbox') {
                    $v = 'Да';
                }

                $arr = Tools::arrayClear(explode(',', $v));

                if ($item['type'] == 'file') {
                    $line = [];
                    foreach ($arr as $i) {
                        if ($file = $fileManagerObj->getById($i)) {
                            $object[] = $file;
                            $line[] = '<a href="' . $domain . $file['path'] . '">' . $file['name'] . '</a>';
                        }
                    }

                    $v = implode(', ', $line);
                }

                if ($item['type'] == 'select') {
                    $line = [];
                    foreach ($arr as $i) {
                        if ($option = $selectOptionObj->getById($i)) {
                            $object[] = $option;
                            $line[] = $option['name'];
                        }
                    }

                    $v = implode(', ', $line);
                }

                if ($item['type'] == 'reference') {
                    $line = [];

                    if ($item['setting']['type'] == 'section') {
                        foreach ($arr as $i) {
                            if ($section = $selectObj->getById($i)) {
                                $object[] = $section;
                                $line[] = $section['name'];
                            }
                        }
                    }

                    if ($item['setting']['type'] == 'category') {
                        $table = preg_replace("#k2_component_(.+)_category#", '\\1', $item['table']);

                        foreach ($arr as $i) {
                            if ($category = $categoryObj->getById($table, $i)) {
                                $object[] = $category;
                                $line[] = $category['name'];
                            }
                        }
                    }

                    if ($item['setting']['type'] == 'element') {
                        $table = preg_replace("#k2_component_(.+)#", '\\1', $item['table']);

                        foreach ($arr as $i) {
                            if ($element = $elementObj->getById($table, $i)) {
                                $object[] = $element;
                                $line[] = $element['name'];
                            }
                        }
                    }

                    if ($item['setting']['type'] == 'user') {
                        foreach ($arr as $i) {
                            if ($user = $userObj->getById($i)) {
                                $object[] = $user;
                                $line[] = $user['login'];
                            }
                        }
                    }

                    if ($item['setting']['type'] == 'user_group') {
                        foreach ($arr as $i) {
                            if ($group = $userGroupObj->getById($i)) {
                                $object[] = $group;
                                $line[] = $group['name'];
                            }
                        }
                    }

                    $v = implode(', ', $line);
                }
            }

            if ($object) {
                $item['value_array'] = $object;
            }

            $item['value_format'] = $v ?: '';

            if ($item['type'] != 'file') {
                $item['value_format'] = html($item['value_format']);
            }

            $result[$item['code']] = $item;
        }

        return $result;
    }
}