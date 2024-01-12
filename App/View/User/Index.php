<?php

namespace App\View\User;

use App\Base\View\MetaData as MetaData;
use App\Base\View\Css as Css;
use App\Base\View\Js as Js;
use App\Model\UserModel as UserModel;
use App\Helper\StringUtil as StringUtil;
use App\Helper\TimeUtil as TimeUtil;
use App\Model\ProvinceCodeModel as ProvinceCodeModel;

class Index extends \App\Base\ViewPublic {
    public UserModel $currentUser;
    public array $provinces   = [];

    protected function renderMain() {

        $currentUser = UserModel::cast($this->currentUser);
        $timeHelper = new TimeUtil();
        $registerDate = $timeHelper->setTime($currentUser->fieldTimeCreate->getValue());
        $registerDate = $registerDate->toString('[ngay]/[thang]/[nam]');
        $avata = $currentUser->getAvataThumb('small');
        $avata = $currentUser->getAvataByGender($avata);

        echo $this->templateHelper->getFromTemplateFile('user/index.html', [
            'avata'                  => $avata,
            'name'                   => $currentUser->fieldName->getValue(''),
            'birthday'               => $currentUser->fieldBirthday->getValue(),
            'role_text'              => $currentUser->fieldRole->getValueEnum(),
            'id'                     => $currentUser->fieldId->getValue(),
            'register_date'          => $registerDate,
            'gender_male_selected'   => $currentUser->fieldGender->getValue() == UserModel::VALUE_GENDER__MALE ? 'selected' : '',
            'gender_female_selected' => $currentUser->fieldGender->getValue() == UserModel::VALUE_GENDER__FEMALE ? 'selected' : '',
            'phone'                  => $currentUser->fieldPhone->getValue(),
            'email'                  => $currentUser->fieldEmail->getValue(''),
            'address'                => $currentUser->fieldAddress->getValue(''),
            'provinces'              => $this->renderProvinces(),
        ]);
    }

    protected function init() {
        $this->pageSetting->gaShow = false;
        $this->metaData->addCSS(MetaData::ASSET_FOLDER . 'css/user/index.min.css');
        $this->metaData->addJS(MetaData::ASSET_FOLDER . 'js/user/index.js', Js::POS_BODY_END);
    }

    private function renderProvinces(): string {
        $str = '';
        foreach ($this->provinces as $province) {
            $province = ProvinceCodeModel::cast($province);
            $selected = '';
            if ($this->currentUser->fieldProvineCode->getValue() == $province->fieldCode->getValue()) {
                $selected = 'selected="selected"';
            }
            $str .= '<option value="' . $province->fieldCode->getValue() . '" ' . $selected . '>' . $province->fieldTitle->getValue() . '</option>';
        }
        return $str;
    }

}
