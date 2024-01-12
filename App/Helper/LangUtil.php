<?php
namespace App\Helper;

use App\Helper\Lang\CommonIF;

class LangUtil {
    /**
     * @var string $lang Language default for all translation
     */
    public static string $lang = '';

    /**
     * Get instance for common translation
     * @param string $lang custom language, if not passed then it will be language of this class
     * @return CommonIF
     */
    public static function common(string $lang = ''): CommonIF{
        return self::getInstance('Common', $lang);
    }

    private static function getInstance(string $package, string $lang){
        if ($lang == ''){
            $lang = self::$lang;
        }
        $class = '\\App\\Helper\\Lang\\' . $package . '\\' . 'Lang' . strtoupper($lang);
        return new $class();
    }
}