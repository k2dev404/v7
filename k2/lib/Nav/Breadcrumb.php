<?php

namespace K2\Nav;

use K2\System\Application;
use K2\Section\Section;
use K2\Component\Category;
use K2\System\Exceptions\SystemException;
use K2\System\Tools;

class Breadcrumb
{
    private static ?Breadcrumb $instance = null;

    private array $data = [];

    private function __construct()
    {

    }

    /**
     * @throws SystemException
     */
    public static function getInstance(): ?Breadcrumb
    {
        if (self::$instance === null) {
            self::$instance = new Breadcrumb();
            self::$instance->init();
        }

        return self::$instance;
    }

    /**
     * @throws SystemException
     */
    private function init(): void
    {
        $app = Application::getInstance();
        $current = $app->getCurrent();

        if (!empty($current['section'])) {
            $sectionObj = new Section();
            $back = $sectionObj->getBack($current['section']['id']);

            foreach ($back as $item) {
                $this->add($item['name'], $item['url']);
            }
        }

        if (!empty($current['category']) && !empty($current['component']['category_breadcrumb'])) {
            $categoryObj = new Category();
            $back = $categoryObj->getBack($current['component']['code'], $current['category']['id']);

            foreach ($back as $item) {
                $this->add($item['name'], $item['url']);
            }
        }

        if (!empty($current['element']) && !empty($current['component']['element_breadcrumb'])) {
            $this->add($current['element']['name'], $current['element']['url']);
        }
    }

    public function add(string $name, string $url = ''): void
    {
        $this->data[] = [
            'url'  => $url,
            'name' => $name
        ];
    }

    public function show(string $code): void
    {
        $app = Application::getInstance();

        if (!$this->data) {
            return;
        }

        $result = [
            [
                'url' => '/',
                'name' => 'Главная'
            ]
        ];

        $result = array_merge($result, $this->data);

        $result[count($result) - 1]['current'] = true;

        $app->controller('nav/' . $code, $result);
    }
}