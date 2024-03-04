<?php

namespace App\View\Recruitment;

use App\Base\View\MetaData as MetaData;
use App\Base\View\Css as Css;
use App\Base\View\Js as Js;
use App\Helper\LangUtil;

class Main extends \App\Base\ViewPublic {

    protected function renderMain() {
        $tRecruitment = LangUtil::recruitment();
        echo $this->templateHelper->getFromTemplateFile('recruitment/index.html',[
            'tBanner1' => $tRecruitment->banner1(),
            'tBanner2' => $tRecruitment->banner2(),
            'tResponsibility1' => $tRecruitment->responsibility1(),
            'tResponsibility2' => $tRecruitment->responsibility2(),
            'tResponsibility3' => $tRecruitment->responsibility3(),
            'tResponsibility4' => $tRecruitment->responsibility4(),
            'tResponsibility5' => $tRecruitment->responsibility5(),
            'tResponsibility6' => $tRecruitment->responsibility6(),
            'tBenefit1' => $tRecruitment->benefit1(),
            'tBenefit2' => $tRecruitment->benefit2(),
            'tBenefit3' => $tRecruitment->benefit3(),
            'tBenefit4' => $tRecruitment->benefit4(),
            'tBenefit5' => $tRecruitment->benefit5(),
            'tBenefit6' => $tRecruitment->benefit6(),
            'tYouCan' => $tRecruitment->youCan(),
            'tJoinUs' => $tRecruitment->joinUs(),
        ]);
    }

    protected function init() {
        $this->metaData->title = "Light Vision | AI solutions";
        $this->metaData->description = "Company specializing in AI solutions and applications";
        $this->metaData->keyWord = "AI solutions";
        // For css
        $this->metaData->addCSS(MetaData::ASSET_FOLDER . "css/recruitment/index.css", Css::RENDER_PLAIN);
        // For js
        $this->metaData->addJS(MetaData::ASSET_FOLDER . "js/recruitment/index.js");
    }
    protected function getHeaderMenuActive(): array {
        return ['recruitment'];
    }

}
