<?php

namespace App\View\User;

use App\Base\View\MetaData as MetaData;
use App\Base\View\Css as Css;
use App\Base\View\Js as Js;

use App\Helper\StringUtil;
use App\Model\ProvinceCodeModel as ProvinceCodeModel;

class Register extends \App\Base\ViewPublic {
    public $capchaImage = '';

    public array $provinces = [];

    protected function renderMain() {
        echo $this->templateHelper->getFromTemplateFile('user/register.html', [
            'chapcha_image' => $this->capchaImage,
            'provinces'     => $this->renderProvinces(),
        ]);
    }

    protected function init() {
        $this->pageSetting->gaShow = false;
        $this->metaData->addCSS(MetaData::ASSET_FOLDER . 'css/user/register.min.css');
        $this->metaData->addJS(MetaData::ASSET_FOLDER . 'js/user/register.js', Js::POS_BODY_END);
    }

    private function renderProvinces(): string {
        $str = '';
        foreach ($this->provinces as $province) {
            $province = ProvinceCodeModel::cast($province);
            $str .= '<option value="' . $province->fieldCode->getValue() . '">' . StringUtil::toHtml($province->fieldTitle->getValue()) . '</option>';
        }
        return $str;
    }

}
