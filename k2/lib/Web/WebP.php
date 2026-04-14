<?php

namespace K2\Web;

use Detection\Exception\MobileDetectException;
use Detection\MobileDetect;
use K2\System\Application;
use K2\System\Request;

class WebP
{
    private string $root;

    public function __construct()
    {
        $this->root = Application::getDocumentRoot();
    }

    /**
     * @throws MobileDetectException
     */
    public function run($content): string
    {
        if (!$this->checkSupport() || $this->isMobileIOS()) {
            return $content;
        }

        $patterns = [
            '#<source[^>]* srcset="([^"]+\.(jpg|jpeg|png|bmp))"[^>]*>#',
            '#<img[^>]* src="([^"]+\.(jpg|jpeg|png|bmp))"[^>]*>#',
            '#<img[^>]* data-src="([^"]+\.(jpg|jpeg|png|bmp))"[^>]*>#',
            '#<[^>]*style="[^"]*url\(\'?([^)]+\.(jpg|jpeg|png|bmp))\'?\)[^"]*"[^>]*>#',
        ];

        foreach ($patterns as $pattern) {
            preg_match_all($pattern, $content, $matches);

            foreach ($matches[1] as $key => $path) {
                if (str_contains($matches[0][$key], 'data-webp="skip"')) {
                    continue;
                }

                $content = str_replace($path, $this->replaceImage($path), $content);
            }
        }

        return $content;
    }

    private static function checkSupport(): bool
    {
        $requestObj = new Request();

        if (!$server = $requestObj->getServer()) {
            return false;
        }

        $gd = gd_info();

        return !empty($gd['WebP Support']) && function_exists('imagewebp');
    }

    /**
     * @throws MobileDetectException
     */
    private static function isMobileIOS(): bool
    {
        $mobile = new MobileDetect();

        return $mobile->isMobile() && !$mobile->isTablet() && (stripos($mobile->getUserAgent(), 'iPhone') !== false);
    }

    private function replaceImage($path)
    {
        $target = preg_replace('#\.[^.]+$#i', '.webp', $path);

        if ($this->isFileExists($target)) {
            return $target;
        }

        if (!$type = $this->getFileType($path)) {
            return $path;
        }

        $full = $this->root . $path;

        $image = null;

        if ($type == 'png') {
            $image = imagecreatefrompng($full);
        } elseif ($type == 'bmp') {
            $image = imagecreatefrombmp($full);
        } elseif ($type == 'jpg') {
            $image = imagecreatefromjpeg($full);
        }

        if (!is_null($image)) {
            imagepalettetotruecolor($image);
            imagewebp($image, $this->root . $target, 90);
            imagedestroy($image);

            if ($this->isFileExists($target)) {
                return $target;
            }
        }

        return $path;
    }

    private function getFileType($path): string
    {
        $result = '';

        if (!$full = $this->isFileExists($path)) {
            return $result;
        }

        if (!filesize($full)) {
            return $result;
        }

        $info = getimagesize($full);

        $mimes = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/bmp'  => 'bmp'
        ];

        if (empty($info['mime']) || empty($mimes[$info['mime']])) {
            return $result;
        }

        return $mimes[$info['mime']];
    }

    private function isFileExists($path): string
    {
        if (!file_exists($this->root . $path)) {
            $path = urldecode($path);

            if (!file_exists($this->root . $path)) {
                return '';
            }
        }

        if (!filesize($this->root . $path)) {
            return '';
        }

        return $this->root . $path;
    }
}