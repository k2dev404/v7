<?php

namespace K2\IO;

use K2\System\Application;
use K2\System\Exceptions\SystemException;

class Zip
{
    /**
     * @throws SystemException
     */
    public static function create(string $file, string $path): bool
    {
        if (!str_ends_with($file, '.zip')) {
            throw new SystemException('Расширение архива должно заказчиваться на zip');
        }

        if (!is_dir($path)) {
            throw new SystemException(sprintf('Не удалось найти папку "%s"', $path));
        }

        $root = Application::getDocumentRoot();

        $tmp = $root . '/k2/tmp/zip_' . md5(microtime()) . '.zip';

        if (file_exists($tmp)) {
            unlink($tmp);
        }

        $zip = new \ZipArchive;

        if ($zip->open($tmp, \ZipArchive::CREATE) !== true) {
            throw new SystemException('Не удалось инициализировать полготовку к созданию архива');
        }

        if (!$list = Dir::getList($path)) {
            throw new SystemException(sprintf('Папка пуста "%s"', $path));
        }

        foreach ($list as $item) {
            $clear = str_replace($path, '', $item);

            if (str_ends_with($item, '/')) {
                if (!$zip->addEmptyDir($clear)) {
                    throw new SystemException(sprintf('Не удалось добавить папку в архив "%s"', $item));
                }
            } else {
                if (!$zip->addFile($item, $clear)) {
                    throw new SystemException(sprintf('Не удалось добавить файл в архив "%s"', $item));
                }
            }
        }

        $zip->close();

        copy($tmp, $file);
        unlink($tmp);

        return true;
    }

    /**
     * @throws SystemException
     */
    public static function extract(string $file, string $path): bool
    {
        if (!is_readable($file)) {
            throw new SystemException(sprintf('Архив не существует или недоступен для чтения "%s"', $file));
        }

        Dir::create($path);

        $zip = new \ZipArchive;

        if ($zip->open($file) === true) {
            $zip->extractTo($path);
            $zip->close();

            if (Dir::getList($path)) {
                return true;
            }
        }

        return false;
    }
}