<?php

namespace K2\Component;

use Exception;
use K2\Field\Field;
use K2\IO\Dir;
use K2\IO\File;
use K2\IO\Zip;
use K2\Section\Container;
use K2\System\Application;
use K2\System\Common;
use K2\System\Exceptions\SystemException;
use K2\System\Tools;

class Component extends Common
{
    protected string $table = 'k2_component';

    protected function getFields(): array
    {
        return [
            'code',
            'name',
            'simple',
            'component_group',
            'category',
            'category_breadcrumb',
            'element_breadcrumb',
        ];
    }

    public function getSettingFields(): array
    {
        return [
            'id'           => [
                'name'     => 'id',
                'active'   => 1,
                'align'    => 'center',
                'sortable' => 1
            ],
            'sort'         => [
                'name'     => 'Сортировка',
                'active'   => 1,
                'sortable' => 1,
                'sort'     => 1,
                'align'    => 'center',
                'method'   => 'desc'
            ],
            'active'       => [
                'name'   => 'Активность',
                'active' => 1,
                'format' => 'checkbox',
                'align'  => 'center',
                'sortable' => 1
            ],
            'code'         => [
                'name'     => 'Символический код',
                'active'   => 0,
                'sortable' => 1
            ],
            'date_created' => [
                'name'     => 'Дата создания',
                'active'   => 0,
                'sortable' => 1,
                'format'   => 'date_time',
                'align'    => 'center'
            ],
            'date_updated' => [
                'name'     => 'Дата изменения',
                'active'   => 0,
                'sortable' => 1,
                'format'   => 'date_time',
                'align'    => 'center'
            ],
            'user_created' => [
                'name'     => 'Кем создана',
                'active'   => 0,
                'sortable' => 1,
                'format'   => 'user'
            ],
            'user_updated' => [
                'name'     => 'Кем изменена',
                'active'   => 0,
                'sortable' => 1,
                'format'   => 'user'
            ],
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
    public function getById(int $id, $full = false): bool|array
    {
        if ($result = $this->getEntityById($id)) {
            if ($full) {
                $this->fullInfo('component', $result);
            }

            return $result;
        } else {
            $this->setError('Компонент не найден');

            return false;
        }
    }

    /**
     * @throws SystemException
     */
    public function getByCode(string $code, $full = false): bool|array
    {
        if ($result = $this->db->getOne($this->getTable(), [
            'filter' => [
                'code' => $code
            ]
        ])) {
            if ($full) {
                $this->fullInfo('component', $result);
            }

            return $result;
        }

        $this->setError('Компонент не найден');

        return false;
    }

    /**
     * @throws SystemException
     */
    public function add(array $fields): bool|int
    {
        $this->trim($fields);

        if (!$this->checkFields($fields, [
            'name'            => 'Название',
            'code'            => 'Символический код',
            'component_group' => 'Группа'
        ])) {
            return false;
        }

        if ($this->db->getOne($this->getTable(), [
            'filter' => [
                'code' => $fields['code']
            ]
        ])) {
            $this->setError('Компонент с таким символическим кодом уже существует');

            return false;
        }

        if (!Tools::checkSymbolCode($fields['code'])) {
            $this->setError('В символическом коде допускаются латинские буквы в нижнем регистре, цифры, тире и подчеркивание');

            return false;
        }

        if (!$this->rewriteFilesEntity('/k2/dev/component/', $fields, true)) {
            return false;
        }

        $params = $this->preparationFields($fields);

        $id = $this->db->insert($this->getTable(), $params);
        if (!$id) {
            $this->setError('Не удается создать запись компонента');

            return false;
        }

        if (empty($params['simple'])) {
            $sql[] = "CREATE TABLE `k2_component_" . $params['code'] . "` (
					`id` int(11) NOT NULL AUTO_INCREMENT,
					`date_created` datetime NOT NULL default '0000-00-00 00:00:00',
					`date_updated` datetime NOT NULL default '0000-00-00 00:00:00',
					`user_created` int(11) NOT NULL,
					`user_updated` int(11) NOT NULL,
					`section` int(11) NOT NULL,
					`container` int(11) NOT NULL,
					`category` int(11) NOT NULL,
					`active` tinyint(1) NOT NULL,
					`sort` int(11) NOT NULL,
					`code` varchar(100) NOT NULL,
					`seo_title` varchar(255) NOT NULL,
					`seo_h1` varchar(255) NOT NULL,
					`seo_keywords` varchar(255) NOT NULL,
					`seo_description` text NOT NULL,
					PRIMARY KEY (`id`)
				) ENGINE=InnoDB DEFAULT CHARSET=utf8;";

            $sql[] = "CREATE TABLE `k2_component_" . $params['code'] . "_category` (
					`id` int(11) NOT NULL auto_increment,
					`date_created` datetime NOT NULL default '0000-00-00 00:00:00',
					`date_updated` datetime NOT NULL default '0000-00-00 00:00:00',
					`user_created` int(11) NOT NULL,
					`user_updated` int(11) NOT NULL,
					`section` int(11) NOT NULL,
					`container` int(11) NOT NULL,
					`parent` int(11) NOT NULL,
					`active` tinyint(1) NOT NULL,
					`sort` int(11) NOT NULL,
					`code` varchar(100) NOT NULL,
					`level` smallint(6) NOT NULL,
					`left` mediumint(9) NOT NULL,
					`right` mediumint(9) NOT NULL,
					`seo_title` varchar(255) NOT NULL,
					`seo_h1` varchar(255) NOT NULL,
					`seo_keywords` varchar(255) NOT NULL,
					`seo_description` text NOT NULL,
					PRIMARY KEY  (`id`)
				) ENGINE=InnoDB DEFAULT CHARSET=utf8";

            foreach ($sql as $item) {
                $this->db->getQueryResult($item);
            }

            $params = [
                'table'    => 'k2_component_' . $params['code'],
                'name'     => 'Название',
                'code'     => 'name',
                'sort'     => 10,
                'type'     => 'input',
                'required' => 1,
                'system'   => 1,
                'setting'  => [
                    'type' => 'text'
                ]
            ];

            $field = new Field();
            $field->add($params);

            $params['table'] .= '_category';
            $field->add($params);
        }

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

        $this->trim($fields);

        $fields['code'] = $entity['code'];

        if (!$this->rewriteFilesEntity('/k2/dev/component/', $fields)) {
            return false;
        }

        if ($params = $this->preparationFields($fields, $entity)) {
            if (!$this->db->update($this->getTable(), $params, ['id' => $id])) {
                $this->setError('Не удалось обновить запись компонента');

                return false;
            }
        }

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

        if (!$entity['simple']) {
            $container = new Container();
            $list = $container->getList([
                'filter' => [
                    'component' => $entity['id'],
                ]
            ]);
            foreach ($list as $item) {
                $container->delete($item['id']);
            }

            $this->db->delete('k2_field', ['table' => $this->getTable() . '_' . $entity['code'] . '_category']);
            $this->db->delete('k2_field', ['table' => $this->getTable() . '_' . $entity['code']]);
            $this->db->delete('k2_user_setting_view', ['code' => $this->getTable() . '_' . $entity['code']]);

            $this->db->drop($this->getTable() . '_' . $entity['code']);
            $this->db->drop($this->getTable() . '_' . $entity['code'] . '_category');
        }

        $this->db->delete($this->getTable(), ['id' => $id]);

        $root = Application::getDocumentRoot();

        Dir::delete($root . '/k2/dev/component/' . $entity['code']);

        return true;
    }

