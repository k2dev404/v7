<?php

namespace K2\Email;

use K2\FileManager\File;
use K2\System\Application;
use K2\System\Common;
use K2\System\Exceptions\SystemException;
use K2\System\Tools;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;

class Email extends Common
{
    protected string $table = 'k2_email';

    protected function getFields(): array
    {
        return [
            'code',
            'name',
            'subject',
            'from',
            'to',
            'reply',
            'template',
        ];
    }

    public function getSettingFields(): array
    {
        return [
            'id'      => [
                'name'     => 'id',
                'active'   => 1,
                'sortable' => 1,
                'sort'     => 1,
                'align'    => 'center'
            ],
            'name'    => [
                'name'     => 'Название',
                'format'   => 'link_edit',
                'active'   => 1,
                'sortable' => 1
            ],
            'code'    => [
                'name'     => 'Символический код',
                'active'   => 1,
                'sortable' => 1
            ],
            'subject' => [
                'name'     => 'Тема письма',
                'active'   => 0,
                'sortable' => 1
            ],
            'from'    => [
                'name'     => 'Эл. почта отправителя',
                'active'   => 0,
                'sortable' => 1
            ],
            'to'      => [
                'name'     => 'Эл. почта получателя',
                'active'   => 0,
                'sortable' => 1
            ],
            'reply'   => [
                'name'     => ' Обратный адрес',
                'active'   => 0,
                'sortable' => 1
            ]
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
            $this->setError('Шаблон письма не найден');

            return false;
        }
    }

    /**
     * @throws SystemException
     */
    public function getByCode(string $code): bool|array
    {
        if ($result = $this->db->getOne($this->getTable(), [
            'filter' => [
                'code' => $code
            ]
        ])) {
            return $result;
        }

        $this->setError('Шаблон письма не найден');

        return false;
    }

    /**
     * @throws SystemException
     */
    public function add(array $fields): bool|int
    {
        $this->trim($fields);

        if (!$this->checkFields($fields, [
            'name'    => 'Название',
            'code'    => 'Символический код',
            'subject' => 'Тема письма',
            'from'    => 'Эл. почта отправителя',
            'to'      => 'Эл. почта получателя',
        ])) {
            return false;
        }

        if (!Tools::checkSymbolCode($fields['code'])) {
            $this->setError('В символическом коде допускаются латинские буквы в нижнем регистре, цифры, тире и подчеркивание');

            return false;
        }

        $params = $this->preparationFields($fields);

        $id = $this->db->insert($this->getTable(), $params);
        if (!$id) {
            $this->setError('Не удается создать запись шаблона письма');

            return false;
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

        if ($params = $this->preparationFields($fields, $entity)) {
            if (!$this->db->update($this->getTable(), $params, ['id' => $id])) {
                $this->setError('Не удалось обновить запись шаблона письма');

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

        $this->db->delete($this->getTable(), ['id' => $entity['id']]);

        return true;
    }

    /**
     * @throws SystemException
     * @throws Exception
     */
    public function send(string $code, array $fields = [], bool $html = false, array $files = []): bool
    {
        $root = Application::getDocumentRoot();
        $current = Application::getInstance()->getCurrent();

        $config = [];

        if (!$email = $this->getByCode($code)) {
            return false;
        }

        $fields['site_domain'] = $current['site']['domain'] ?: $_SERVER['HTTP_HOST'];
        $fields['site_name'] = $current['site']['name'];
        $fields['email_from'] = $current['setting']['email_from'];
        $fields['email_to'] = $current['setting']['email_to'];

        $config['from'] = $email['from'];
        $config['to'] = $email['to'];
        $config['reply'] = $email['reply'];
        $config['subject'] = $email['subject'];
        $config['body'] = $email['template'];

        foreach ($fields as $key => $value) {
            $config['subject'] = str_replace('%' . $key . '%', $value, $config['subject']);
            $config['body'] = str_replace('%' . $key . '%', $value, $config['body']);
            $config['from'] = str_replace('%' . $key . '%', $value, $config['from']);
            $config['to'] = str_replace('%' . $key . '%', $value, $config['to']);
        }

        if (!$html) {
            $config['body'] = nl2br($config['body']);
        }

        $config['to'] = Tools::toArray($config['to']);

        $mail = new PHPMailer();

        $mail->setLanguage('ru', $root . '/k2/vendor/phpmailer/phpmailer/language/');
        $mail->setFrom($config['from'], $fields['from_name'] ?? '');

        if ($config['reply']) {
            $mail->addReplyTo($config['reply'], $fields['reply_name'] ?? '');
        }

        $mail->Subject = $config['subject'];

        foreach ($config['to'] as $item) {
            $mail->addAddress($item);
        }

        $mail->msgHTML($config['body']);

        if ($html) {
            $mail->isHTML();
        }

        if ($files) {
            if (!is_array($files)) {
                $files = [$files];
            }

            $fileManagerObj = new File();

            foreach ($files as $item) {
                if (is_array($item)) {
                    if (!empty($item['path']) || !empty($item['name'])) {
                        $mail->addAttachment($root . $item['path'], $item['name']);
                    }
                } else if (preg_match("#^\d+$#", $item)) {
                    if ($fm = $fileManagerObj->getById($item)) {
                        $mail->addAttachment($root . $fm['path'], $fm['name']);
                    }
                } elseif (file_exists($item)) {
                    $mail->addAttachment($item, pathinfo($item, PATHINFO_BASENAME));
                }
            }
        }

        $mail->XMailer = 'K2';
        $mail->CharSet = 'utf-8';

        if ($current['setting']['email_smtp_use']) {
            $mail->isSMTP();

            if ($current['setting']['email_smtp_debug']) {
                $mail->SMTPDebug = 2;
            }

            $mail->Host = $current['setting']['email_smtp_host'];
            $mail->Port = $current['setting']['email_smtp_port'];
            $mail->SMTPSecure = $current['setting']['email_smtp_secure'];
            $mail->SMTPAuth = $current['setting']['email_smtp_auth'];
            $mail->Username = $current['setting']['email_smtp_username'];
            $mail->Password = $current['setting']['email_smtp_password'];
        }

        if (!$mail->send()) {
            $this->setError($mail->ErrorInfo);

            return false;
        }

        return true;
    }
}