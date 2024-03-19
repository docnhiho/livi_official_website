<?php
namespace App\Helper;

use App\Helper\Lang\AboutUsIF;
use App\Helper\Lang\CommonIF;
use App\Helper\Lang\HomeIF;
use App\Helper\Lang\PrivacyPolicyIF;
use App\Helper\Lang\ServiceIF;
use App\Helper\Lang\RecruitmentIF;
use App\Helper\Lang\ContactIF;
use App\Helper\Lang\TermOfUseIF;
use App\Helper\Lang\UserIF;
use App\Helper\Lang\NotificationIF;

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
    /**
     * Get instance for home translation
     * @param string $lang custom language, if not passed then it will be language of this class
     * @return HomeIF
     */
    public static function home(string $lang = ''): HomeIF{
        return self::getInstance('Home', $lang);
    }
    /**
     * Get instance for home translation
     * @param string $lang custom language, if not passed then it will be language of this class
     * @return ServiceIF
     */
    public static function service(string $lang = ''): ServiceIF{
        return self::getInstance('Service', $lang);
    }
    /**
     * Get instance for home translation
     * @param string $lang custom language, if not passed then it will be language of this class
     * @return RecruitmentIF
     */
    public static function recruitment(string $lang = ''): RecruitmentIF{
        return self::getInstance('Recruitment', $lang);
    }

    /**
     * Get instance for home translation
     * @param string $lang custom language, if not passed then it will be language of this class
     * @return ContactIF
     */
    public static function contact(string $lang = ''): ContactIF{
        return self::getInstance('Contact', $lang);
    }

    /**
     * Get instance for home translation
     * @param string $lang custom language, if not passed then it will be language of this class
     * @return UserIF
     */
    public static function user(string $lang = ''): UserIF{
        return self::getInstance('User', $lang);
    }
    /**
     * Get instance for home translation
     * @param string $lang custom language, if not passed then it will be language of this class
     * @return NotificationIF
     */
    public static function notification(string $lang = ''): NotificationIF{
        return self::getInstance('Notification', $lang);
    }
    /**
     * Get instance for home translation
     * @param string $lang custom language, if not passed then it will be language of this class
     * @return AboutUsIF
     */
    public static function aboutUs(string $lang = ''): AboutUsIF{
        return self::getInstance('AboutUs', $lang);
    }
    /**
     * Get instance for home translation
     * @param string $lang custom language, if not passed then it will be language of this class
     * @return TermOfUseIF
     */
    public static function termOfUse(string $lang = ''): TermOfUseIF{
        return self::getInstance('TermOfUse', $lang);
    }
    /**
     * Get instance for home translation
     * @param string $lang custom language, if not passed then it will be language of this class
     * @return PrivacyPolicyIF
     */
    public static function privacyPolicy(string $lang = ''): PrivacyPolicyIF{
        return self::getInstance('PrivacyPolicy', $lang);
    }

    private static function getInstance(string $package, string $lang){
        if ($lang == ''){
            $lang = self::$lang;
        }
        $class = '\\App\\Helper\\Lang\\' . $package . '\\' . 'Lang' . strtoupper($lang);
        return new $class();
    }
}