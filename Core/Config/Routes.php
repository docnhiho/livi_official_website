<?php

namespace Core\Config;

abstract class Routes {

    const KEY_FROM = 'from';
    const KEY_TO = 'to';
    const KEY_MODE = 'mode';
    const VALUE_MODE_DEFAULT = 'default';
    const VALUE_MODE_REDIRECT = 'redirect';

    private static string $baseUrl;

    /**
     * Get base URL for you app
     *
     * Note: Always put "/" to your base URL. See example bellow for more information
     *
     * @return string base URL of app.
     * Ex: https://abc.com/
     */
    public static function getBaseUrl(): string {
        if (isset(self::$baseUrl)){
            return self::$baseUrl;
        }
        // Get the protocol (http or https)
        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
        $protocol = isset($_SERVER['HTTP_X_FORWARDED_PROTO']) ? $_SERVER['HTTP_X_FORWARDED_PROTO'] : $protocol;
        $domain = $_SERVER['HTTP_HOST'];

        $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), DIRECTORY_SEPARATOR);
        // Replace backslashes with forward slashes
        $basePath = str_replace(DIRECTORY_SEPARATOR, '/', $basePath);

        self::$baseUrl = $protocol . '://' . $domain . $basePath . '/';

        return self::$baseUrl;
    }

    /**
     * Get the list of routes
     * 
     * @return array list of routes  
     * 
     *      EX: list = [
     *         [
     *              self::KEY_FROM => 'bai-viet\/(.+)-([\d]+)\.html',
     *              self::KEY_TO   => 'post/detail/$2',
     *              self::KEY_MODE => self::VALUE_MODE_DEFAULT
     *          ]
     *      ]
     */
    abstract public static function getRoutes(): array;

    /**
     * Get the default controller for your app
     * 
     * When client access your app without specific controller, ex: BASE_URL/. The default controller will use in this situation
     * 
     * @return string the default controller name of your app  
     * Ex: 'Home'
     */
    abstract public static function getDefaulController(): string;

    /**
     * Get the default action for your app
     * 
     * When client access your app with controller, but without specific action, ex: BASE_URL/home. The default action will use in this situation
     * 
     * @return string the default action name of your app  
     * Ex: 'index' 
     */
    abstract public static function getDefaulAction(): string;
    
    abstract public static function getCustom404(): string;
}
