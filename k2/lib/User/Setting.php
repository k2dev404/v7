<?php

namespace K2\User;

use K2\System\Common;
use K2\System\Event;
use K2\System\Exceptions\SystemException;

class Setting extends Common
{
    protected string $table = 'k2_user_setting';

    protected function getFields(): array
    {
        return [
            'user',
            'code',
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
    public function getByCode(int $user, string $code): bool|array
    {
        $result = $this->db->getOne($this->getTable(), [
            'filter' => [
                'user' => $user,
                'code' => $code
            ]
        ]);

        if (!$result) {
            $this->setError('Настройки не найдены');

            return false;
        }

        return $result;
    }

    /**
     * @throws SystemException
     */
    public function save(int $user, string $code, $value): bool
    {
        $setting = $this->getByCode($user, $code);

        if ($setting) {
            $this->db->update($this->getTable(), [
                'code'  => $code,
                'value' => $value
            ], ['id' => $setting['id']]);
        } else {
            $this->db->insert($this->getTable(), [
                'user'  => $user,
                'code'  => $code,
                'value' => $value
            ]);
        }

        return true;
    }

    /**
     * @throws SystemException
     */
    public function delete(int $user, string $code): bool
    {
        $setting = $this->getByCode($user, $code);

        if (!$setting) {
            return false;
        }

        if ($error = Event::trigger(Event::BEFORE_REMOVE_USER_SETTING, $user)) {
            $this->setError($error);

            return false;
        }

        $this->db->delete($this->getTable(), [
            'user' => $user,
            'code' => $code
        ]);

        Event::trigger(Event::AFTER_REMOVE_USER_SETTING, $user);

        return false;
    }
}