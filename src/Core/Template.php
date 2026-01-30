<?php

namespace App\Core;

class Template {
    private static $blocks = [];
    private static $cache_path = '/tmp/cache/';
    private static $cache_enabled = false;

    public static function startBlock($name) {
        ob_start();
        self::$blocks[$name] = true;
    }

    public static function endBlock() {
        if ($block = end(self::$blocks)) {
            $content = ob_get_clean();
            $blockName = key(self::$blocks);
            self::$blocks[$blockName] = $content;
            array_pop(self::$blocks);
            return $content;
        }
    }

    public static function getBlock($name) {
        return isset(self::$blocks[$name]) ? self::$blocks[$name] : '';
    }

    public static function render($template, $data = []) {
        extract($data);
        require $template;
    }
}
