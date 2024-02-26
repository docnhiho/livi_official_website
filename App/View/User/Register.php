<?php

namespace App\View\User;

use App\Base\View\MetaData as MetaData;
use App\Base\View\Css as Css;
use App\Base\View\Js as Js;

use App\Helper\StringUtil;

class Register extends \App\Base\ViewPublic {
    public $capchaImage = '';

    protected function renderMain() {
        echo $this->templateHelper->getFromTemplateFile('user/register.html', [
            'chapcha_image' => $this->capchaImage,
        ]);
    }

    protected function init() {
        $this->pageSetting->gaShow = false;
        $this->metaData->addCSS(MetaData::ASSET_FOLDER . 'css/user/register.min.css');
        $this->metaData->addJS(MetaData::ASSET_FOLDER . 'js/user/register.js', Js::POS_BODY_END);
    }
}
