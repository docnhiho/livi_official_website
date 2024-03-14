<?php
namespace App\View\User;
use App\Base\View\MetaData as MetaData;
use App\Helper\LangUtil;
use App\Model\UserModel as UserModel;

class ResetPassSuccess extends \App\Base\ViewPublic{

    public UserModel $user;
    public array $errors = [];

    protected function init() {
        $this->metaData->addCSS(MetaData::ASSET_FOLDER . 'css/user/resetPassSuccess.min.css');
        $this->metaData->addJS(MetaData::ASSET_FOLDER . 'js/user/resetPassSuccess.js');
    }

    protected function renderMain() {
        $tUser = LangUtil::user();
        echo $this->templateHelper->getFromTemplateFile('user/reset_pass_success.html', [
            'user_name' => $this->user->fieldName->getValue(),
            'tResetPw' => $tUser->resetPw(),
            'tResetPwHi' => $tUser->resetPwHi(),
            'tResetPwSuccess' => $tUser->resetSuccessful(),
            'tResetPwMoveToLogin' => $tUser->resetMoveToLogin(),
            'tLogin' => $tUser->logIn(),
        ]);
    }
}