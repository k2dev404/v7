<?php

namespace K2\IO;

use K2\System\Application;
use K2\System\Config;
use K2\System\Exceptions\SystemException;

class File
{
    public static function read(string $path)
    {
        if (is_readable($path)) {
            return file_get_contents($path);
        }

        return null;
    }

    /**
     * @throws SystemException
     */
    public static function create(string $path, string $data = ''): void
    {
        $dir = dirname($path);

        Dir::create($dir);

        if (@file_put_contents($path, $data) === false) {
            throw new SystemException(sprintf('Невозможно создать файл "%s"', $path));
        }

        @chmod($path, Config::get('io')['file_chmod']);
    }

    /**
     * @throws SystemException
     */
    public static function copy(string $from, string $to): void
    {
        if (!is_file($from)) {
            throw new SystemException(sprintf('Не удалось найти файл "%s"', $from));
        }

        $dir = dirname($to);

        Dir::create($dir);

        if (@copy($from, $to) === false) {
            throw new SystemException(sprintf('Не удалось скопировать файл в "%s"', $to));
        }

        @chmod($to, Config::get('io')['file_chmod']);
    }

    public static function delete(string $path): void
    {
        if (file_exists($path)) {
            unlink($path);
        }
    }

    /**
     * @throws SystemException
     */
    public static function isPhoto(string $path): bool
    {
        if (!is_file($path)) {
            throw new SystemException(sprintf('Не удалось найти файл "%s"', $path));
        }

        if (!preg_match("#\.(jpe?g|gif|png|webp)$#i", $path)) {
            return false;
        }

        $result = false;

        try {
            $info = getimagesize($path);
            if (str_starts_with($info['mime'], 'image')) {
                $result = true;
            }
        } catch (\Exception $e) {

        }

        return $result;
    }

    public static function convertCharset(string $path): string
    {
        if (DIRECTORY_SEPARATOR == '\\') {
            if (preg_match('//u', $path)) {
                return iconv('utf-8', 'cp1251//IGNORE', $path);
            }
        }

        return $path;
    }

    public static function getSize($path, int $size = 0): string
    {
        if (!$size && is_file($path)) {
            $size = filesize($path);
        }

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

        return round($size) . ' ' . $byte[$i];
    }

    public static function getIcon(string $name, string $dir = '/k2/admin/assets/images/icon/ext/', string $icon = 'empty.png'): string
    {
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

        if ($ext) {
            $icons = [
                'excel'       => [
                    'xls',
                    'xlsx',
                    'xlsm',
                    'xlsb',
                    'xltm',
                    'xlam',
                    'xlt'
                ],
                'film'        => [
                    'avi',
                    'wmv',
                    'mpg',
                    'mpeg',
                    'mkv',
                    'm2ts',
                    '3gp',
                    'dat',
                    'm4v',
                    'mov',
                    'rm',
                    'vob'
                ],
                'flash-movie' => ['flv'],
                'flash'       => [
                    'swf',
                    'fla'
                ],
                'globe'       => [
                    'html',
                    'htm',
                    'xml',
                    'xls'
                ],
                'illustrator' => [
                    'ai',
                    'eps'
                ],
                'image'       => [
                    'jpg',
                    'jpeg',
                    'gif',
                    'png',
                    'bmp',
                    'tif',
                    'tiff'
                ],
                'music'       => [
                    'mp3',
                    'amr',
                    'ape',
                    'bin',
                    'flac',
                    'm4a',
                    'mdi',
                    'ram'
                ],
                'office'      => [
                    'ppsx',
                    'pptm',
                    'pptx',
                    'xlsm'
                ],
                'outlook'     => [
                    'eml',
                    'dbx',
                    'nch',
                    'ods',
                    'ost'
                ],
                'pdf'         => ['pdf'],
                'photoshop'   => ['psd'],
                'php'         => [
                    'php',
                    'php3',
                    'php4',
                    'php5',
                    'phtml'
                ],
                'powerpoint'  => [
                    'ppt',
                    'pot',
                    'pps'
                ],
                'text'        => [
                    'sql',
                    'db',
                    'rtf',
                    'ini',
                    'txt',
                    'log'
                ],
                'word'        => [
                    'doc',
                    'docx',
                    'dotx',
                    'odt'
                ],
                'zipper'      => [
                    'zip',
                    'rar',
                    '7z',
                    'z',
                    'tag',
                    'gz',
                    'tgz',
                    'arj',
                    'lha',
                    'uc2',
                    'ace',
                    'zix',
                    'w02',
                    '7zip'
                ]
            ];

            $root = Application::getDocumentRoot();

            foreach ($icons as $type => $list) {
                if (in_array($ext, $list)) {
                    if (file_exists($root . $dir . $type . '.png')) {
                        return $dir . $type . '.png';
                    }
                }
            }
        }

        return $dir . $icon;
    }
}