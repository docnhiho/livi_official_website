<?php

namespace App\View\User;

use App\Base\View\MetaData as MetaData;
use App\Base\View\Css as Css;
use App\Base\View\Js as Js;

use App\Helper\LangUtil;
use App\Helper\StringUtil;

class Register extends \App\Base\ViewPublic {
    public $captchaImage = '';

    protected function renderMain() {
        $tUser = LangUtil::user();
        echo $this->templateHelper->getFromTemplateFile('user/register.html', [
            'captcha-image' => $this->captchaImage,
            'tRegister' => $tUser->register(),
            'tRegisterStep1' => $tUser->registerStep1(),
            'tRegisterStep2' => $tUser->registerStep2(),
            'tRegisterStep3' => $tUser->registerStep3(),
            'tRegisterGreeting1' => $tUser->registerGreeting1(),
            'tRegisterGreeting2' => $tUser->registerGreeting2(),
            'tRegisterGreeting3' => $tUser->registerGreeting3(),
            'tRegisterGreeting4' => $tUser->registerGreeting4(),
            'tRegisterUsername' => $tUser->registerUsername(),
            'tRegisterPassword' => $tUser->registerPassword(),
            'tRegisterRepeatPw' => $tUser->registerRepeatPw(),
            'tRegisterFullName' => $tUser->fullName(),
            'tRegisterGender' => $tUser->gender(),
            'tRegisterGenderF' => $tUser->genderF(),
            'tRegisterGenderM' => $tUser->genderM(),
            'tRegisterBirthday' => $tUser->birthday(),
            'tRegisterPhone' => $tUser->phoneNumber(),
            'tRegisterEmail' => $tUser->emailUser(),
            'tRegisterAddress' => $tUser->addressUser(),
            'tRegisterCaptchaPreface' => $tUser->registerCaptchaPreface(),
            'tRegisterCaptchaPlaceholder' => $tUser->registerCaptchaPlaceholder(),
            'tRegisterAcceptCondition' => $tUser->registerAcceptCondition(),
            'tRegisterCondition' => $tUser->registerCondition(),
            'tRegisterCancelBtn' => $tUser->registerCancelBtn(),
            'tRegisterNextBtn' => $tUser->registerNextBtn(),
        ]);
    }

    protected function init() {
        $this->pageSetting->gaShow = false;
        $this->metaData->addCSS(MetaData::ASSET_FOLDER . 'css/user/register.min.css');
        $this->metaData->addJS(MetaData::ASSET_FOLDER . 'js/user/register.js', Js::POS_BODY_END);
    }
}
