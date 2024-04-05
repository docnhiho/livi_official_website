<?php
namespace Core\Helper;

abstract class LangUtil {
    /**
     * @var string $lang Language default for all translation
     */
    public static string $lang = '';

    private static array $preload = [];

    private static self $instance;

    /**
     * Get the translate text by key
     *
     * @param string $key key to get the text translate, in format: <module>.<item>, ex: common.login, user.login_to_account.
     * @return string The translation result, if undefined, the key will be as the translation result.
     */
    public static function trans(string $key): string{
        if (!isset(self::$instance)){
            self::$instance = new static();
        }
        // Get the file to trans
        $lang = strtolower(self::$lang);
        $keyParts = explode('.', $key, 2);
        if (count($keyParts) < 2){
            return $key;
        }
        $module = $keyParts[0];
        $item = $keyParts[1];
        $filePath = self::$instance::getLangFolder() . '/' . $lang . '/' . $module . '.json';

        // Get the data translate based on the filePath if not existed before
        if (!isset(self::$preload[$filePath])){
            if (!file_exists($filePath)){
                return $key;
            }
            self::$preload[$filePath] = json_decode(file_get_contents($filePath), true);
        }

        // Get the translation result
        if (!isset(self::$preload[$filePath][$item])){
            return $key;
        }
        return self::$preload[$filePath][$item];
    }

    protected abstract static function getLangFolder(): string;
}