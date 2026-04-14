<?php

namespace K2\Field;

use K2\System\Request;

class Html
{
    private function prop(array $props): string
    {
        $result = [];
        foreach ($props as $key => $value) {
            if ($key == 'checked' && $value === false) {
                continue;
            }

            if (is_array($value)) {
                $value = '';
            }

            $result[] = $key . '="' . html($value) . '"';
        }

        return implode(' ', $result);
    }

    public function input(array $props): string
    {
        return '<input ' . $this->prop($props) . '>';
    }

    public function textarea(array $props): string
    {
        $value = $props['value'];

        unset($props['value']);

        return '<textarea ' . $this->prop($props) . '>' . html($value) . '</textarea>';
    }

    public function select(array $props): string
    {
        $result = '';

        if (!empty($props['optgroup'])) {
            if (!empty($props['option'])) {
                foreach ($props['option'] as $key => $list) {
                    if (isset($list['title'])) {
                        $result .= $this->option($list['title'], $props['option'][$key]);
                    } else {
                        $result .= '<optgroup label="' . html($key) . '">';
                        if (is_array($list)) {
                            foreach ($list as $item) {
                                $result .= $this->option($props['name'], $item);
                            }
                        }
                        $result .= '</optgroup>';
                    }
                }
            }

            unset($props['option'], $props['optgroup']);

            if (!empty($props['multiple'])) {
                $props['name'] = str_replace('[]', '', $props['name']);
                $props['name'] .= '[]';
            }

            return '<select ' . $this->prop($props) . '>' . $result . '</select>';
        }

        $option = '';

        if (!empty($props['option'])) {
            foreach ($props['option'] as $item) {
                $option .= $this->option($props['name'], $item);
            }
        }

        unset($props['option']);

        if (isset($props['multiple'])) {
            $props['name'] = str_replace('[]', '', $props['name']);
            $props['name'] .= '[]';
        }

        return '<select ' . $this->prop($props) . '>' . $option . '</select>';
    }

    public function option(string $select, array $props): string
    {
        $requestObj = new Request();

        $value = $requestObj->getPost($select);

        if (!is_null($value)) {
            if (is_array($value) && in_array($props['value'], $value)) {
                $props['selected'] = '';
            } else {
                if ($value == $props['value']) {
                    $props['selected'] = '';
                }
            }
        }

        $title = html($props['title']);

        unset($props['title']);

        $raw = $this->prop($props);

        return '<option ' . $raw . '>' . $title . '</option>';
    }

    public function generate(string $tag, array $props, string $template = '%field%'): string
    {
        $result = '';

        if ($tag == 'input') {
            $result = $this->input($props);
        }

        if ($tag == 'select') {
            $result = $this->select($props);
        }

        if ($tag == 'textarea') {
            $result = $this->textarea($props);
        }

        return str_replace('%field%', $result, $template);
    }

    public function isChecked($value): string
    {
        if ($value) {
            return ' checked=""';
        }

        return '';
    }

    public function isSelected($value): string
    {
        if ($value) {
            return ' selected=""';
        }

        return '';
    }
}