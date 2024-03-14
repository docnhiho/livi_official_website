<?php
namespace App\View\User;
use App\Base\View\MetaData as MetaData;
use App\Helper\LangUtil;

class ResetPassError extends \App\Base\ViewPublic{

    public $errors = [];

    protected function init() {
        $this->metaData->addCSS(MetaData::ASSET_FOLDER . 'css/user/resetPassError.min.css');
        $this->metaData->addJS(MetaData::ASSET_FOLDER . 'js/user/resetPassError.js');
    }

    protected function renderMain() {
        $tUser = LangUtil::user();
        $tNotification = LangUtil::notification();
        echo $this->templateHelper->getFromTemplateFile('user/reset_pass_error.html', [
            'errors' => implode('<br>', $this->errors),
            'tResetPw' => $tUser->resetPw(),
            'tErrors' => $tNotification->anErrorOccurred(),
        ]);
    }
}