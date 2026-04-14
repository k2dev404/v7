<?php

namespace K2\Section;

use K2\DB\DB;
use K2\Design\Design;
use K2\Field\Field;
use K2\Site\Site;
use K2\System\Common;
use K2\System\Event;
use K2\System\Exceptions\SystemException;
use K2\System\Tools;
use K2\Url\Url;
use K2\User\User;

class Section extends Common
{
    protected string $table = 'k2_section';

    protected function getFields(): array
    {
        return [
            'date_created',
            'date_updated',
            'user_created',
            'user_updated',
            'active',
            'name',
            'sort',
            'site',
            'parent',
            'code',
            'design',
            'design_show',
            'permission',
            'level',
            'left',
            'right',
            'seo_title',
            'seo_h1',
            'seo_description',
        ];
    }

    /**
     * @throws SystemException
     */
    public function getById(int $id): bool|array
    {
        if ($result = $this->getEntityById($id)) {
            $url = new Url();
            $url->respective('s' . $id, $result);

            return $result;
        } else {
            $this->setError('Раздел не найден');

            return false;
        }
    }

    /**
     * @throws SystemException
     */
    public function getList(array $options = []): array
    {
        $url = new Url();

        if ($result = $this->db->getList($this->getTable(), $options)) {
            foreach ($result as &$item) {
                if (!empty($item['id'])) {
                    $url->respective('s' . $item['id'], $item);
                }
            }

            return $result;
        }

        return [];
    }

    /**
     * @throws SystemException
     */
    private function check(array &$fields): bool
    {
        $fieldObj = new Field();
        $urlObj = new Url();
        $siteObj = new Site();
        $designObj = new Design();

        $this->trim($fields);

        if (!$this->checkFields($fields, [
            'name' => 'Название',
            'code' => 'Символический код',
            'site' => 'Сайт',
        ])) {
            return false;
        }

        if (!Tools::checkSymbolCode($fields['code'])) {
            $this->setError('В символическом коде допускаются латинские буквы в нижнем регистре, цифры, тире и подчеркивание');

            return false;
        }

        if (!$site = $siteObj->getById($fields['site'])) {
            $this->setError($siteObj->getError());

            return false;
        }

        $design = [];
        if (!empty($fields['design'])) {
            if (!$design = $designObj->getById($fields['design'])) {
                $this->setError($designObj->getError());

                return false;
            }
        }

        $url = $fields['code'];

        $parent = [];
        if (!empty($fields['parent'])) {
            if (!$parent = $this->getById($fields['parent'])) {
                $this->setError($this->getError());

                return false;
            }

            $code = [];
            foreach ($this->getBack($parent['id']) as $item) {
                $code[] = $item['code'];
            }
            $code[] = $fields['code'];

            $url = implode('/', $code);

            if (empty($fields['permission'])) {
                $fields['permission'] = $parent['permission'];
            }
        }

        $fields['url'] = '/' . $url . '/';

        if (!empty($fields['url_fix'])) {
            $fields['url'] = $fields['url_fix'];
        }

        if (!empty($fields['id']) && $fields['id'] == $site['section_index']) {
            $fields['url'] = '/';
        }

        if ($design) {
            $fields['design_show'] = $design['id'];
        } else {
            if ($parent) {
                $fields['design_show'] = $parent['design_show'];
            } else {
                $fields['design_show'] = $site['design'];
            }
        }

        $urlPar = [
            'site' => $fields['site']
        ];

        if (!empty($fields['id'])) {
            $urlPar['section'] = $fields['id'];
        }

        if (!$urlObj->checkUrl($fields['url'], $urlPar)) {
            $this->setError('Раздел с таким символическим кодом уже существует');

            return false;
        }

        if (!isset($fields['sort'])) {
            $sort = 0;
            $list = $this->getList([
                'filter'  => [
                    'site'   => $fields['site'],
                    'parent' => $parent['id'] ?? 0
                ],
                'orderBy' => [
                    'sort' => 'desc'
                ],
                'limit'   => 1
            ]);
            if ($list) {
                $sort += $list[0]['sort'];
            }

            $fields['sort'] = $sort;
        }

        if (!$fieldObj->checkExtraFields(['table' => $this->getTable()], $fields)) {
            $this->setError($fieldObj->getError());

            return false;
        }

        return true;
    }

