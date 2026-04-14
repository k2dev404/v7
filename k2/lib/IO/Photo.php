<?php

namespace K2\IO;

use K2\System\Application;
use K2\System\Common;
use K2\System\Exceptions\SystemException;
use Verot\Upload\Upload;

class Photo extends Common
{
    /**
     * @throws SystemException
     */
    public function resize(string $path, array $options): bool|array
    {
        $root = Application::getDocumentRoot();

        if (!File::isPhoto($root . $path)) {
            throw new SystemException(sprintf('Файл не является картинкой "%s"', $root . $path));
        }

        $params = [
            'width' => !empty($options['width']) ? (int)$options['width'] : 0,
            'height' => !empty($options['height']) ? (int)$options['height'] : 0,
            'mark' => !empty($options['mark']) ? (string)$options['mark'] : '',
            'fix' => !empty($options['fix']),
            'manual' => !empty($options['manual']) && is_array($options['manual']) ? $options['manual'] : [],
        ];

        if ($params['width'] < 1 && $params['height'] < 1) {
            throw new SystemException('Задайте необходимые размеры');
        }

        if ($params['mark']) {
            if (!File::isPhoto($root . $params['mark'])) {
                throw new SystemException(sprintf('Некорректный файл водяного знака "%s"', $root . $params['mark']));
            }
        }

        $info = getimagesize($root . $path);

        if ($params['width'] && $params['height'] && $info[0] <= $params['width'] && $info[1] <= $params['height']) {
            return [
                'path'   => $path,
                'width'  => $info[0],
                'height' => $info[1]
            ];
        }

        $resizer = new Upload($root . $path);
        $resizer->image_resize = true;
        $resizer->file_overwrite = true;
        $resizer->file_auto_rename = false;
        $resizer->dir_auto_chmod = false;
        $resizer->file_safe_name = false;

        if ($params['width']) {
            $resizer->image_x = $params['width'];
        } else {
            $resizer->image_x = $info[0];
        }

        if ($params['height']) {
            $resizer->image_y = $params['height'];
        } else {
            $resizer->image_y = $info[1];
        }

        if ($params['fix']) {
            $resizer->image_ratio_crop = true;
        } else {
            $resizer->image_ratio = true;
        }

        if ($params['mark']) {
            $resizer->image_watermark = $root . $params['mark'];
            $resizer->image_watermark_no_zoom_out = true;
        }

        if ($params['manual']) {
            foreach ($params['manual'] as $key => $value) {
                if (property_exists($resizer, $key)) {
                    $resizer->$key = $value;
                }
            }
        }

        $dir = $root . '/' . implode('/', array_slice(explode('/', $path), 1, -1)) . '/';

        $resizer->process($dir);

        if ($resizer->processed) {
            clearstatcache();

            $info = getimagesize($root . $path);

            return [
                'path'   => $path,
                'width'  => $info[0],
                'height' => $info[1]
            ];
        }

        return false;
    }

    /**
     * @throws SystemException
     */
    public function preview(int $id, array $options = []): bool|array
    {
        $root = Application::getDocumentRoot();

        $fileManager = new \K2\FileManager\File();

        if (!$file = $fileManager->getById($id)) {
            $this->setError($fileManager->getError());

            return false;
        }

        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $path = str_replace('original', 'preview', substr($file['path'], 0, 0 - (strlen($ext) + 1)));

        if ($options) {
            $path .= substr(md5(serialize($options)), 0, 10);
        }

        $path .= '.' . $ext;

        if (file_exists($root . $path)) {
            $info = getimagesize($root . $path);

            return [
                'path'   => $path,
                'width'  => $info[0],
                'height' => $info[1],
                'alt'    => $file['alt'],
            ];
        }

        $result = [];

        try {
            File::copy($root . $file['path'], $root . $path);

            $result = $this->resize($path, $options);
            $result['alt'] = $file['alt'];
        } catch (\Exception $e) {
            $this->setError($e->getMessage());
        }

        return $result ?: [];
    }
}