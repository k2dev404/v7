<?php

namespace K2\System;

class Event
{
    private static array $handlers = [];

    const AFTER_INIT_LIB = 'AFTER_INIT_LIB';
    const AJAX_REQUEST = 'AJAX_REQUEST';

    const BEFORE_GENERATE_CONTENT = 'BEFORE_GENERATE_CONTENT';
    const AFTER_GENERATE_CONTENT = 'AFTER_GENERATE_CONTENT';
    const AFTER_SHOW_PAGE = 'AFTER_SHOW_PAGE';
    const AFTER_SHOW_CACHE_PAGE = 'AFTER_SHOW_CACHE_PAGE';
    const AFTER_SHOW_ADMIN_PAGE = 'AFTER_SHOW_ADMIN_PAGE';

    const BEFORE_REMOVE_USER_SETTING = 'BEFORE_REMOVE_USER_SETTING';
    const AFTER_REMOVE_USER_SETTING = 'AFTER_REMOVE_USER_SETTING';

    const BEFORE_USER_AUTH = 'BEFORE_USER_AUTH';
    const AFTER_USER_AUTH = 'AFTER_USER_AUTH';

    const BEFORE_ADD_FIELD = 'BEFORE_ADD_FIELD';
    const AFTER_ADD_FIELD = 'AFTER_ADD_FIELD';
    const BEFORE_UPDATE_FIELD = 'BEFORE_UPDATE_FIELD';
    const AFTER_UPDATE_FIELD = 'AFTER_UPDATE_FIELD';
    const BEFORE_DELETE_FIELD = 'BEFORE_DELETE_FIELD';
    const AFTER_DELETE_FIELD = 'AFTER_DELETE_FIELD';

    const BEFORE_ADD_SITE = 'BEFORE_ADD_SITE';
    const AFTER_ADD_SITE = 'AFTER_ADD_SITE';
    const BEFORE_UPDATE_SITE = 'BEFORE_UPDATE_SITE';
    const AFTER_UPDATE_SITE = 'AFTER_UPDATE_SITE';
    const BEFORE_DELETE_SITE = 'BEFORE_DELETE_SITE';
    const AFTER_DELETE_SITE = 'AFTER_DELETE_SITE';

    const BEFORE_ADD_FORM_MESSAGE = 'BEFORE_ADD_FORM_MESSAGE';
    const AFTER_ADD_FORM_MESSAGE = 'AFTER_ADD_FORM_MESSAGE';
    const BEFORE_UPDATE_FORM_MESSAGE = 'BEFORE_UPDATE_FORM_MESSAGE';
    const AFTER_UPDATE_FORM_MESSAGE = 'AFTER_UPDATE_FORM_MESSAGE';
    const BEFORE_DELETE_FORM_MESSAGE = 'BEFORE_DELETE_FORM_MESSAGE';
    const AFTER_DELETE_FORM_MESSAGE = 'AFTER_DELETE_FORM_MESSAGE';

    const BEFORE_ADD_USER = 'BEFORE_ADD_USER';
    const AFTER_ADD_USER = 'AFTER_ADD_USER';
    const BEFORE_UPDATE_USER = 'BEFORE_UPDATE_USER';
    const AFTER_UPDATE_USER = 'AFTER_UPDATE_USER';
    const BEFORE_DELETE_USER = 'BEFORE_DELETE_USER';
    const AFTER_DELETE_USER = 'AFTER_DELETE_USER';

    const BEFORE_ADD_SECTION = 'BEFORE_ADD_SECTION';
    const AFTER_ADD_SECTION = 'AFTER_ADD_SECTION';
    const BEFORE_UPDATE_SECTION = 'BEFORE_UPDATE_SECTION';
    const AFTER_UPDATE_SECTION = 'AFTER_UPDATE_SECTION';
    const BEFORE_DELETE_SECTION = 'BEFORE_DELETE_SECTION';
    const AFTER_DELETE_SECTION = 'AFTER_DELETE_SECTION';

    const BEFORE_ADD_CATEGORY = 'BEFORE_ADD_CATEGORY';
    const AFTER_ADD_CATEGORY = 'AFTER_ADD_CATEGORY';
    const BEFORE_UPDATE_CATEGORY = 'BEFORE_UPDATE_CATEGORY';
    const AFTER_UPDATE_CATEGORY = 'AFTER_UPDATE_CATEGORY';
    const BEFORE_DELETE_CATEGORY = 'BEFORE_DELETE_CATEGORY';
    const AFTER_DELETE_CATEGORY = 'AFTER_DELETE_CATEGORY';

    const BEFORE_ADD_ELEMENT = 'BEFORE_ADD_ELEMENT';
    const AFTER_ADD_ELEMENT = 'AFTER_ADD_ELEMENT';
    const BEFORE_UPDATE_ELEMENT = 'BEFORE_UPDATE_ELEMENT';
    const AFTER_UPDATE_ELEMENT = 'AFTER_UPDATE_ELEMENT';
    const BEFORE_DELETE_ELEMENT = 'BEFORE_DELETE_ELEMENT';
    const AFTER_DELETE_ELEMENT = 'AFTER_DELETE_ELEMENT';

    public static function on($type, $function): void
    {
        if (is_array($type)) {
            foreach ($type as $item) {
                self::$handlers[$item][] = $function;
            }

            return;
        }

        self::$handlers[$type][] = $function;
    }

    public static function off($type): void
    {
        if (!empty(self::$handlers[$type])) {
            unset(self::$handlers[$type]);
        }
    }

    public static function trigger($type, &$options = [])
    {
        if (empty(self::$handlers[$type])) {
            return false;
        }

        foreach (self::$handlers[$type] as $item) {
            $params = [&$options];
            foreach (func_get_args() as $i => $arg) {
                if ($i > 1) {
                    $params[] = $arg;
                }
            }

            if ($result = call_user_func_array($item, $params)) {
                return $result;
            }
        }
    }
}