    /**
     * @throws SystemException
     */
    public function add($fields = []): bool|int
    {
        $fieldObj = new Field();
        $urlObj = new Url();

        if (!$this->check($fields)) {
            return false;
        }

        if ($error = Event::trigger(Event::BEFORE_ADD_SECTION, $fields)) {
            $this->setError($error);

            return false;
        }

        $params = Tools::arrayMerge($this->preparationFields($fields), $fieldObj->preparationExtraFields(['table' => $this->getTable()], $fields));

        $params['date_created'] = DB::raw('NOW()');
        $params['user_created'] = User::getId();

        $id = $this->db->insert($this->getTable(), $params);
        if (!$id) {
            $this->setError('Не удается создать запись раздела');

            return false;
        }

        $urlObj->add([
            'site'    => $params['site'],
            'section' => $id,
            'url'     => $fields['url'],
        ]);

        $fields['id'] = $id;

        Event::trigger(Event::AFTER_ADD_SECTION, $fields);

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

        $fieldObj = new Field();
        $urlObj = new Url();
        $containerObj = new Container();

        $fields = Tools::arrayMerge($entity, $fields);

        if (!$this->check($fields)) {
            return false;
        }

        if ($error = Event::trigger(Event::BEFORE_UPDATE_SECTION, $fields)) {
            $this->setError($error);

            return false;
        }

        $params = Tools::arrayMerge($this->preparationFields($fields, $entity), $fieldObj->preparationExtraFields(['table' => $this->getTable()], $fields, $entity));

        if ($params) {
            $params['date_created'] = DB::raw('NOW()');
            $params['user_created'] = User::getId();

            if (!$this->db->update($this->getTable(), $params, ['id' => $id])) {
                $this->setError('Не удалось обновить запись раздела');

                return false;
            }
        }

        $urlObj->add([
            'site'    => $fields['site'],
            'section' => $entity['id'],
            'url'     => $fields['url']
        ]);

        if ($entity['design'] !== $fields['design'] || $entity['parent'] !== $fields['parent'] || $entity['code'] !== $fields['code']) {
            foreach ($this->getChild($id, [], ['id']) as $item) {
                $this->update($item['id'], []);
            }
        }

        if ($entity['code'] != $fields['code'] || $entity['parent'] != $fields['parent']) {
            $list = $containerObj->getList([
                'filter' => [
                    'section' => $entity['id']
                ]
            ]);

            foreach ($list as $item) {
                if ($item['category_template']) {
                    $urlObj = new Url();
                    $urlObj->reindexCategory($item['id']);
                }
            }
        }

        Event::trigger(Event::AFTER_UPDATE_SECTION, $fields);

        return true;
    }

    /**
     * @throws SystemException
     */
    public function delete(int $id): int
    {
        if (!$entity = $this->getById($id)) {
            return false;
        }

        $fieldObj = new Field();
        $urlObj = new Url();
        $containerObj = new Container();

        if ($error = Event::trigger(Event::BEFORE_DELETE_SECTION, $entity)) {
            $this->setError($error);

            return false;
        }

        foreach ($this->getChild($entity['id']) as $item) {
            $this->delete($item['id']);
        }

        foreach ($containerObj->getList([
            'filter' => [
                'section' => $entity['id']
            ]
        ]) as $item) {
            $containerObj->delete($item['id']);
        }

        $fieldObj->deleteRelativeFiles([
            'table'   => $this->getTable(),
            'element' => $entity['id']
        ]);

        $urlObj->deleteByCode('s' . $entity['id']);
        $this->db->delete($this->getTable(), ['id' => $id]);

        Event::trigger(Event::AFTER_DELETE_SECTION, $entity);

        return true;
    }

    /**
     * @throws SystemException
     */
    public function resort(int $site)
    {
        $list = array_merge([
            [
                'id'     => 0,
                'parent' => -1,
                'site'   => $site
            ]
        ], $this->getList([
            'orderBy' => [
                'sort' => 'asc'
            ],
            'select'  => [
                'id',
                'parent',
                'level',
                'sort'
            ]
        ]));

        $result = [];

        foreach ($list as $item) {
            $result[$item['id']] = $item;
            $result[$item['id']]['children'] = [];
        }

        foreach ($list as $item) {
            if ($item['parent'] > -1) {
                $result[$item['parent']]['children'][] = $item['id'];
            }
        }

        $n = 0;
        $this->resortData($result, 0, 0, $n);

        $sort = 0;
        foreach ($result as $item) {
            if (!empty($item['id'])) {
                $this->db->update($this->getTable(), [
                    'level' => $item['level'],
                    'left'  => $item['left'],
                    'right' => $item['right'],
                    'sort'  => $sort,
                ], [
                    'id' => $item['id']
                ]);

                $sort += 10;
            }
        }
    }

    private function resortData(&$arr, $id, $level, &$n)
    {
        $arr[$id]['level'] = $level;
        $arr[$id]['left'] = $n++;

        foreach ($arr[$id]['children'] as $item) {
            self::resortData($arr, $item, $level + 1, $n);
        }

        $arr[$id]['right'] = $n++;
    }

    /**
     * @throws SystemException
     */
    public function getChild(int $id, array $filter = [], array $select = []): array
    {
        $list = $this->getList([
            'filter' => [
                'id' => $id
            ],
            'select' => [
                'id',
                'left',
                'right'
            ]
        ]);

        if (!$list) {
            return [];
        }

        $filter['left >'] = $list[0]['left'];
        $filter['right <'] = $list[0]['right'];

        $result = $this->getList([
            'filter'  => $filter,
            'orderBy' => [
                'left' => 'asc'
            ],
            'select'  => $select
        ]);

        return $result ?: [];
    }

    /**
     * @throws SystemException
     */
    public function getBack(int $id, array $filter = [], array $select = []): array
    {
        $list = $this->getList([
            'filter' => [
                'id' => $id
            ],
            'select' => [
                'id',
                'left',
                'right'
            ]
        ]);

        if (!$list) {
            return [];
        }

        $filter['left <='] = $list[0]['left'];
        $filter['right >='] = $list[0]['right'];

        $result = $this->getList([
            'filter'  => $filter,
            'orderBy' => [
                'left' => 'asc'
            ],
            'select'  => $select
        ]);

        return $result ?: [];
    }
}