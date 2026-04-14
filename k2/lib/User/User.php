<?php

namespace K2\User;

use JetBrains\PhpStorm\NoReturn;
use K2\DB\DB;
use K2\Field\Field;
use K2\System\Application;
use K2\System\Common;
use K2\System\Config;
use K2\System\Cookie;
use K2\System\Encryption;
use K2\System\Exceptions\CookieException;
use K2\System\Exceptions\SystemException;
use K2\System\Event;
use K2\System\Tools;

class User extends Common
{
    protected string $table = 'k2_user';

    protected function getFields(): array
    {
        return [
            'date_created',
            'date_updated',
            'user_created',
            'user_updated',
            'active',
            'login',
            'email',
            'password',
            'hash',
            'restore',
            'group',
        ];
    }

    public function getSettingFields(): array
    {
        return [
            'id' => [
                'name' => 'id',
                'active' => 1,
                'sortable' => 1,
                'sort' => 1
            ],
            'active' => [
                'name' => 'Активность',
                'active' => 1,
                'sortable' => 1,
                'format' => 'checkbox'
            ],
            'date_created' => [
                'name' => 'Дата создания',
                'active' => 0,
                'sortable' => 1,
                'format' => 'date_time'
            ],
            'date_updated' => [
                'name' => 'Дата изменения',
                'active' => 0,
                'sortable' => 1,
                'format' => 'date_time'
            ],
            'user_created' => [
                'name' => 'Кем создана',
                'active' => 0,
                'sortable' => 1,
                'format' => 'user'
            ],
            'user_updated' => [
                'name' => 'Кем изменена',
                'active' => 0,
                'sortable' => 1,
                'format' => 'user'
            ],
            'login' => [
                'name' => 'Логин',
                'active' => 1,
                'sortable' => 1
            ],
            'email' => [
                'name' => 'E-mail',
                'active' => 1,
                'sortable' => 1
            ],
            'group' => [
                'name' => 'Группа',
                'format' => 'user_group',
                'active' => 1,
                'sortable' => 1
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
    public function getById(int $id): bool|array
    {
        if ($result = $this->getEntityById($id)) {
            return $result;
        } else {
            $this->setError('Пользователь не найден');

            return false;
        }
    }

    /**
     * @throws SystemException
     */
    public function getByEmail(string $email): bool|array
    {
        if ($result = $this->getList([
            'filter' => [
                'email' => $email
            ]
        ])) {
            return $result[0];
        } else {
            $this->setError('Пользователь не найден');

            return false;
        }
    }

    /**
     * @throws SystemException
     */
    public function add(array $fields = []): bool|int
    {
        $fieldObj = new Field();

        $this->trim($fields);

        if (!$this->checkFields($fields, [
            'login' => 'Логин',
            'email' => 'E-mail',
            'password' => 'Пароль'
        ])) {
            return false;
        }

        if (!preg_match("#^[a-zа-я0-9 _\-.@]+$#i", $fields['login'])) {
            $this->setError('Допустимые символы в логине a-zА-Я0-9_-.@');

            return false;
        }

        $current = Application::getInstance()->getCurrent();

        if (!empty($current['setting']['auth_unique_email'])) {
            if ($this->getList([
                'filter' => [
                    'email' => $fields['email']
                ]
            ])) {
                $this->setError('Укажите другой адрес эл. почты');

                return false;
            }
        }

        if ($this->getList([
            'filter' => [
                'login' => $fields['login']
            ]
        ])) {
            $this->setError('Укажите другой логин');

            return false;
        }

        if (!filter_var($fields['email'], FILTER_VALIDATE_EMAIL)) {
            $this->setError('Укажите корректный адрес эл. почты');

            return false;
        }

        if (strlen($fields['password']) < 10) {
            $this->setError('Пароль должен быть не менее 10 символов');

            return false;
        }

        if (empty($fields['group'])) {
            $fields['group'] = $current['setting']['user_group_default'];
        }

        if (!$fieldObj->checkExtraFields(['table' => 'k2_user'], $fields)) {
            $this->setError($fieldObj->getError());

            return false;
        }

        if ($error = Event::trigger(Event::BEFORE_ADD_USER, $fields)) {
            $this->setError($error);

            return false;
        }

        $params = Tools::arrayMerge($this->preparationFields($fields), $fieldObj->preparationExtraFields(['table' => 'k2_user'], $fields));

        $params['password'] = password_hash($params['password'], PASSWORD_DEFAULT);
        $params['hash'] = Tools::generatePassword(100);
        $params['date_created'] = DB::raw('NOW()');
        $params['user_created'] = User::getId();

        $id = $this->db->insert('k2_user', $params);
        if (!$id) {
            $this->setError('Не удается создать запись пользователя');

            return false;
        }

        $fields['id'] = $id;

        Event::trigger(Event::AFTER_ADD_USER, $fields);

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

        $this->trim($fields);

        $current = Application::getInstance()->getCurrent();

        if (!empty($current['user']['id']) && $current['user']['id'] == $entity['id']) {
            $fields['active'] = 1;
        }

        if (!empty($fields['group']) && $current['admin_mode'] && $fields['group'] == 1 && $current['user']['group'] != 1) {
            $this->setError('Редактирование доступно только для группы администраторов');

            return false;
        }

        if (!empty($fields['login'])) {
            if (!preg_match("#^[a-zа-я0-9 _\-.@]+$#i", $fields['login'])) {
                $this->setError('Допустимые символы в логине a-zА-Я0-9_-.@');

                return false;
            }

            if ($this->getList([
                'filter' => [
                    'login' => $fields['login'],
                    'id !=' => $entity['id']
                ]
            ])) {
                $this->setError('Укажите другой адрес эл. почты');

                return false;
            }
        }

        if (!empty($fields['email'])) {
            if (!filter_var($fields['email'], FILTER_VALIDATE_EMAIL)) {
                $this->setError('Укажите корректный адрес эл. почты');

                return false;
            }

            if (!empty($current['setting']['auth_unique_email'])) {
                if ($this->getList([
                    'filter' => [
                        'email' => $fields['email'],
                        'id !=' => $entity['id']
                    ]
                ])) {
                    $this->setError('Укажите другой логин');

                    return false;
                }
            }
        }

        $newPassword = '';
        if (!empty($fields['password'])) {
            if (strlen($fields['password']) < 10) {
                $this->setError('Пароль должен быть не менее 10 символов');

                return false;
            }

            $newPassword = $fields['password'];
        }

        unset($fields['password']);

        if (!$fieldObj->checkExtraFields(['table' => 'k2_user'], $fields, $entity)) {
            $this->setError($fieldObj->getError());

            return false;
        }

        if ($error = Event::trigger(Event::BEFORE_UPDATE_USER, $fields)) {
            $this->setError($error);

            return false;
        }

        $params = Tools::arrayMerge($this->preparationFields($fields, $entity), $fieldObj->preparationExtraFields(['table' => 'k2_user'], $fields, $entity));

        $params['user_updated'] = User::getId();
        $params['date_updated'] = DB::raw('now()');

        if ($newPassword) {
            $params['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
            $params['hash'] = Tools::generatePassword(100);
        }

        if ($params) {
            if (!$this->db->update($this->getTable(), $params, ['id' => $id])) {
                $this->setError('Не удалось обновить запись пользователя');

                return false;
            }
        }

        $fields['id'] = $id;

        Event::trigger(Event::AFTER_UPDATE_USER, $fields);

        return true;
    }

    /**
     * @throws SystemException
     */
    public function getRestoreCode(int $id): string
    {
        if (!$entity = $this->getById($id)) {
            return '';
        }

        $hex = password_hash(microtime() . uniqid(), PASSWORD_DEFAULT);

        $this->db->update($this->getTable(), ['restore' => $hex], ['id' => $entity['id']]);

        return $hex;
    }

    /**
     * @throws SystemException
     */
    public function delete(int $id): bool
    {
        if (!$entity = $this->getById($id)) {
            return false;
        }

        $current = Application::getInstance()->getCurrent();

        if (!empty($current['user']['id']) && $entity['id'] == $current['user']['id']) {
            $this->setError('Невозможно удалить текущего пользователя');

            return false;
        }

        if ($error = Event::trigger(Event::BEFORE_DELETE_USER, $entity)) {
            $this->setError($error);

            return false;
        }

        $this->db->delete($this->getTable(), ['id' => $id]);

        Event::trigger(Event::AFTER_DELETE_USER, $entity);

        return true;
    }

    /**
     * @throws CookieException
     * @throws SystemException
     */
    public function automaticAuthorize(): bool|array
    {
        $cookieObj = new Cookie();
        $cookieObj->setValidation(true);
        if (!$cookieObj->has('k2_auth')) {
            return false;
        }

        $value = $cookieObj->get('k2_auth');

        if (!$value || $value == -1) {
            return false;
        }

        $exp = explode('.', $value, 2);

        if (count($exp) !== 2) {
            return false;
        }

        $remember = $exp[0];
        $hash = $exp[1];

        $list = $this->getList([
            'filter' => [
                'hash' => $hash,
                'active' => 1,
            ]
        ]);

        if (!$list) {
            return false;
        }

        return $this->authorizeByArray($list[0], $remember);
    }

    /**
     * @throws CookieException
     * @throws SystemException
     */
    public function authorize(array $fields, bool $email = false): bool|array
    {
        $password = !empty($fields['password']) ? $fields['password'] : '';
        $remember = !empty($fields['remember']);

        $check = [];
        $filter = [
            'active' => 1
        ];

        if ($email) {
            $check['email'] = 'E-mail';
            $filter['email'] = !empty($fields['email']) ? $fields['email'] : '';
        } else {
            $check['login'] = 'Логин';
            $filter['login'] = !empty($fields['login']) ? $fields['login'] : '';
        }

        $check['password'] = 'Пароль';

        if (!$this->checkFields($fields, $check)) {
            return false;
        }

        $list = $this->getList([
            'filter' => $filter
        ]);

        if ($list && password_verify($password, $list[0]['password'])) {
            return $this->authorizeByArray($list[0], $remember);
        }

        $this->setError('Не удалось авторизовать пользователя');

        return false;
    }

    /**
     * @throws CookieException
     * @throws SystemException
     */
    private function authorizeByArray(array $user, $remember = false): bool|array
    {
        $app = Application::getInstance();
        $current = $app->getCurrent();

        $app->magnetCurrent($current);

        $groupObj = new Group();
        if ($group = $groupObj->getById($user['group'])) {
            $user['permission_default'] = $group['permission_default'];
            $user['permission_site'] = $group['permission_site'];
            $user['permission_section'] = $group['permission_section'];
        }

        $time = $remember ? $current['setting']['auth_time'] * 60 : 3600;

        if ($error = Event::trigger(Event::BEFORE_USER_AUTH, $fields)) {
            $this->setError($error);

            return false;
        }

        $cookieObj = new Cookie();
        $cookieObj->setValidation(true);
        $cookieObj->set('k2_auth', (int)$remember . '.' . $user['hash'], $time);

        $current['user'] = $user;

        Event::trigger(Event::AFTER_USER_AUTH, $fields);

        return $user;
    }

    /**
     * @throws SystemException
     * @throws CookieException
     */
    public function authorizeById(int $id, $remember = false): bool|array
    {
        if (!$entity = $this->getById($id)) {
            return false;
        }

        return $this->authorizeByArray($entity, $remember);
    }

    /**
     * @throws CookieException
     */
    #[NoReturn] public function logout(string $path = '/')
    {
        $cookieObj = new Cookie();
        $cookieObj->set('k2_auth', -1, -1);

        Tools::redirect($path, 302);
    }

    public static function getId(): int
    {
        $app = Application::getInstance();
        $current = $app->getCurrent();

        return $current['user']['id'] ?? 0;
    }
}