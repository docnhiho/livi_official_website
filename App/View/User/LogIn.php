<?php

namespace App\View\User;

use App\Base\View\MetaData as MetaData;
use App\Base\View\Css as Css;
use App\Base\View\Js as Js;
use App\Helper\LangUtil;

class LogIn extends \App\Base\ViewPublic {

    protected function renderMain() {
        $tUser = LangUtil::user();
        echo $this->templateHelper->getFromTemplateFile('user/login.html', [
            'tLogin' => $tUser->logIn(),
            'tLoginTitle' => $tUser->logInTitle(),
            'tLoginUsername' => $tUser->logInUsername(),
            'tLoginPassword' => $tUser->logInPassword(),
            'tLoginForgetPw' => $tUser->logInForgetPwBtn(),
            'tLoginTransRegisterTitle' => $tUser->logInTransRegisterTitle(),
            'tRegister' => $tUser->register(),
        ]);
    }

    protected function init() {
        $this->pageSetting->gaShow = false;
        $this->metaData->addCSS(MetaData::ASSET_FOLDER . 'css/user/login.min.css');
        $this->metaData->addJS(MetaData::ASSET_FOLDER . 'js/user/login.js', Js::POS_BODY_END);
    }

}