    /**
     * @throws SystemException
     */
    public function export(int $id): bool|string
    {
        if (!$entity = $this->getById($id, true)) {
            return false;
        }

        $root = Application::getDocumentRoot();
        $current = Application::getInstance()->getCurrent();

        $fieldObj = new Field();

        $export = [
            'version_key' => $current['system']['version_key'],
            'component'   => $entity,
            'element'     => $fieldObj->getList([
                'filter' => [
                    'table' => 'k2_component_' . $entity['code'],
                ]
            ]),
            'category'    => $fieldObj->getList([
                'filter' => [
                    'table' => 'k2_component_' . $entity['code'] . '_category',
                ]
            ]),
        ];

        $hex = md5(microtime());

        $path = '/k2/dev/component/' . $entity['code'] . '/';
        $copy = '/k2/tmp/' . $hex . '/';
        $zip = '/k2/tmp/k2component' . $hex . '.zip';

        Dir::copy($root . $path, $root . $copy);
        File::create($root . $copy . '/data.php', serialize($export));
        Zip::create($root . $zip, $root . $copy);
        Dir::delete($root . $copy);

        return $zip;
    }

    public function import(array $fields): bool|int
    {
        if (!file_exists($_FILES['file']['tmp_name'])) {
            $this->setError('Загрузите файл');

            return false;
        }

        try {
            $root = Application::getDocumentRoot();
            $current = Application::getInstance()->getCurrent();
            $dir = '/k2/tmp/' . md5(microtime()) . '/';

            $fieldObj = new Field();

            Dir::create($root . $dir);
            Zip::extract($_FILES['file']['tmp_name'], $root . $dir);

            if (!file_exists($root . $dir . 'data.php')) {
                $this->setError('Не удалось получить информацию о структуре файла');

                Dir::delete($root . $dir);

                return false;
            }

            $data = unserialize(file_get_contents($root . $dir . 'data.php'));

            if (empty($data['version_key']) || $data['version_key'] !== $current['system']['version_key']) {
                $this->setError('Файл импорта не поддерживается этой версией системы');

                Dir::delete($root . $dir);

                return false;
            }

            $import = $data['component'];
            $import['component_group'] = $fields['component_group'];
            $import['code'] = $fields['code'];

            if (!$id = $this->add($import)) {
                Dir::delete($root . $dir);

                return false;
            }

            if (!empty($data['category'])) {
                foreach ($data['category'] as $item) {
                    $item['table'] = 'k2_component_' . $import['code'] . '_category';
                    $fieldObj->add($item);
                }
            }

            if (!empty($data['element'])) {
                foreach ($data['element'] as $item) {
                    $item['table'] = 'k2_component_' . $import['code'];
                    $fieldObj->add($item);
                }
            }

            Dir::delete($root . $dir);
        } catch (Exception $e) {
            $this->setError($e->getMessage());

            return false;
        }

        return $id;
    }
}